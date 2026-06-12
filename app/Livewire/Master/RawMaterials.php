<?php

namespace App\Livewire\Master;

use Livewire\Component;
use App\Models\RawMaterial;
use App\Models\Supplier;
use Illuminate\Support\Facades\Gate;
use Exception;

class RawMaterials extends Component
{
    public string $activeTab = 'bahan'; // 'bahan', 'supplier'
    
    // Search
    public string $searchMaterial = '';
    public string $searchSupplier = '';

    // Modals states
    public bool $materialModalOpen = false;
    public bool $supplierModalOpen = false;

    // Material Form Fields
    public ?int $materialId = null;
    public string $kode_bahan = '';
    public string $nama_bahan = '';
    public string $satuan = 'gr';
    public float $stok_minimum = 0;
    public float $harga_per_satuan = 0;
    public ?int $supplier_id = null;

    // Supplier Form Fields
    public ?int $supplierId = null;
    public string $kode_supplier = '';
    public string $nama_supplier = '';
    public string $alamat = '';
    public string $telepon = '';
    public string $email = '';

    protected function rules(): array
    {
        if ($this->activeTab === 'bahan') {
            return [
                'kode_bahan' => 'required|string|unique:raw_materials,kode_bahan,' . ($this->materialId ?? 'NULL') . ',id',
                'nama_bahan' => 'required|string|min:3',
                'satuan' => 'required|string',
                'stok_minimum' => 'required|numeric|min:0',
                'harga_per_satuan' => 'required|numeric|min:0',
                'supplier_id' => 'required|exists:suppliers,id',
            ];
        } else {
            return [
                'kode_supplier' => 'required|string|unique:suppliers,kode_supplier,' . ($this->supplierId ?? 'NULL') . ',id',
                'nama_supplier' => 'required|string|min:3',
                'alamat' => 'nullable|string',
                'telepon' => 'nullable|string',
                'email' => 'nullable|email',
            ];
        }
    }

    public function mount()
    {
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        // Super Admin, Manager Produksi, and Gudang can manage raw materials
        if (!in_array($role, ['super_admin', 'manager_produksi', 'gudang'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    // --- Material CRUD ---

    public function openMaterialModal(?int $id = null)
    {
        $this->resetMaterialForm();
        $this->materialId = $id;

        if ($id) {
            $material = RawMaterial::findOrFail($id);
            $this->kode_bahan = $material->kode_bahan;
            $this->nama_bahan = $material->nama_bahan;
            $this->satuan = $material->satuan;
            $this->stok_minimum = (float) $material->stok_minimum;
            $this->harga_per_satuan = (float) $material->harga_per_satuan;
            $this->supplier_id = $material->supplier_id;
        } else {
            $this->kode_bahan = 'MAT-' . strtoupper(uniqid());
        }

        $this->materialModalOpen = true;
    }

    public function resetMaterialForm()
    {
        $this->materialId = null;
        $this->kode_bahan = '';
        $this->nama_bahan = '';
        $this->satuan = 'gr';
        $this->stok_minimum = 0;
        $this->harga_per_satuan = 0;
        $this->supplier_id = Supplier::first()?->id;
        $this->resetErrorBag();
    }

    public function saveMaterial()
    {
        $this->authorizeAccess();
        $this->validate();

        $data = [
            'kode_bahan' => $this->kode_bahan,
            'nama_bahan' => $this->nama_bahan,
            'satuan' => $this->satuan,
            'stok_minimum' => $this->stok_minimum,
            'harga_per_satuan' => $this->harga_per_satuan,
            'supplier_id' => $this->supplier_id,
        ];

        if ($this->materialId) {
            RawMaterial::find($this->materialId)->update($data);
            $this->dispatch('swal', message: 'Bahan baku berhasil diperbarui.', type: 'success');
        } else {
            // New materials start with 0 stock
            $data['stok_sekarang'] = 0;
            RawMaterial::create($data);
            $this->dispatch('swal', message: 'Bahan baku berhasil ditambahkan.', type: 'success');
        }

        $this->materialModalOpen = false;
    }

    public function deleteMaterial(int $id)
    {
        $this->authorizeAccess();
        try {
            $material = RawMaterial::findOrFail($id);
            $material->delete();
            $this->dispatch('swal', message: 'Bahan baku berhasil dihapus.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menghapus bahan baku. Bahan baku ini kemungkinan terikat dalam resep produk.', type: 'danger');
        }
    }

    // --- Supplier CRUD ---

    public function openSupplierModal(?int $id = null)
    {
        $this->resetSupplierForm();
        $this->supplierId = $id;

        if ($id) {
            $supplier = Supplier::findOrFail($id);
            $this->kode_supplier = $supplier->kode_supplier;
            $this->nama_supplier = $supplier->nama_supplier;
            $this->alamat = $supplier->alamat ?? '';
            $this->telepon = $supplier->telepon ?? '';
            $this->email = $supplier->email ?? '';
        } else {
            $this->kode_supplier = 'SUP-' . strtoupper(uniqid());
        }

        $this->supplierModalOpen = true;
    }

    public function resetSupplierForm()
    {
        $this->supplierId = null;
        $this->kode_supplier = '';
        $this->nama_supplier = '';
        $this->alamat = '';
        $this->telepon = '';
        $this->email = '';
        $this->resetErrorBag();
    }

    public function saveSupplier()
    {
        $this->authorizeAccess();
        $this->validate();

        $data = [
            'kode_supplier' => $this->kode_supplier,
            'nama_supplier' => $this->nama_supplier,
            'alamat' => $this->alamat,
            'telepon' => $this->telepon,
            'email' => $this->email,
        ];

        if ($this->supplierId) {
            Supplier::find($this->supplierId)->update($data);
            $this->dispatch('swal', message: 'Supplier berhasil diperbarui.', type: 'success');
        } else {
            Supplier::create($data);
            $this->dispatch('swal', message: 'Supplier berhasil ditambahkan.', type: 'success');
        }

        $this->supplierModalOpen = false;
    }

    public function deleteSupplier(int $id)
    {
        $this->authorizeAccess();
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();
            $this->dispatch('swal', message: 'Supplier berhasil dihapus.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menghapus supplier. Supplier ini terhubung ke beberapa bahan baku.', type: 'danger');
        }
    }

    public function render()
    {
        $materials = RawMaterial::with('supplier')
            ->where(function ($query) {
                $query->where('nama_bahan', 'like', '%' . $this->searchMaterial . '%')
                      ->orWhere('kode_bahan', 'like', '%' . $this->searchMaterial . '%');
            })
            ->orderBy('nama_bahan', 'asc')
            ->paginate(10);

        $suppliers = Supplier::where('nama_supplier', 'like', '%' . $this->searchSupplier . '%')
            ->orWhere('kode_supplier', 'like', '%' . $this->searchSupplier . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        $allSuppliers = Supplier::orderBy('nama_supplier', 'asc')->get();

        return view('livewire.master.raw-materials', [
            'materials' => $materials,
            'suppliers' => $suppliers,
            'allSuppliers' => $allSuppliers,
        ]);
    }
}
