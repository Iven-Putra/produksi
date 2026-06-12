<?php

namespace App\Repositories\Contracts;

use App\Models\Production;
use Illuminate\Support\Collection;

interface ProductionRepositoryInterface
{
    public function find(int $id): ?Production;
    
    public function all(): Collection;
    
    public function getPendingApproval(): Collection;
    
    public function getRecentProductions(int $limit = 5): Collection;
    
    public function create(array $data): Production;
    
    public function update(int $id, array $data): bool;
}
