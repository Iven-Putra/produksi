<?php

namespace App\Livewire\Laporan;

use Livewire\Component;
use App\Models\AuditTrail;
use Livewire\WithPagination;

class AuditTrails extends Component
{
    use WithPagination;

    public string $search = '';
    
    // Modal state
    public bool $detailModalOpen = false;
    public ?array $selectedPayload = null;
    public string $selectedActivity = '';

    public function mount()
    {
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function showDetails(int $id)
    {
        $log = AuditTrail::findOrFail($id);
        $this->selectedPayload = $log->payload;
        $this->selectedActivity = $log->aktivitas;
        $this->detailModalOpen = true;
    }

    public function closeDetailModal()
    {
        $this->detailModalOpen = false;
        $this->selectedPayload = null;
    }

    public function render()
    {
        $query = AuditTrail::with('user')
            ->orderBy('id', 'desc');

        if ($this->search) {
            $query->where('aktivitas', 'like', '%' . $this->search . '%')
                  ->orWhere('ip_address', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function ($q) {
                      $q->where('name', 'like', '%' . $this->search . '%');
                  });
        }

        $logs = $query->paginate(15);

        return view('livewire.laporan.audit-trails', [
            'logs' => $logs,
        ]);
    }
}
