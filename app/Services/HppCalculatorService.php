<?php

namespace App\Services;

use App\Models\Production;
use App\Models\Product;

class HppCalculatorService
{
    /**
     * Calculate total material cost for a production batch based on used materials.
     */
    public function calculateMaterialCost(Production $production): float
    {
        return $production->materials->sum(function ($material) {
            return $material->qty_aktual * $material->harga_satuan;
        });
    }

    /**
     * Calculate final HPP per pcs for a completed production run.
     */
    public function calculateHppPerUnit(Production $production): float
    {
        if ($production->qty_berhasil <= 0) {
            return 0;
        }

        $materialCost = $this->calculateMaterialCost($production);
        $totalCost = $materialCost + $production->biaya_tenaga_kerja + $production->biaya_overhead;

        return $totalCost / $production->qty_berhasil;
    }

    /**
     * Calculate profit margin percentage for a product based on its sale price and HPP.
     */
    public function calculateMargin(float $salePrice, float $hpp): float
    {
        if ($salePrice <= 0) {
            return 0;
        }

        return (($salePrice - $hpp) / $salePrice) * 100;
    }

    /**
     * Get detailed HPP and margin summary for a production batch.
     *
     * @return array Contains: material_cost, total_cost, hpp_per_unit, margin_percent
     */
    public function getProductionSummary(Production $production): array
    {
        $materialCost = $this->calculateMaterialCost($production);
        $totalCost = $materialCost + $production->biaya_tenaga_kerja + $production->biaya_overhead;
        $hppPerUnit = $production->qty_berhasil > 0 ? ($totalCost / $production->qty_berhasil) : 0;
        
        $product = $production->product;
        $salePrice = $product ? (float) $product->harga_jual : 0.0;
        $margin = $this->calculateMargin($salePrice, $hppPerUnit);

        return [
            'material_cost' => $materialCost,
            'total_cost' => $totalCost,
            'hpp_per_unit' => $hppPerUnit,
            'margin_percent' => $margin,
        ];
    }
}
