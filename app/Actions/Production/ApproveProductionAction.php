<?php

namespace App\Actions\Production;

use App\Models\Production;
use App\Models\ProductionMaterial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class ApproveProductionAction
{
    /**
     * Approve a production plan and reserve materials.
     *
     * @param int $productionId
     * @throws Exception if stock is insufficient
     */
    public function execute(int $productionId): Production
    {
        return DB::transaction(function () use ($productionId) {
            $production = Production::with(['product.recipes.rawMaterial'])->findOrFail($productionId);

            if ($production->status !== 'Menunggu Approval') {
                throw new Exception("Produksi tidak dalam status Menunggu Approval.");
            }

            $product = $production->product;
            $recipes = $product->recipes;

            if ($recipes->isEmpty()) {
                throw new Exception("Produk '{$product->nama_produk}' belum memiliki resep bahan baku.");
            }

            $insufficientMaterials = [];
            $materialsToReserve = [];

            // 1. Validate stock for all ingredients
            foreach ($recipes as $recipe) {
                $material = $recipe->rawMaterial;
                $requiredQty = $recipe->jumlah * $production->target_produksi;

                if ($material->stok_sekarang < $requiredQty) {
                    $insufficientMaterials[] = "{$material->nama_bahan} (Dibutuhkan: {$requiredQty} {$material->satuan}, Tersedia: {$material->stok_sekarang} {$material->satuan})";
                }

                $materialsToReserve[] = [
                    'raw_material_id' => $material->id,
                    'qty_resep' => $requiredQty,
                    'harga_satuan' => $material->harga_per_satuan,
                ];
            }

            if (!empty($insufficientMaterials)) {
                throw new Exception("Stok bahan baku tidak mencukupi:\n" . implode("\n", $insufficientMaterials));
            }

            // 2. Create reservations (production_materials)
            foreach ($materialsToReserve as $reserve) {
                ProductionMaterial::create([
                    'production_id' => $production->id,
                    'raw_material_id' => $reserve['raw_material_id'],
                    'qty_resep' => $reserve['qty_resep'],
                    'qty_aktual' => $reserve['qty_resep'], // Default to recipe quantity
                    'harga_satuan' => $reserve['harga_satuan'],
                    'status' => 'reserved',
                ]);
            }

            // 3. Update production status
            $production->status = 'Disetujui';
            $production->approved_by = Auth::id() ?? 1;
            $production->save();

            return $production;
        });
    }
}
