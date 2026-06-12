<?php

namespace App\Livewire\Gudang;

use Livewire\Component;
use App\Models\StockOpname as StockOpnameModel;
use App\Models\RawMaterial;
use App\Models\MaterialStock;
use App\Services\InventoryService;
use App\DTOs\StockAdjustmentData;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Exception;

class StockOpname extends Component
{
    use WithPagination;

    public string $search = '';

    // Modal state
    public bool $opnameModalOpen = false;

    // Form Fields
    public ?int $raw_material_id = null;
    public string $tanggal = '';
    public float $stok_sistem = 0;
    public float $stok_fisik = 0;
    public float $selisih = 0;
    public string $note = '';

    public function mount()
    {
        $this->authorizeAccess();
        $this->tanggal = now()->toDateString();
        $this->selectMaterial();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'gudang'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function openOpnameModal()
    {
        $this->resetForm();
        $this->opnameModalOpen = true;
    }

    public function resetForm()
    {
        $this->raw_material_id = RawMaterial::first()?->id;
        $this->tanggal = now()->toDateString();
        $this->stok_fisik = 0;
        $this->note = '';
        $this->selectMaterial();
        $this->resetErrorBag();
    }

    public function selectMaterial()
    {
        if ($this->raw_material_id) {
            $material = RawMaterial::find($this->raw_material_id);
            if ($material) {
                $this->stok_sistem = (float) $material->stok_sekarang;
                $this->calculateDifference();
            }
        }
    }

    public function updatedStokFisik()
    {
        $this->calculateDifference();
    }

    public function calculateDifference()
    {
        $this->selisih = $this->stok_fisik - $this->stok_sistem;
    }

    public function saveOpname(InventoryService $inventoryService)
    {
        $this->authorizeAccess();

        $this->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'tanggal' => 'required|date',
            'stok_fisik' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($inventoryService) {
                $material = RawMaterial::findOrFail($this->raw_material_id);
                $diff = $this->stok_fisik - $material->stok_sekarang;

                // Create Stock Opname record
                $opname = StockOpnameModel::create([
                    'tanggal' => $this->tanggal,
                    'raw_material_id' => $this->raw_material_id,
                    'stok_sistem' => $this->stok_sistem,
                    'stok_fisik' => $this->stok_fisik,
                    'selisih' => $diff,
                    'note' => $this->note,
                    'created_by' => Auth::id() ?? 1,
                ]);

                // Adjust stock in ledger (relative adjustment)
                // If diff is positive: stock increased. If negative: stock decreased.
                $tipe = 'penyesuaian';
                
                $data = StockAdjustmentData::fromArray([
                    'raw_material_id' => $this->raw_material_id,
                    'tipe' => $tipe,
                    'jumlah' => $diff, // relative change
                    'keterangan' => "Stock opname tanggal {$this->tanggal}: {$this->note}",
                    'reference_id' => $opname->id,
                    'reference_type' => StockOpnameModel::class,
                ]);

                $inventoryService->adjustMaterialStock($data);
            });

            $this->dispatch('swal', message: 'Hasil stock opname berhasil disimpan dan stok disesuaikan.', type: 'success');
            $this->opnameModalOpen = false;
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal memproses stock opname.', type: 'danger');
        }
    }

    public function render()
    {
        $opnames = StockOpnameModel::with(['rawMaterial', 'creator'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        $rawMaterials = RawMaterial::orderBy('nama_bahan', 'asc')->get();

        return view('livewire.gudang.stock-opname', [
            'opnames' => $opnames,
            'rawMaterials' => $rawMaterials,
        ]);
    }
}
