<?php

namespace App\Livewire\Laporan;

use Livewire\Component;
use App\Models\Production;
use App\Models\ProductionMaterial;
use App\Models\QualityControl;
use App\Models\Sales;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Customer;
use App\Exports\BakeryReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Reports extends Component
{
    public string $activeReport = 'hpp'; // 'hpp', 'produksi', 'bahan', 'qc', 'penjualan', 'stok'

    // Filters
    public string $startDate = '';
    public string $endDate = '';
    public ?int $filterProduct = null;
    public string $filterShift = '';
    public ?int $filterMaterial = null;
    public string $filterQcStatus = '';
    public ?int $filterCustomer = null;

    public function mount()
    {
        $this->authorizeAccess();
        $this->startDate = Carbon::now()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->toDateString();
    }

    protected function authorizeAccess()
    {
        $role = auth()->user()->role;
        if (!in_array($role, ['super_admin', 'owner', 'manager_produksi'])) {
            abort(403, 'Aksi ini tidak diizinkan untuk peran Anda.');
        }
    }

    // --- Export Excel Action ---
    public function exportExcel()
    {
        $this->authorizeAccess();
        $filename = 'Laporan_' . ucfirst($this->activeReport) . '_' . now()->format('YmdHis') . '.xlsx';
        
        return Excel::download(
            new BakeryReportExport(
                reportType: $this->activeReport,
                startDate: $this->startDate,
                endDate: $this->endDate,
                filters: [
                    'product_id' => $this->filterProduct,
                    'shift' => $this->filterShift,
                    'raw_material_id' => $this->filterMaterial,
                    'qc_status' => $this->filterQcStatus,
                    'customer_id' => $this->filterCustomer,
                ]
            ), 
            $filename
        );
    }

    // --- Export PDF Action ---
    public function exportPdf()
    {
        $this->authorizeAccess();
        
        $data = match ($this->activeReport) {
            'hpp' => $this->getHppReportData(),
            'produksi' => $this->getProductionReportData(),
            'bahan' => $this->getMaterialReportData(),
            'qc' => $this->getQcReportData(),
            'penjualan' => $this->getSalesReportData(),
            'stok' => [
                'bahan' => $this->getStockBahanData(),
                'produk' => $this->getStockProdukData(),
            ],
            default => abort(400, 'Tipe laporan tidak valid.'),
        };

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.report', [
            'reportType' => $this->activeReport,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'data' => $data,
        ]);

        $filename = 'Laporan_' . ucfirst($this->activeReport) . '_' . now()->format('YmdHis') . '.pdf';

        return response()->streamDownload(
            fn () => print($pdf->output()),
            $filename
        );
    }

    // --- Data Query Helpers for Blade ---

    public function getHppReportData()
    {
        // Calculate HPP and profit margins per product
        return Product::with('category')
            ->select('products.*')
            ->selectRaw('(SELECT AVG(hpp_per_pcs) FROM productions WHERE productions.product_id = products.id AND productions.status = "Selesai" AND productions.qty_berhasil > 0) as avg_hpp')
            ->selectRaw('(SELECT MAX(tanggal_produksi) FROM productions WHERE productions.product_id = products.id AND productions.status = "Selesai") as last_production_date')
            ->orderBy('nama_produk', 'asc')
            ->get();
    }

    public function getHppBatchData()
    {
        // Calculate HPP details per batch
        return Production::with('product')
            ->where('status', 'Selesai')
            ->whereBetween('tanggal_produksi', [$this->startDate, $this->endDate])
            ->when($this->filterProduct, fn($q) => $q->where('product_id', $this->filterProduct))
            ->orderBy('tanggal_produksi', 'desc')
            ->get();
    }

    public function getProductionReportData()
    {
        return Production::with(['product', 'creator'])
            ->whereBetween('tanggal_produksi', [$this->startDate, $this->endDate])
            ->when($this->filterProduct, fn($q) => $q->where('product_id', $this->filterProduct))
            ->when($this->filterShift, fn($q) => $q->where('shift', $this->filterShift))
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getMaterialReportData()
    {
        return ProductionMaterial::join('productions', 'production_materials.production_id', '=', 'productions.id')
            ->join('raw_materials', 'production_materials.raw_material_id', '=', 'raw_materials.id')
            ->select(
                'raw_materials.nama_bahan',
                'raw_materials.satuan',
                DB::raw('SUM(production_materials.qty_resep) as total_resep'),
                DB::raw('SUM(production_materials.qty_aktual) as total_aktual'),
                DB::raw('AVG(production_materials.harga_satuan) as avg_harga'),
                DB::raw('SUM(production_materials.qty_aktual * production_materials.harga_satuan) as total_biaya')
            )
            ->where('productions.status', 'Selesai')
            ->whereBetween('productions.tanggal_produksi', [$this->startDate, $this->endDate])
            ->when($this->filterMaterial, fn($q) => $q->where('production_materials.raw_material_id', $this->filterMaterial))
            ->groupBy('raw_materials.nama_bahan', 'raw_materials.satuan')
            ->orderBy('total_biaya', 'desc')
            ->get();
    }

    public function getQcReportData()
    {
        return QualityControl::with(['production.product', 'inspector'])
            ->whereBetween('tanggal', [$this->startDate, $this->endDate])
            ->when($this->filterQcStatus, fn($q) => $q->where('status', $this->filterQcStatus))
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getSalesReportData()
    {
        return Sales::with(['customer', 'creator', 'items.productInventory.product'])
            ->whereBetween('tanggal', [$this->startDate, $this->endDate])
            ->when($this->filterCustomer, fn($q) => $q->where('customer_id', $this->filterCustomer))
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getStockBahanData()
    {
        return RawMaterial::with('supplier')->orderBy('nama_bahan', 'asc')->get();
    }

    public function getStockProdukData()
    {
        return ProductInventory::with('product')
            ->where('stok', '>', 0)
            ->orderBy('expired_date', 'asc')
            ->get();
    }

    public function render()
    {
        $products = Product::where('status', 'aktif')->orderBy('nama_produk', 'asc')->get();
        $rawMaterials = RawMaterial::orderBy('nama_bahan', 'asc')->get();
        $customers = Customer::orderBy('nama', 'asc')->get();

        return view('livewire.laporan.reports', [
            'products' => $products,
            'rawMaterials' => $rawMaterials,
            'customers' => $customers,
        ]);
    }
}
