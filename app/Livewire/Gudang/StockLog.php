<?php

namespace App\Livewire\Gudang;

use Livewire\Component;
use App\Models\MaterialStock;
use App\Models\RawMaterial;
use App\DTOs\StockAdjustmentData;
use App\Services\InventoryService;
use Livewire\WithPagination;

class StockLog extends Component
{
    use WithPagination;

    // Filters
    public ?int $filterMaterial = null;
    public string $filterType = ''; // '', 'masuk', 'keluar', 'penyesuaian', 'mutasi'
    
    // Modal state
    public bool $adjustmentModalOpen = false;

    // Form Fields
    public ?int $raw_material_id = null;
    public string $tipe = 'masuk'; // 'masuk', 'keluar', 'penyesuaian'
    public float $jumlah = 0;
    public string $keterangan = '';

    public function mount()
    {
        $this->authorizeAccess();
        $this->raw_material_id = RawMaterial::first()?->id;
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'gudang'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function openAdjustmentModal()
    {
        $this->resetForm();
        $this->adjustmentModalOpen = true;
    }

    public function resetForm()
    {
        $this->raw_material_id = RawMaterial::first()?->id;
        $this->tipe = 'masuk';
        $this->jumlah = 0;
        $this->keterangan = '';
        $this->resetErrorBag();
    }

    public function saveAdjustment(InventoryService $inventoryService)
    {
        $this->authorizeAccess();

        $this->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'tipe' => 'required|in:masuk,keluar,penyesuaian',
            'jumlah' => 'required|numeric|min:0.001',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $data = StockAdjustmentData::fromArray([
            'raw_material_id' => $this->raw_material_id,
            'tipe' => $this->tipe,
            'jumlah' => $this->jumlah,
            'keterangan' => $this->keterangan ?? 'Penyesuaian stok manual',
        ]);

        try {
            $inventoryService->adjustMaterialStock($data);
            $this->dispatch('swal', message: 'Transaksi stok manual berhasil dicatat.', type: 'success');
            $this->adjustmentModalOpen = false;
        } catch (\Exception $e) {
            $this->dispatch('swal', message: 'Gagal mencatat transaksi stok.', type: 'danger');
        }
    }

    public function render()
    {
        $query = MaterialStock::with('rawMaterial')
            ->orderBy('id', 'desc');

        if ($this->filterMaterial) {
            $query->where('raw_material_id', $this->filterMaterial);
        }

        if ($this->filterType) {
            $query->where('tipe', $this->filterType);
        }

        $stockLogs = $query->paginate(15);
        $rawMaterials = RawMaterial::orderBy('nama_bahan', 'asc')->get();

        return view('livewire.gudang.stock-log', [
            'stockLogs' => $stockLogs,
            'rawMaterials' => $rawMaterials,
        ]);
    }
}
