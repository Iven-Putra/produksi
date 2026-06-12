<?php

namespace App\Livewire\ProductInventory;

use Livewire\Component;
use App\Models\ProductInventory;
use App\Models\Product;
use Livewire\WithPagination;
use Carbon\Carbon;

class StockList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = ''; // '', 'aktif', 'expired', 'near_expired', 'habis'

    public function mount()
    {
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'manager_produksi', 'kasir'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function render()
    {
        $today = Carbon::today()->toDateString();
        $nearExpiryThreshold = Carbon::today()->addDays(1)->toDateString(); // 1-2 days left

        $query = ProductInventory::with(['product', 'production'])
            ->orderBy('id', 'desc');

        if ($this->search) {
            $query->where('batch_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('product', function($q) {
                      $q->where('nama_produk', 'like', '%' . $this->search . '%');
                  });
        }

        // Apply shelf-life and stock status filters
        if ($this->filterStatus === 'aktif') {
            $query->where('stok', '>', 0)->where('expired_date', '>=', $today);
        } elseif ($this->filterStatus === 'expired') {
            $query->where('stok', '>', 0)->where('expired_date', '<', $today);
        } elseif ($this->filterStatus === 'near_expired') {
            $query->where('stok', '>', 0)
                  ->whereBetween('expired_date', [$today, $nearExpiryThreshold]);
        } elseif ($this->filterStatus === 'habis') {
            $query->where('stok', '=', 0);
        }

        $inventories = $query->paginate(10);

        return view('livewire.product-inventory.stock-list', [
            'inventories' => $inventories,
        ]);
    }
}
