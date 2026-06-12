<?php

namespace App\Actions\Production;

use App\Models\Production;
use App\DTOs\ProductionData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CreateProductionAction
{
    public function execute(ProductionData $data, string $status = 'Draft'): Production
    {
        // Generate unique nomor produksi
        $dateStr = now()->format('Ymd');
        $randomStr = strtoupper(Str::random(4));
        $productionNumber = "PRD-{$dateStr}-{$randomStr}";

        return Production::create([
            'nomor_produksi' => $productionNumber,
            'tanggal_produksi' => $data->tanggalProduksi,
            'product_id' => $data->productId,
            'target_produksi' => $data->targetProduksi,
            'shift' => $data->shift,
            'status' => $status,
            'biaya_tenaga_kerja' => $data->biayaTenagaKerja,
            'biaya_overhead' => $data->biayaOverhead,
            'catatan' => $data->catatan,
            'created_by' => Auth::id() ?? 1, // Fallback to 1 for seeds/tests
        ]);
    }
}
