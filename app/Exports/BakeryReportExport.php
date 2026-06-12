<?php

namespace App\Exports;

use App\Models\Production;
use App\Models\ProductionMaterial;
use App\Models\QualityControl;
use App\Models\Sales;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\ProductInventory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Illuminate\Support\Facades\DB;

class BakeryReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(
        protected string $reportType,
        protected string $startDate,
        protected string $endDate,
        protected array $filters = []
    ) {}

    /**
     * Fetch the report dataset based on type and filter variables.
     */
    public function collection(): Collection
    {
        switch ($this->reportType) {
            case 'hpp':
                return Product::with('category')
                    ->select('products.*')
                    ->selectRaw('(SELECT AVG(hpp_per_pcs) FROM productions WHERE productions.product_id = products.id AND productions.status = "Selesai" AND productions.qty_berhasil > 0) as avg_hpp')
                    ->orderBy('nama_produk', 'asc')
                    ->get();

            case 'produksi':
                return Production::with(['product'])
                    ->whereBetween('tanggal_produksi', [$this->startDate, $this->endDate])
                    ->when($this->filters['product_id'], fn($q) => $q->where('product_id', $this->filters['product_id']))
                    ->when($this->filters['shift'], fn($q) => $q->where('shift', $this->filters['shift']))
                    ->orderBy('id', 'desc')
                    ->get();

            case 'bahan':
                return ProductionMaterial::join('productions', 'production_materials.production_id', '=', 'productions.id')
                    ->join('raw_materials', 'production_materials.raw_material_id', '=', 'raw_materials.id')
                    ->select(
                        'raw_materials.kode_bahan',
                        'raw_materials.nama_bahan',
                        'raw_materials.satuan',
                        DB::raw('SUM(production_materials.qty_resep) as total_resep'),
                        DB::raw('SUM(production_materials.qty_aktual) as total_aktual'),
                        DB::raw('AVG(production_materials.harga_satuan) as avg_harga'),
                        DB::raw('SUM(production_materials.qty_aktual * production_materials.harga_satuan) as total_biaya')
                    )
                    ->where('productions.status', 'Selesai')
                    ->whereBetween('productions.tanggal_produksi', [$this->startDate, $this->endDate])
                    ->when($this->filters['raw_material_id'], fn($q) => $q->where('production_materials.raw_material_id', $this->filters['raw_material_id']))
                    ->groupBy('raw_materials.kode_bahan', 'raw_materials.nama_bahan', 'raw_materials.satuan')
                    ->orderBy('total_biaya', 'desc')
                    ->get();

            case 'qc':
                return QualityControl::with(['production.product', 'inspector'])
                    ->whereBetween('tanggal', [$this->startDate, $this->endDate])
                    ->when($this->filters['qc_status'], fn($q) => $q->where('status', $this->filters['qc_status']))
                    ->orderBy('id', 'desc')
                    ->get();

            case 'penjualan':
                return Sales::with(['customer', 'creator', 'items.productInventory.product'])
                    ->whereBetween('tanggal', [$this->startDate, $this->endDate])
                    ->when($this->filters['customer_id'], fn($q) => $q->where('customer_id', $this->filters['customer_id']))
                    ->orderBy('id', 'desc')
                    ->get();

            case 'stok':
                return RawMaterial::with('supplier')->orderBy('nama_bahan', 'asc')->get();

            default:
                return collect();
        }
    }

    /**
     * Define the excel sheet headers.
     */
    public function headings(): array
    {
        switch ($this->reportType) {
            case 'hpp':
                return ['Kode Produk', 'Nama Roti', 'Kategori', 'Berat (gr)', 'Rata-rata HPP per Pcs', 'Harga Jual', 'Margin (%)'];
            case 'produksi':
                return ['No. Produksi', 'Nama Produk', 'Tanggal', 'Shift', 'Target (Pcs)', 'Berhasil (Pcs)', 'Reject (Pcs)', 'Status'];
            case 'bahan':
                return ['Kode Bahan', 'Nama Bahan Baku', 'Kebutuhan Resep', 'Pengeluaran Aktual', 'Satuan', 'Rata-rata Harga', 'Total Biaya'];
            case 'qc':
                return ['No. QC', 'No. Produksi', 'Nama Roti', 'Tanggal Audit', 'Warna', 'Tekstur', 'Aroma', 'Ukuran', 'Kemasan', 'Hasil QC', 'Catatan'];
            case 'penjualan':
                return ['No. Penjualan', 'Pelanggan', 'Tanggal', 'Items Produk terjual', 'Total Pembayaran', 'Kasir'];
            case 'stok':
                return ['Kode Bahan', 'Nama Bahan', 'Supplier', 'Stok Minimum', 'Stok Sekarang', 'Satuan', 'Status'];
            default:
                return [];
        }
    }

    /**
     * Map dataset rows into columns.
     */
    public function map($row): array
    {
        switch ($this->reportType) {
            case 'hpp':
                $avgHpp = (float) $row->avg_hpp;
                $margin = $row->harga_jual > 0 ? (($row->harga_jual - $avgHpp) / $row->harga_jual) * 100 : 0;
                return [
                    $row->kode_produk,
                    $row->nama_produk,
                    $row->category->nama_kategori,
                    $row->berat,
                    $avgHpp,
                    $row->harga_jual,
                    round($margin, 2)
                ];

            case 'produksi':
                return [
                    $row->nomor_produksi,
                    $row->product->nama_produk,
                    $row->tanggal_produksi,
                    ucfirst($row->shift),
                    $row->target_produksi,
                    $row->qty_berhasil,
                    $row->qty_reject,
                    $row->status
                ];

            case 'bahan':
                return [
                    $row->kode_bahan,
                    $row->nama_bahan,
                    $row->total_resep,
                    $row->total_aktual,
                    $row->satuan,
                    $row->avg_harga,
                    $row->total_biaya
                ];

            case 'qc':
                return [
                    $row->nomor_qc,
                    $row->production->nomor_produksi,
                    $row->production->product->nama_produk,
                    $row->tanggal,
                    $row->warna ? 'Lolos' : 'Gagal',
                    $row->tekstur ? 'Lolos' : 'Gagal',
                    $row->aroma ? 'Lolos' : 'Gagal',
                    $row->ukuran ? 'Lolos' : 'Gagal',
                    $row->kemasan ? 'Lolos' : 'Gagal',
                    $row->status,
                    $row->catatan
                ];

            case 'penjualan':
                $itemsText = $row->items->map(function($item) {
                    return $item->productInventory->product->nama_produk . ' (x' . number_format($item->qty, 0) . ')';
                })->implode(', ');
                return [
                    $row->nomor_penjualan,
                    $row->customer->nama,
                    $row->tanggal,
                    $itemsText,
                    $row->total,
                    $row->creator->name
                ];

            case 'stok':
                $isLow = $row->stok_sekarang <= $row->stok_minimum;
                return [
                    $row->kode_bahan,
                    $row->nama_bahan,
                    $row->supplier->nama_supplier,
                    $row->stok_minimum,
                    $row->stok_sekarang,
                    $row->satuan,
                    $isLow ? 'Kritis' : 'Aman'
                ];

            default:
                return [];
        }
    }
}
