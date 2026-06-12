<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductInventory;
use App\Models\Customer;
use Livewire\Livewire;
use App\Livewire\Sales\SalesTransaction;
use Carbon\Carbon;

class SalesTransactionTest extends TestCase
{
    use RefreshDatabase;

    private User $kasir;
    private Product $product;
    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kasir = User::factory()->create([
            'role' => 'kasir',
            'email' => 'kasir@bakery.com',
            'password' => bcrypt('password')
        ]);

        $category = Category::create([
            'nama_kategori' => 'Roti Manis',
            'deskripsi' => 'Roti manis'
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'kode_produk' => 'PROD-ROTCOK',
            'nama_produk' => 'Roti Cokelat',
            'deskripsi' => 'Roti isi cokelat',
            'harga_jual' => 8000,
            'berat' => 80,
            'status' => 'aktif'
        ]);

        $this->customer = Customer::create([
            'kode_pelanggan' => 'CUST-001',
            'nama' => 'Budi Retail',
            'telepon' => '0812345678',
            'alamat' => 'Surabaya'
        ]);
    }

    public function test_product_expiring_today_is_available()
    {
        // Create inventory item expiring today
        ProductInventory::create([
            'product_id' => $this->product->id,
            'production_id' => null,
            'batch_number' => 'BATCH-001',
            'tanggal_produksi' => Carbon::today()->subDays(3)->toDateString(),
            'expired_date' => Carbon::today()->toDateString(), // Expiring today
            'stok_awal' => 100,
            'stok' => 100
        ]);

        Livewire::actingAs($this->kasir)
            ->test(SalesTransaction::class)
            ->assertSet('customer_id', $this->customer->id)
            ->call('addToCart', $this->product->id)
            ->assertSet('cart.' . $this->product->id . '.qty', 1)
            ->assertSet('cart.' . $this->product->id . '.max_stock', 100.0);
    }

    public function test_product_expired_yesterday_is_unavailable()
    {
        // Create inventory item expiring yesterday
        ProductInventory::create([
            'product_id' => $this->product->id,
            'production_id' => null,
            'batch_number' => 'BATCH-002',
            'tanggal_produksi' => Carbon::today()->subDays(4)->toDateString(),
            'expired_date' => Carbon::today()->subDay()->toDateString(), // Expired yesterday
            'stok_awal' => 100,
            'stok' => 100
        ]);

        Livewire::actingAs($this->kasir)
            ->test(SalesTransaction::class)
            ->call('addToCart', $this->product->id)
            ->assertDontSee('cart.' . $this->product->id)
            ->assertDispatched('swal'); // Dispatches stock empty warning alert
    }
}
