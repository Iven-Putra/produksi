<?php

namespace App\Repositories\Contracts;

use App\Models\RawMaterial;
use Illuminate\Support\Collection;

interface RawMaterialRepositoryInterface
{
    public function find(int $id): ?RawMaterial;
    
    public function all(): Collection;
    
    public function getLowStock(): Collection;
    
    public function updateStock(int $id, float $quantity, string $type): bool;
}
