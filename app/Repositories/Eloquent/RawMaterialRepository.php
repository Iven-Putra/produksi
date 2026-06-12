<?php

namespace App\Repositories\Eloquent;

use App\Models\RawMaterial;
use App\Repositories\Contracts\RawMaterialRepositoryInterface;
use Illuminate\Support\Collection;

class RawMaterialRepository implements RawMaterialRepositoryInterface
{
    public function find(int $id): ?RawMaterial
    {
        return RawMaterial::find($id);
    }

    public function all(): Collection
    {
        return RawMaterial::orderBy('nama_bahan', 'asc')->get();
    }

    public function getLowStock(): Collection
    {
        return RawMaterial::whereColumn('stok_sekarang', '<=', 'stok_minimum')->get();
    }

    public function updateStock(int $id, float $quantity, string $type): bool
    {
        $material = RawMaterial::find($id);
        if ($material) {
            if ($type === 'masuk') {
                $material->stok_sekarang += $quantity;
            } elseif ($type === 'keluar') {
                $material->stok_sekarang -= $quantity;
            }
            return $material->save();
        }
        return false;
    }
}
