<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Production;
use App\Models\Sales;
use App\Models\SalesItem;
use App\Models\RawMaterial;
use App\Models\Purchase;
use App\Models\ProductInventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class Dashboard extends Component
{
    public float $totalProduksiHariIni = 0;
    public float $totalPenjualanHariIni = 0;
    public float $totalRejectHariIni = 0;
    public float $nilaiPersediaan = 0;
    public float $totalPembelianBulanIni = 0;

    // Chart Data Arrays
    public array $chartProduksiHarian = [];
    public array $chartPenjualanBulanan = [];
    public array $chartProdukTerlaris = [];
    public array $chartTrendReject = [];

    public function mount()
    {
        $this->loadKPIs();
        $this->loadChartData();
    }

    public function loadKPIs()
    {
        $today = Carbon::today()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        // 1. Total Produksi Hari Ini (Qty Berhasil)
        $this->totalProduksiHariIni = (float) Production::where('status', 'Selesai')
            ->whereDate('tanggal_produksi', $today)
            ->sum('qty_berhasil');

        // 2. Total Penjualan Hari Ini
        $this->totalPenjualanHariIni = (float) Sales::whereDate('tanggal', $today)
            ->sum('total');

        // 3. Total Produk Reject Hari Ini
        $this->totalRejectHariIni = (float) Production::where('status', 'Selesai')
            ->whereDate('tanggal_produksi', $today)
            ->sum('qty_reject');

        // 4. Nilai Persediaan (Bahan Baku + Produk Jadi)
        $nilaiBahan = (float) RawMaterial::sum(DB::raw('stok_sekarang * harga_per_satuan'));
        
        $nilaiProduk = (float) ProductInventory::join('productions', 'product_inventories.production_id', '=', 'productions.id')
            ->sum(DB::raw('product_inventories.stok * productions.hpp_per_pcs'));

        $this->nilaiPersediaan = $nilaiBahan + $nilaiProduk;

        // 5. Total Pembelian Bulan Ini
        $this->totalPembelianBulanIni = (float) Purchase::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('total');
    }

    public function loadChartData()
    {
        // 1. Produksi Harian (7 hari terakhir)
        $produksiHarian = Production::select(
                DB::raw('DATE(tanggal_produksi) as tanggal'),
                DB::raw('SUM(qty_berhasil) as sukses'),
                DB::raw('SUM(qty_reject) as reject')
            )
            ->where('status', 'Selesai')
            ->where('tanggal_produksi', '>=', Carbon::now()->subDays(6)->toDateString())
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        $this->chartProduksiHarian = [
            'labels' => $produksiHarian->pluck('tanggal')->map(fn($t) => Carbon::parse($t)->format('d M'))->toArray(),
            'sukses' => $produksiHarian->pluck('sukses')->map(fn($v) => (float)$v)->toArray(),
            'reject' => $produksiHarian->pluck('reject')->map(fn($v) => (float)$v)->toArray(),
        ];

        // 2. Penjualan Bulanan (6 bulan terakhir)
        $penjualanBulanan = Sales::select(
                DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as bulan"),
                DB::raw('SUM(total) as omset')
            )
            ->where('tanggal', '>=', Carbon::now()->subMonths(5)->startOfMonth()->toDateString())
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        $this->chartPenjualanBulanan = [
            'labels' => $penjualanBulanan->pluck('bulan')->map(fn($b) => Carbon::parse($b . '-01')->format('M Y'))->toArray(),
            'omset' => $penjualanBulanan->pluck('omset')->map(fn($v) => (float)$v)->toArray(),
        ];

        // 3. Produk Terlaris (Top 5)
        $produkTerlaris = SalesItem::join('product_inventories', 'sales_items.product_inventory_id', '=', 'product_inventories.id')
            ->join('products', 'product_inventories.product_id', '=', 'products.id')
            ->select('products.nama_produk', DB::raw('SUM(sales_items.qty) as total_qty'))
            ->groupBy('products.nama_produk')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        $this->chartProdukTerlaris = [
            'labels' => $produkTerlaris->pluck('nama_produk')->toArray(),
            'qty' => $produkTerlaris->pluck('total_qty')->map(fn($v) => (float)$v)->toArray(),
        ];

        // 4. Trend Reject (Per kategori produk)
        $trendReject = Production::join('products', 'productions.product_id', '=', 'products.id')
            ->select('products.nama_produk', DB::raw('SUM(qty_reject) as total_reject'))
            ->where('productions.status', 'Selesai')
            ->groupBy('products.nama_produk')
            ->orderBy('total_reject', 'desc')
            ->limit(5)
            ->get();

        $this->chartTrendReject = [
            'labels' => $trendReject->pluck('nama_produk')->toArray(),
            'reject' => $trendReject->pluck('total_reject')->map(fn($v) => (float)$v)->toArray(),
        ];
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
