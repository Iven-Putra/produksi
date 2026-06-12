<?php

namespace App\Livewire\Sales;

use Livewire\Component;
use App\Models\Sales;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Customer;
use App\DTOs\SalesData;
use App\Actions\Sales\ProcessSalesAction;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Exception;

class SalesTransaction extends Component
{
    use WithPagination;

    public string $search = '';

    // Cart State
    public array $cart = []; // productId => ['name', 'price', 'qty', 'subtotal', 'max_stock']
    public float $cartTotal = 0;
    
    // Parent fields
    public ?int $customer_id = null;
    public string $tanggal = '';

    // Invoice Print State
    public ?Sales $invoiceToPrint = null;
    public bool $printModalOpen = false;

    public function mount()
    {
        $this->authorizeAccess();
        $this->tanggal = now()->toDateString();
        $this->customer_id = Customer::first()?->id;
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'kasir'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    // --- POS Cart Operations ---

    public function addToCart(int $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Sum total available finished stock across all unexpired batches
        $availableStock = (float) ProductInventory::where('product_id', $productId)
            ->where('stok', '>', 0)
            ->where('expired_date', '>=', now()->toDateString())
            ->sum('stok');

        if ($availableStock <= 0) {
            $this->dispatch('swal', message: "Stok roti ini sedang kosong di etalase.", type: 'warning');
            return;
        }

        if (isset($this->cart[$productId])) {
            $newQty = $this->cart[$productId]['qty'] + 1;
            if ($newQty > $availableStock) {
                $this->dispatch('swal', message: "Jumlah pembelian melebihi stok yang tersedia.", type: 'warning');
                return;
            }
            $this->cart[$productId]['qty'] = $newQty;
            $this->cart[$productId]['subtotal'] = $newQty * $product->harga_jual;
        } else {
            $this->cart[$productId] = [
                'id' => $productId,
                'name' => $product->nama_produk,
                'price' => (float) $product->harga_jual,
                'qty' => 1,
                'subtotal' => (float) $product->harga_jual,
                'max_stock' => $availableStock,
            ];
        }

        $this->recalculateCart();
    }

    public function updateQty(int $productId, float $qty)
    {
        if ($qty <= 0) {
            $this->removeFromCart($productId);
            return;
        }

        if (isset($this->cart[$productId])) {
            $maxStock = $this->cart[$productId]['max_stock'];
            if ($qty > $maxStock) {
                $this->dispatch('swal', message: "Jumlah pembelian melebihi stok yang tersedia ({$maxStock} Pcs).", type: 'warning');
                $qty = $maxStock;
            }

            $this->cart[$productId]['qty'] = $qty;
            $this->cart[$productId]['subtotal'] = $qty * $this->cart[$productId]['price'];
        }

        $this->recalculateCart();
    }

    public function removeFromCart(int $productId)
    {
        if (isset($this->cart[$productId])) {
            unset($this->cart[$productId]);
        }
        $this->recalculateCart();
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->cartTotal = 0;
    }

    public function recalculateCart()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['subtotal'];
        }
        $this->cartTotal = $total;
    }

    // --- POS Checkout & Invoice ---

    public function checkout(ProcessSalesAction $salesAction)
    {
        $this->authorizeAccess();

        if (empty($this->cart)) {
            $this->dispatch('swal', message: 'Keranjang belanja Anda masih kosong.', type: 'warning');
            return;
        }

        $this->validate([
            'customer_id' => 'required|exists:customers,id',
            'tanggal' => 'required|date',
        ]);

        // Map cart items into DTO items list
        $itemsData = [];
        foreach ($this->cart as $item) {
            $itemsData[] = [
                'product_id' => $item['id'],
                'qty' => $item['qty'],
                'harga' => $item['price'],
            ];
        }

        $dto = SalesData::fromArray([
            'customer_id' => $this->customer_id,
            'tanggal' => $this->tanggal,
            'total' => $this->cartTotal,
            'items' => $itemsData,
        ]);

        try {
            // Process POS sale using FIFO reduction action
            $sales = $salesAction->execute($dto);

            // Load relations to render printable invoice
            $this->invoiceToPrint = Sales::with(['customer', 'items.productInventory.product'])->findOrFail($sales->id);
            
            $this->clearCart();
            
            // Show receipt modal
            $this->printModalOpen = true;
            $this->dispatch('swal', message: 'Penjualan berhasil disimpan! Invoice siap cetak.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('swal', message: $e->getMessage(), type: 'danger');
        }
    }

    public function closeReceipt()
    {
        $this->printModalOpen = false;
        $this->invoiceToPrint = null;
    }

    public function render()
    {
        // Query products that have available unexpired finished goods stock in warehouse
        // We select the product info and calculate the sum of stok in product_inventories
        $productsQuery = Product::with('category')
            ->where('status', 'aktif')
            ->where(function ($query) {
                $query->where('nama_produk', 'like', '%' . $this->search . '%')
                      ->orWhere('kode_produk', 'like', '%' . $this->search . '%');
            });

        // Add virtual total stock column
        $products = $productsQuery->paginate(9);

        // Calculate available stocks for these products
        $availableStocks = [];
        foreach ($products as $prod) {
            $availableStocks[$prod->id] = (float) ProductInventory::where('product_id', $prod->id)
                ->where('stok', '>', 0)
                ->where('expired_date', '>=', now()->toDateString())
                ->sum('stok');
        }

        $customers = Customer::orderBy('nama', 'asc')->get();

        return view('livewire.sales.sales-transaction', [
            'products' => $products,
            'availableStocks' => $availableStocks,
            'customers' => $customers,
        ]);
    }
}
