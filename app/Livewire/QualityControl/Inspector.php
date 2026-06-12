<?php

namespace App\Livewire\QualityControl;

use Livewire\Component;
use App\Models\QualityControl;
use App\Models\Production;
use App\Models\ProductInventory;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\WithPagination;
use Exception;

class Inspector extends Component
{
    use WithPagination;

    public string $filterStatus = ''; // '', 'Lulus', 'Rework', 'Reject'
    public string $search = '';

    // Modal state
    public bool $qcModalOpen = false;

    // Form Fields
    public ?int $productionId = null;
    public ?Production $selectedProduction = null;
    
    // Checklist items
    public bool $warna = true;
    public bool $tekstur = true;
    public bool $aroma = true;
    public bool $ukuran = true;
    public bool $kemasan = true;

    public string $status = 'Lulus'; // 'Lulus', 'Rework', 'Reject'
    public string $catatan = '';

    public function mount()
    {
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'quality_control'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function openQcModal(int $productionId)
    {
        $this->resetForm();
        $this->productionId = $productionId;
        $this->selectedProduction = Production::with('product')->findOrFail($productionId);
        $this->qcModalOpen = true;
    }

    public function resetForm()
    {
        $this->productionId = null;
        $this->selectedProduction = null;
        $this->warna = true;
        $this->tekstur = true;
        $this->aroma = true;
        $this->ukuran = true;
        $this->kemasan = true;
        $this->status = 'Lulus';
        $this->catatan = '';
        $this->resetErrorBag();
    }

    public function saveQc()
    {
        $this->authorizeAccess();

        $this->validate([
            'status' => 'required|in:Lulus,Rework,Reject',
            'catatan' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () {
                // Generate QC Number
                $dateStr = now()->format('Ymd');
                $randomStr = strtoupper(uniqid());
                $qcNumber = "QC-{$dateStr}-" . substr($randomStr, -4);

                // Create Quality Control record
                $qc = QualityControl::create([
                    'production_id' => $this->productionId,
                    'nomor_qc' => $qcNumber,
                    'tanggal' => now()->toDateString(),
                    'warna' => $this->warna,
                    'tekstur' => $this->tekstur,
                    'aroma' => $this->aroma,
                    'ukuran' => $this->ukuran,
                    'kemasan' => $this->kemasan,
                    'status' => $this->status,
                    'catatan' => $this->catatan,
                    'checked_by' => Auth::id() ?? 1,
                ]);

                // Check Finished Goods Inventory
                $inventory = ProductInventory::where('production_id', $this->productionId)->first();
                if ($inventory) {
                    if ($this->status === 'Lulus') {
                        // Keep stock as qty_berhasil (available to sell)
                        // Do nothing, already created by CompleteProductionAction
                    } elseif ($this->status === 'Reject') {
                        // Clear stock to 0 because the batch is ruined
                        $inventory->stok = 0;
                        $inventory->save();
                    } elseif ($this->status === 'Rework') {
                        // Remove from inventory because it goes back to kitchen
                        $inventory->stok = 0;
                        $inventory->save();
                    }
                }

                // If QC fails (Reject / Rework), send warning notification
                if ($this->status !== 'Lulus') {
                    $managers = User::whereIn('role', ['super_admin', 'manager_produksi', 'owner'])->get();
                    Notification::send($managers, new SystemAlertNotification(
                        title: "Kegagalan Quality Control!",
                        message: "Hasil QC untuk jadwal {$this->selectedProduction->nomor_produksi} dinyatakan {$this->status} oleh Inspector.",
                        type: 'danger',
                        link: '/quality-control'
                    ));
                }
            });

            $this->dispatch('swal', message: "Inspeksi QC {$this->status} berhasil dicatat.", type: 'success');
            $this->qcModalOpen = false;
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal mencatat data QC.', type: 'danger');
        }
    }

    public function render()
    {
        // Fetch completed productions that need QC check (don't have QC record yet)
        $pendingQc = Production::with('product')
            ->where('status', 'Selesai')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('quality_controls')
                    ->whereColumn('quality_controls.production_id', 'productions.id');
            })
            ->get();

        // Fetch past audited QCs
        $query = QualityControl::with(['production.product', 'inspector'])
            ->orderBy('id', 'desc');

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        if ($this->search) {
            $query->where('nomor_qc', 'like', '%' . $this->search . '%')
                  ->orWhereHas('production', function($q) {
                      $q->where('nomor_produksi', 'like', '%' . $this->search . '%');
                  });
        }

        $auditedQc = $query->paginate(10);

        return view('livewire.quality-control.inspector', [
            'pendingQc' => $pendingQc,
            'auditedQc' => $auditedQc,
        ]);
    }
}
