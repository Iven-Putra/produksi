<?php

namespace App\Repositories\Eloquent;

use App\Models\Production;
use App\Repositories\Contracts\ProductionRepositoryInterface;
use Illuminate\Support\Collection;

class ProductionRepository implements ProductionRepositoryInterface
{
    public function find(int $id): ?Production
    {
        return Production::with(['product', 'materials.rawMaterial', 'workOrders', 'qualityControl'])->find($id);
    }

    public function all(): Collection
    {
        return Production::with('product')->orderBy('id', 'desc')->get();
    }

    public function getPendingApproval(): Collection
    {
        return Production::with('product')
            ->where('status', 'Menunggu Approval')
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getRecentProductions(int $limit = 5): Collection
    {
        return Production::with('product')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    public function create(array $data): Production
    {
        return Production::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $production = Production::find($id);
        if ($production) {
            return $production->update($data);
        }
        return false;
    }
}
