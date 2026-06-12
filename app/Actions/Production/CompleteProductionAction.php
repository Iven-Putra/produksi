<?php

namespace App\Actions\Production;

use App\Models\Production;
use App\Models\RawMaterial;
use App\Models\MaterialStock;
use App\Services\InventoryService;
use App\Services\HppCalculatorService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class CompleteProductionAction
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected HppCalculatorService $hppCalculatorService
    ) {}

    /**
     * Complete the production batch, deduct stock, calculate HPP, and add to finished goods.
     */
    public function execute(int $productionId, float $qtyBerhasil, float $qtyReject, array $actualMaterialUsages = []): Production
    {
        return DB::transaction(function () use ($productionId, $qtyBerhasil, $qtyReject, $actualMaterialUsages) {
            $production = Production::with(['materials.rawMaterial', 'product'])->findOrFail($productionId);

            if (!in_array($production->status, ['Disetujui', 'Produksi'])) {
                throw new Exception("Produksi tidak dalam status yang dapat diselesaikan (Disetujui/Produksi).");
            }

            if ($qtyBerhasil <= 0) {
                throw new Exception("Jumlah produk berhasil harus lebih dari 0.");
            }

            // 1. Process Raw Material Deduction
            foreach ($production->materials as $prodMaterial) {
                $material = $prodMaterial->rawMaterial;
                
                // Allow overriding actual usage (for custom wastage)
                $qtyAktual = $actualMaterialUsages[$prodMaterial->raw_material_id] ?? $prodMaterial->qty_resep;

                // Update reservation record
                $prodMaterial->qty_aktual = $qtyAktual;
                $prodMaterial->status = 'released';
                $prodMaterial->save();

                // Deduct from raw materials table
                $material->stok_sekarang -= $qtyAktual;
                $material->save();

                // Log to material stock ledger (kartu stok)
                MaterialStock::create([
                    'raw_material_id' => $material->id,
                    'tipe' => 'keluar',
                    'jumlah' => $qtyAktual,
                    'reference_id' => $production->id,
                    'reference_type' => Production::class,
                    'keterangan' => "Penggunaan bahan untuk produksi selesai: {$production->nomor_produksi}",
                ]);
            }

            // 2. Calculate Costs & HPP
            $production->qty_berhasil = $qtyBerhasil;
            $production->qty_reject = $qtyReject;
            
            // Calculate and set costs
            $materialCost = $this->hppCalculatorService->calculateMaterialCost($production);
            $production->biaya_bahan_baku = $materialCost;
            
            $totalCost = $materialCost + $production->biaya_tenaga_kerja + $production->biaya_overhead;
            $production->hpp_per_pcs = $totalCost / $qtyBerhasil;

            $production->status = 'Selesai';
            $production->save();

            // 3. Register Finished Goods Batch
            $product = $production->product;
            
            // Generate batch number: BATCH-[KODE_PRODUK]-[YYYYMMDD]-[RANDOM]
            $dateStr = Carbon::parse($production->tanggal_produksi)->format('Ymd');
            $randomStr = strtoupper(Str::random(3));
            $batchNumber = "BATCH-{$product->kode_produk}-{$dateStr}-{$randomStr}";

            // Shelf life default: 4 days for sweet bread, 5 days for loaf bread, 3 days for pastries
            $shelfLifeDays = 4;
            if (Str::contains(strtolower($product->nama_produk), 'tawar')) {
                $shelfLifeDays = 5;
            } elseif (Str::contains(strtolower($product->nama_produk), 'croissant') || Str::contains(strtolower($product->nama_produk), 'pastry')) {
                $shelfLifeDays = 3;
            }
            $expiredDate = Carbon::parse($production->tanggal_produksi)->addDays($shelfLifeDays)->toDateString();

            $this->inventoryService->addFinishedGoods(
                productId: $product->id,
                productionId: $production->id,
                batchNumber: $batchNumber,
                productionDate: $production->tanggal_produksi,
                expiredDate: $expiredDate,
                qty: $qtyBerhasil
            );

            return $production;
        });
    }
}
