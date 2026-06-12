<?php

namespace App\Services;

use App\Models\RawMaterial;
use App\Models\MaterialStock;
use App\Models\ProductInventory;
use App\Models\SalesItem;
use App\DTOs\StockAdjustmentData;
use Illuminate\Support\Facades\DB;
use Exception;

class InventoryService
{
    /**
     * Perform stock adjustment for raw materials.
     */
    public function adjustMaterialStock(StockAdjustmentData $data): MaterialStock
    {
        return DB::transaction(function () use ($data) {
            $material = RawMaterial::findOrFail($data->rawMaterialId);

            // Update stok_sekarang in raw_materials
            if ($data->tipe === 'masuk') {
                $material->stok_sekarang += $data->jumlah;
            } elseif ($data->tipe === 'keluar' || $data->tipe === 'penyesuaian' || $data->tipe === 'mutasi') {
                // If it is penyesuaian, we calculate difference or set it directly.
                // In our design, we log the amount changed. For penyesuaian, a negative amount is 'keluar' and positive is 'masuk'.
                // If we pass absolute amount, let's treat 'keluar' and others as reductions, or check the sign.
                // To keep it simple: 'masuk' increases, others decrease (assuming absolute value).
                // Let's check for 'penyesuaian' / 'mutasi' sign or handle it directly.
                // Let's say we always pass the relative change (e.g. -500 for decrease, +500 for increase).
                // In our DTO, 'jumlah' is absolute, so:
                if ($data->tipe === 'keluar') {
                    $material->stok_sekarang -= $data->jumlah;
                } else {
                    // For penyesuaian/mutasi, let's look at the keterangan or adjust based on sign.
                    // Let's assume we subtract for 'keluar', and add/subtract for adjustment.
                    // For safety, let's assume 'jumlah' is the adjustment amount (can be negative).
                    // If we pass absolute amount, let's use the type to determine sign.
                    // Let's say: 'masuk' = add, 'keluar' = subtract, 'penyesuaian' = set to new value, or relative.
                    // Let's make it simple: if tipe is 'keluar', subtract. If 'masuk', add.
                    // If 'penyesuaian', we adjust based on the current stock vs new stock.
                    // Let's support relative changes for penyesuaian/mutasi: positive adds, negative subtracts.
                    $material->stok_sekarang += $data->jumlah; 
                }
            }
            
            $material->save();

            // Write stock ledger entry
            return MaterialStock::create([
                'raw_material_id' => $data->rawMaterialId,
                'tipe' => $data->tipe,
                'jumlah' => abs($data->jumlah),
                'reference_id' => $data->referenceId,
                'reference_type' => $data->referenceType,
                'keterangan' => $data->keterangan,
            ]);
        });
    }

    /**
     * Add finished goods to inventory from completed production.
     */
    public function addFinishedGoods(
        int $productId,
        ?int $productionId,
        string $batchNumber,
        string $productionDate,
        string $expiredDate,
        float $qty
    ): ProductInventory {
        return ProductInventory::create([
            'product_id' => $productId,
            'production_id' => $productionId,
            'batch_number' => $batchNumber,
            'tanggal_produksi' => $productionDate,
            'expired_date' => $expiredDate,
            'stok_awal' => $qty,
            'stok' => $qty,
        ]);
    }

    /**
     * Process FIFO stock reduction for sales.
     *
     * @param int $salesId The ID of the sales transaction
     * @param int $productId The ID of the product sold
     * @param float $qtyToReduce The quantity to sell
     * @param float $salePrice The sale price per unit
     * @throws Exception If there is not enough total stock
     */
    public function reduceProductStockFIFO(int $salesId, int $productId, float $qtyToReduce, float $salePrice): void
    {
        DB::transaction(function () use ($salesId, $productId, $qtyToReduce, $salePrice) {
            // Calculate total available stock across all batches
            $totalAvailableStock = ProductInventory::where('product_id', $productId)
                ->where('stok', '>', 0)
                ->sum('stok');

            if ($totalAvailableStock < $qtyToReduce) {
                throw new Exception("Stok tidak mencukupi untuk Produk ID: {$productId}. Dibutuhkan: {$qtyToReduce}, Tersedia: {$totalAvailableStock}");
            }

            // Fetch active batches sorted by production date (FIFO)
            $batches = ProductInventory::where('product_id', $productId)
                ->where('stok', '>', 0)
                ->orderBy('tanggal_produksi', 'asc')
                ->orderBy('id', 'asc')
                ->lockForUpdate() // Prevent race conditions
                ->get();

            $remainingQty = $qtyToReduce;

            foreach ($batches as $batch) {
                if ($remainingQty <= 0) {
                    break;
                }

                $deductQty = min($batch->stok, $remainingQty);
                
                // Deduct from batch
                $batch->stok -= $deductQty;
                $batch->save();

                // Create Sales Item record linking to this specific batch
                SalesItem::create([
                    'sales_id' => $salesId,
                    'product_inventory_id' => $batch->id,
                    'qty' => $deductQty,
                    'harga' => $salePrice,
                    'subtotal' => $deductQty * $salePrice,
                ]);

                $remainingQty -= $deductQty;
            }
        });
    }
}
