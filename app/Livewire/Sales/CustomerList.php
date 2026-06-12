<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\Customer;
use Livewire\WithPagination;
use Exception;

class CustomerList extends Component
{
    use WithPagination;

    public string $search = '';

    // Modal state
    public bool $customerModalOpen = false;

    // Form fields
    public ?int $customerId = null;
    public string $kode_pelanggan = '';
    public string $nama = '';
    public string $alamat = '';
    public string $telepon = '';

    protected array $rules = [
        'nama' => 'required|string|min:3',
        'alamat' => 'nullable|string',
        'telepon' => 'nullable|string',
    ];

    public function mount()
    {
        $this->authorizeAccess();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'kasir'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    public function openCustomerModal(?int $id = null)
    {
        $this->resetForm();
        $this->customerId = $id;

        if ($id) {
            $customer = Customer::findOrFail($id);
            $this->kode_pelanggan = $customer->kode_pelanggan;
            $this->nama = $customer->nama;
            $this->alamat = $customer->alamat ?? '';
            $this->telepon = $customer->telepon ?? '';
        } else {
            $this->kode_pelanggan = 'CUST-' . strtoupper(uniqid());
        }

        $this->customerModalOpen = true;
    }

    public function resetForm()
    {
        $this->customerId = null;
        $this->kode_pelanggan = '';
        $this->nama = '';
        $this->alamat = '';
        $this->telepon = '';
        $this->resetErrorBag();
    }

    public function saveCustomer()
    {
        $this->authorizeAccess();
        $this->validate();

        $data = [
            'kode_pelanggan' => $this->kode_pelanggan,
            'nama' => $this->nama,
            'alamat' => $this->alamat,
            'telepon' => $this->telepon,
        ];

        if ($this->customerId) {
            Customer::find($this->customerId)->update($data);
            $this->dispatch('swal', message: 'Data pelanggan berhasil diperbarui.', type: 'success');
        } else {
            Customer::create($data);
            $this->dispatch('swal', message: 'Pelanggan baru berhasil ditambahkan.', type: 'success');
        }

        $this->customerModalOpen = false;
    }

    public function deleteCustomer(int $id)
    {
        $this->authorizeAccess();
        try {
            $customer = Customer::findOrFail($id);
            $customer->delete();
            $this->dispatch('swal', message: 'Data pelanggan berhasil dihapus.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: 'Gagal menghapus pelanggan. Pelanggan ini tercatat memiliki transaksi penjualan sebelumnya.', type: 'danger');
        }
    }

    public function render()
    {
        $customers = Customer::where('nama', 'like', '%' . $this->search . '%')
            ->orWhere('kode_pelanggan', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.sales.customer-list', [
            'customers' => $customers,
        ]);
    }
}
