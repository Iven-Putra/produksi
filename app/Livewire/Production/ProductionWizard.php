<?php

namespace App\Livewire\Production;

use Livewire\Component;
use App\Models\Production;
use App\Models\ProductionMaterial;
use App\Models\WorkOrder;
use App\Actions\Production\CompleteProductionAction;
use App\Events\ProductionCompleted;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;

class ProductionWizard extends Component
{
    public int $step = 1; // 1: Select Batch, 2: Validate & Start, 3: In Progress & Input Results

    public ?int $selectedProductionId = null;
    public ?Production $selectedProduction = null;

    // Form fields for starting production (Step 2)
    public string $operator = '';

    // Form fields for completing production (Step 3)
    public float $qty_berhasil = 0;
    public float $qty_reject = 0;
    public string $hasil_catatan = '';

    // Custom actual usages (raw material ID => quantity)
    public array $actualUsages = [];

    public function mount()
    {
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        // Staff and Manager and Admin can execute wizard
        if (!in_array($role, ['super_admin', 'manager_produksi', 'staff_produksi'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    // Step 1: Select a schedule
    public function selectProduction(int $id)
    {
        $this->selectedProductionId = $id;
        $this->selectedProduction = Production::with(['product.recipes.rawMaterial', 'materials.rawMaterial'])->findOrFail($id);

        if ($this->selectedProduction->status === 'Produksi') {
            // If already running, load work order and jump to step 3 directly
            $wo = WorkOrder::where('production_id', $id)->first();
            $this->operator = $wo ? $wo->operator : '';
            $this->qty_berhasil = (float) $this->selectedProduction->target_produksi;
            $this->qty_reject = 0;
            
            // Prefill actual usages
            foreach ($this->selectedProduction->materials as $mat) {
                $this->actualUsages[$mat->raw_material_id] = (float) $mat->qty_resep;
            }

            $this->step = 3;
        } else {
            $this->step = 2;
            $this->operator = '';
        }
    }

    // Step 2: Start Work Order
    public function startWorkOrder()
    {
        $this->authorizeAccess();
        
        $this->validate([
            'operator' => 'required|string|min:3',
        ]);

        try {
            DB::transaction(function () {
                // Update status to Produksi
                $this->selectedProduction->status = 'Produksi';
                $this->selectedProduction->save();

                // Create Work Order
                $dateStr = now()->format('Ymd');
                $randomStr = strtoupper(uniqid());
                $woNumber = "WO-{$dateStr}-" . substr($randomStr, -4);

                WorkOrder::create([
                    'production_id' => $this->selectedProduction->id,
                    'nomor_work_order' => $woNumber,
                    'operator' => $this->operator,
                    'waktu_mulai' => now(),
                ]);
            });

            // Refresh model and set up values for step 3
            $this->selectedProduction->refresh();
            $this->qty_berhasil = (float) $this->selectedProduction->target_produksi;
            $this->qty_reject = 0;
            
            // Prefill actual usages array
            foreach ($this->selectedProduction->materials as $mat) {
                $this->actualUsages[$mat->raw_material_id] = (float) $mat->qty_resep;
            }

            $this->step = 3;
            $this->dispatch('swal', message: 'Work Order dimulai! Produksi sedang berlangsung.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal memulai Work Order.', type: 'danger');
        }
    }

    // Step 3: Complete Production
    public function completeProduction(CompleteProductionAction $completeAction)
    {
        $this->authorizeAccess();

        $this->validate([
            'qty_berhasil' => 'required|numeric|min:0.1',
            'qty_reject' => 'required|numeric|min:0',
            'hasil_catatan' => 'nullable|string',
            'actualUsages.*' => 'required|numeric|min:0.001',
        ]);

        try {
            $production = $completeAction->execute(
                productionId: $this->selectedProduction->id,
                qtyBerhasil: $this->qty_berhasil,
                qtyReject: $this->qty_reject,
                actualMaterialUsages: $this->actualUsages
            );

            // Record work order end time
            $wo = WorkOrder::where('production_id', $this->selectedProduction->id)
                ->whereNull('waktu_selesai')
                ->first();
            if ($wo) {
                $wo->waktu_selesai = now();
                $wo->save();
            }

            // Update notes
            $production->catatan = $this->hasil_catatan;
            $production->save();

            // Fire completed event to trigger notifications
            event(new ProductionCompleted($production));

            $this->dispatch('swal', message: "Produksi selesai! Roti ditransfer ke gudang jadi. HPP terhitung otomatis: Rp " . number_format($production->hpp_per_pcs, 2, ',', '.'), type: 'success');
            
            // Reset Wizard
            $this->resetWizard();
        } catch (Exception $e) {
            $this->dispatch('swal', message: $e->getMessage(), type: 'danger');
        }
    }

    public function resetWizard()
    {
        $this->step = 1;
        $this->selectedProductionId = null;
        $this->selectedProduction = null;
        $this->operator = '';
        $this->qty_berhasil = 0;
        $this->qty_reject = 0;
        $this->hasil_catatan = '';
        $this->actualUsages = [];
    }

    public function render()
    {
        // Fetch schedules that are approved or already running
        $activeProductions = Production::with(['product', 'creator'])
            ->whereIn('status', ['Disetujui', 'Produksi'])
            ->orderBy('id', 'desc')
            ->get();

        return view('livewire.production.production-wizard', [
            'activeProductions' => $activeProductions,
        ]);
    }
}
