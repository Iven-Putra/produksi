<?php

namespace App\DTOs;

class StockAdjustmentData
{
    public function __construct(
        public readonly int $rawMaterialId,
        public readonly string $tipe, // 'masuk', 'keluar', 'penyesuaian', 'mutasi'
        public readonly float $jumlah,
        public readonly ?string $keterangan = null,
        public readonly ?int $referenceId = null,
        public readonly ?string $referenceType = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            rawMaterialId: (int) $data['raw_material_id'],
            tipe: $data['tipe'],
            jumlah: (float) $data['jumlah'],
            keterangan: $data['keterangan'] ?? null,
            referenceId: isset($data['reference_id']) ? (int) $data['reference_id'] : null,
            referenceType: $data['reference_type'] ?? null
        );
    }
}
