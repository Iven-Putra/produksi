<?php

namespace App\DTOs;

class SalesData
{
    /**
     * @param int $customerId
     * @param string $tanggal
     * @param float $total
     * @param array $items Array of items containing ['product_id', 'qty', 'harga']
     */
    public function __construct(
        public readonly int $customerId,
        public readonly string $tanggal,
        public readonly float $total,
        public readonly array $items
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            customerId: (int) $data['customer_id'],
            tanggal: $data['tanggal'] ?? now()->toDateString(),
            total: (float) $data['total'],
            items: $data['items'] // Format: [['product_id' => x, 'qty' => y, 'harga' => z], ...]
        );
    }
}
