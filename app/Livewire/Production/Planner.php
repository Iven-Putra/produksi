<?php

namespace App\Livewire\Production;

use Livewire\Component;
use App\Models\Production;
use App\Models\Product;
use App\Models\User;
use App\DTOs\ProductionData;
use App\Actions\Production\CreateProductionAction;
use App\Actions\Production\ApproveProductionAction;
use App\Notifications\SystemAlertNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\WithPagination;
use Exception;

class Planner extends Component
{
    use WithPagination;

    public string $statusFilter = ''; // '', 'Draft', 'Menunggu Approval', 'Disetujui', 'Produksi', 'Selesai', 'Dibatalkan'
    
    // Modal state
    public bool $planModalOpen = false;

    // Form fields
    public ?int $product_id = null;
    public string $tanggal_produksi = '';
    public float $target_produksi = 100;
    public string $shift = 'pagi';
    public float $biaya_tenaga_kerja = 50000;
    public float $biaya_overhead = 20000;
    public string $catatan = '';

    public function mount()
    {
        $this->authorizeAccess();
        $this->product_id = Product::where('status', 'aktif')->first()?->id;
        $this->tanggal_produksi = now()->toDateString();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'manager_produksi', 'staff_produksi'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function openPlanModal()
    {
        $this->resetForm();
        $this->planModalOpen = true;
    }

    public function resetForm()
    {
        $this->product_id = Product::where('status', 'aktif')->first()?->id;
        $this->tanggal_produksi = now()->toDateString();
        $this->target_produksi = 100;
        $this->shift = 'pagi';
        $this->biaya_tenaga_kerja = 50000;
        $this->biaya_overhead = 20000;
        $this->catatan = '';
        $this->resetErrorBag();
    }

    public function savePlan(CreateProductionAction $createAction)
    {
        $this->authorizeAccess();

        $this->validate([
            'product_id' => 'required|exists:products,id',
            'tanggal_produksi' => 'required|date|after_or_equal:today',
            'target_produksi' => 'required|numeric|min:1',
            'shift' => 'required|in:pagi,siang,malam',
            'biaya_tenaga_kerja' => 'required|numeric|min:0',
            'biaya_overhead' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:255',
        ]);

        $dto = ProductionData::fromArray([
            'product_id' => $this->product_id,
            'target_produksi' => $this->target_produksi,
            'shift' => $this->shift,
            'tanggal_produksi' => $this->tanggal_produksi,
            'biaya_tenaga_kerja' => $this->biaya_tenaga_kerja,
            'biaya_overhead' => $this->biaya_overhead,
            'catatan' => $this->catatan,
        ]);

        try {
            // Staff creates Draft, Manager/Admin can request/approve
            $role = auth()->user()->role;
            $defaultStatus = ($role === 'staff_produksi') ? 'Draft' : 'Menunggu Approval';

            $production = $createAction->execute($dto, $defaultStatus);

            // Notify Manager if status is Menunggu Approval
            if ($defaultStatus === 'Menunggu Approval') {
                $managers = User::whereIn('role', ['super_admin', 'manager_produksi'])->get();
                Notification::send($managers, new SystemAlertNotification(
                    title: "Jadwal Menunggu Approval",
                    message: "Jadwal produksi baru {$production->nomor_produksi} menunggu persetujuan Anda.",
                    type: 'warning',
                    link: '/production/planner'
                ));
            }

            $this->dispatch('swal', message: "Jadwal produksi berhasil dibuat dengan status: {$defaultStatus}.", type: 'success');
            $this->planModalOpen = false;
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menjadwalkan produksi.', type: 'danger');
        }
    }

    public function submitForApproval(int $id)
    {
        $this->authorizeAccess();
        $production = Production::findOrFail($id);
        
        if ($production->status !== 'Draft') {
            $this->dispatch('swal', message: 'Hanya jadwal bertipe Draft yang dapat diajukan.', type: 'warning');
            return;
        }

        $production->status = 'Menunggu Approval';
        $production->save();

        // Notify Managers
        $managers = User::whereIn('role', ['super_admin', 'manager_produksi'])->get();
        Notification::send($managers, new SystemAlertNotification(
            title: "Jadwal Menunggu Approval",
            message: "Jadwal produksi {$production->nomor_produksi} diajukan dan menunggu persetujuan.",
            type: 'warning',
            link: '/production/planner'
        ));

        $this->dispatch('swal', message: 'Jadwal diajukan untuk persetujuan.', type: 'success');
    }

    public function approvePlan(int $id, ApproveProductionAction $approveAction)
    {
        // Only Super Admin and Production Manager can approve
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'manager_produksi'])) {
            $this->dispatch('swal', message: 'Hanya Manajer Produksi dan Admin yang dapat menyetujui jadwal.', type: 'danger');
            return;
        }

        try {
            $production = $approveAction->execute($id);
            $this->dispatch('swal', message: "Jadwal produksi {$production->nomor_produksi} disetujui. Bahan baku berhasil di-reservasi.", type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: $e->getMessage(), type: 'danger');
        }
    }

    public function cancelPlan(int $id)
    {
        $this->authorizeAccess();
        $production = Production::findOrFail($id);

        if (in_array($production->status, ['Selesai', 'Dibatalkan', 'Produksi'])) {
            $this->dispatch('swal', message: 'Jadwal yang sedang berjalan atau sudah selesai tidak dapat dibatalkan.', type: 'warning');
            return;
        }

        $production->status = 'Dibatalkan';
        $production->save();
        $this->dispatch('swal', message: 'Jadwal produksi dibatalkan.', type: 'success');
    }

    public function render()
    {
        $query = Production::with(['product', 'creator', 'approver'])
            ->orderBy('id', 'desc');

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $productions = $query->paginate(10);
        $products = Product::where('status', 'aktif')->orderBy('nama_produk', 'asc')->get();

        return view('livewire.production.planner', [
            'productions' => $productions,
            'products' => $products,
        ]);
    }
}
