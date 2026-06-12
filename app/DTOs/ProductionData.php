<?php

namespace App\DTOs;

class ProductionData
{
    public function __construct(
        public readonly int $productId,
        public readonly float $targetProduksi,
        public readonly string $shift,
        public readonly string $tanggalProduksi,
        public readonly float $biayaTenagaKerja = 0,
        public readonly float $biayaOverhead = 0,
        public readonly ?string $catatan = null,
        public readonly ?string $operator = null
    ) {}

    /**
     * Create DTO from an array (e.g. from Livewire form)
     */
    public static function fromArray(array $data): self
    {
        return new self(
            productId: (int) $data['product_id'],
            targetProduksi: (float) $data['target_produksi'],
            shift: $data['shift'],
            tanggalProduksi: $data['tanggal_produksi'] ?? now()->toDateString(),
            biayaTenagaKerja: (float) ($data['biaya_tenaga_kerja'] ?? 0),
            biayaOverhead: (float) ($data['biaya_overhead'] ?? 0),
            catatan: $data['catatan'] ?? null,
            operator: $data['operator'] ?? null
        );
    }
}
