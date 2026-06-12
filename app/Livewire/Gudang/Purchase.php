<?php

namespace App\Livewire\Gudang;

use Livewire\Component;
use App\Models\Purchase as PurchaseModel;
use App\Models\PurchaseItem;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\MaterialStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use Exception;

class Purchase extends Component
{
    use WithPagination;

    public string $search = '';

    // Modal state
    public bool $purchaseModalOpen = false;

    // Form Parent Fields
    public ?int $supplier_id = null;
    public string $tanggal = '';
    public float $total = 0;

    // Dynamic Item Rows
    public array $items = [];

    public function mount()
    {
        $this->authorizeAccess();
        $this->supplier_id = Supplier::first()?->id;
        $this->tanggal = now()->toDateString();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'gudang'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function openPurchaseModal()
    {
        $this->resetForm();
        $this->purchaseModalOpen = true;
    }

    public function resetForm()
    {
        $this->supplier_id = Supplier::first()?->id;
        $this->tanggal = now()->toDateString();
        $this->total = 0;
        $this->items = [
            [
                'raw_material_id' => RawMaterial::first()?->id,
                'qty' => 1000,
                'harga' => (float)(RawMaterial::first()?->harga_per_satuan ?? 0),
                'subtotal' => 0,
            ]
        ];
        $this->recalculateTotal();
        $this->resetErrorBag();
    }

    public function addItemRow()
    {
        $firstMaterial = RawMaterial::first();
        $this->items[] = [
            'raw_material_id' => $firstMaterial?->id,
            'qty' => 1000,
            'harga' => (float)($firstMaterial?->harga_per_satuan ?? 0),
            'subtotal' => 0,
        ];
        $this->recalculateTotal();
    }

    public function removeItemRow(int $index)
    {
        if (count($this->items) > 1) {
            unset($this->items[$index]);
            $this->items = array_values($this->items); // re-index
            $this->recalculateTotal();
        }
    }

    public function updatedItems($value, $key)
    {
        // Format of $key: index.property, e.g., "0.raw_material_id" or "0.qty"
        $parts = explode('.', $key);
        if (count($parts) === 2) {
            $index = (int) $parts[0];
            $property = $parts[1];

            // If material selected, auto-update the price
            if ($property === 'raw_material_id') {
                $material = RawMaterial::find($this->items[$index]['raw_material_id']);
                if ($material) {
                    $this->items[$index]['harga'] = (float) $material->harga_per_satuan;
                }
            }

            // Recalculate row subtotal
            $qty = (float) ($this->items[$index]['qty'] ?? 0);
            $harga = (float) ($this->items[$index]['harga'] ?? 0);
            $this->items[$index]['subtotal'] = $qty * $harga;
        }
        $this->recalculateTotal();
    }

    public function recalculateTotal()
    {
        $total = 0;
        foreach ($this->items as $index => $item) {
            $subtotal = (float)($item['qty'] ?? 0) * (float)($item['harga'] ?? 0);
            $this->items[$index]['subtotal'] = $subtotal;
            $total += $subtotal;
        }
        $this->total = $total;
    }

    public function savePurchase()
    {
        $this->authorizeAccess();

        $this->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal' => 'required|date',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.qty' => 'required|numeric|min:0.001',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () {
                // Generate PO Number
                $dateStr = now()->format('Ymd');
                $randomStr = strtoupper(Str::random(4));
                $poNumber = "PO-{$dateStr}-{$randomStr}";

                // Create Purchase
                $purchase = PurchaseModel::create([
                    'nomor_pembelian' => $poNumber,
                    'supplier_id' => $supplierId = $this->supplier_id,
                    'tanggal' => $this->tanggal,
                    'total' => $this->total,
                ]);

                // Create Items & Update Stock + Price
                foreach ($this->items as $item) {
                    $materialId = (int) $item['raw_material_id'];
                    $qty = (float) $item['qty'];
                    $harga = (float) $item['harga'];
                    $subtotal = $qty * $harga;

                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'raw_material_id' => $materialId,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ]);

                    // Update material stock and harga_per_satuan (market rate adjustment)
                    $material = RawMaterial::findOrFail($materialId);
                    $material->stok_sekarang += $qty;
                    $material->harga_per_satuan = $harga; // Update to latest purchase price
                    $material->save();

                    // Log ledger entry
                    MaterialStock::create([
                        'raw_material_id' => $materialId,
                        'tipe' => 'masuk',
                        'jumlah' => $qty,
                        'reference_id' => $purchase->id,
                        'reference_type' => PurchaseModel::class,
                        'keterangan' => "Penerimaan stok dari pembelian {$poNumber}",
                    ]);
                }
            });

            $this->dispatch('swal', message: 'Faktur pembelian berhasil dicatat. Stok bahan baku dan harga satuan ter-update.', type: 'success');
            $this->purchaseModalOpen = false;
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal mencatat faktur pembelian.', type: 'danger');
        }
    }

    public function render()
    {
        $purchases = PurchaseModel::with(['supplier', 'items.rawMaterial'])
            ->where('nomor_pembelian', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        $suppliers = Supplier::orderBy('nama_supplier', 'asc')->get();
        $rawMaterials = RawMaterial::orderBy('nama_bahan', 'asc')->get();

        return view('livewire.gudang.purchase', [
            'purchases' => $purchases,
            'suppliers' => $suppliers,
            'rawMaterials' => $rawMaterials,
        ]);
    }
}
