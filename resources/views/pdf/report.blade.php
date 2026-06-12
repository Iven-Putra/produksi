<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Bakery ERP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 3px 0 0 0;
            font-size: 10px;
            color: #666;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .meta-table td {
            padding: 3px 0;
        }
        .report-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
            color: #4f46e5;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #f8fafc;
            border-bottom: 2px solid #cbd5e1;
            padding: 8px 6px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            font-size: 9px;
            color: #475569;
        }
        .data-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 6px;
            vertical-align: top;
        }
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .font-bold {
            font-weight: bold;
        }
        .font-mono {
            font-family: monospace;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 9px;
            color: #888;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h2>BAKERY DELIGHT</h2>
        <p>Jl. Bakery Industri Raya No. 123, Telp: (031) 555-8888</p>
        <p>Email: info@bakerydelight.com | Web: www.bakerydelight.com</p>
    </div>

    <!-- Metadata -->
    <table class="meta-table">
        <tr>
            <td width="15%"><strong>Jenis Laporan:</strong></td>
            <td width="35%" style="text-transform: uppercase;">Laporan {{ $reportType }}</td>
            <td width="15%"><strong>Tanggal Cetak:</strong></td>
            <td width="35%">{{ now()->format('d-m-Y H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Periode:</strong></td>
            <td>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s.d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</td>
            <td><strong>User:</strong></td>
            <td>{{ auth()->user()->name }}</td>
        </tr>
    </table>

    <div class="report-title">Data Rincian {{ $reportType }}</div>

    <!-- Tables based on report type -->
    @if($reportType === 'hpp')
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Roti</th>
                    <th>Kategori</th>
                    <th class="text-right">Berat (gr)</th>
                    <th class="text-right">Rata-Rata HPP</th>
                    <th class="text-right">Harga Jual</th>
                    <th class="text-right">Margin Keuntungan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    @php
                        $avgHpp = (float) $item->avg_hpp;
                        $margin = $item->harga_jual > 0 ? (($item->harga_jual - $avgHpp) / $item->harga_jual) * 100 : 0;
                    @endphp
                    <tr>
                        <td class="font-mono">{{ $item->kode_produk }}</td>
                        <td class="font-bold">{{ $item->nama_produk }}</td>
                        <td>{{ $item->category->nama_kategori }}</td>
                        <td class="text-right">{{ number_format($item->berat, 0) }} gr</td>
                        <td class="text-right font-bold">
                            {{ $avgHpp > 0 ? 'Rp ' . number_format($avgHpp, 2, ',', '.') : 'Belum Berjalan' }}
                        </td>
                        <td class="text-right">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-right font-bold">
                            {{ $avgHpp > 0 ? number_format($margin, 1, ',', '.') . '%' : '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($reportType === 'produksi')
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Produksi</th>
                    <th>Produk</th>
                    <th>Tanggal</th>
                    <th class="text-center">Shift</th>
                    <th class="text-right">Target</th>
                    <th class="text-right">Sukses</th>
                    <th class="text-right">Reject</th>
                    <th class="text-right">HPP / Unit</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $p)
                    <tr>
                        <td class="font-mono">{{ $p->nomor_produksi }}</td>
                        <td class="font-bold">{{ $p->product->nama_produk }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_produksi)->format('d/m/Y') }}</td>
                        <td class="text-center" style="text-transform: capitalize;">{{ $p->shift }}</td>
                        <td class="text-right">{{ number_format($p->target_produksi, 0) }}</td>
                        <td class="text-right">{{ number_format($p->qty_berhasil, 0) }}</td>
                        <td class="text-right text-danger">{{ number_format($p->qty_reject, 0) }}</td>
                        <td class="text-right">
                            {{ $p->hpp_per_pcs > 0 ? 'Rp ' . number_format($p->hpp_per_pcs, 2, ',', '.') : '-' }}
                        </td>
                        <td class="text-center">{{ $p->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($reportType === 'bahan')
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Bahan Baku</th>
                    <th class="text-right">Target Resep</th>
                    <th class="text-right">Realisasi Pengeluaran</th>
                    <th class="text-center">Satuan</th>
                    <th class="text-right">Rata-Rata Harga</th>
                    <th class="text-right">Total Biaya</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                    <tr>
                        <td class="font-bold">{{ $item->nama_bahan }}</td>
                        <td class="text-right">{{ number_format($item->total_resep, 2, ',', '.') }}</td>
                        <td class="text-right font-bold">{{ number_format($item->total_aktual, 2, ',', '.') }}</td>
                        <td class="text-center">{{ $item->satuan }}</td>
                        <td class="text-right">Rp {{ number_format($item->avg_harga, 2, ',', '.') }}</td>
                        <td class="text-right font-bold">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($reportType === 'qc')
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. QC</th>
                    <th>Jadwal Produksi</th>
                    <th>Produk Roti</th>
                    <th class="text-center">Tanggal</th>
                    <th class="text-center">Sensorik (W/T/A/U/K)</th>
                    <th class="text-center">Hasil QC</th>
                    <th>Catatan Inspeksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $qc)
                    <tr>
                        <td class="font-mono">{{ $qc->nomor_qc }}</td>
                        <td class="font-mono">{{ $qc->production->nomor_produksi }}</td>
                        <td class="font-bold">{{ $qc->production->product->nama_produk }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($qc->tanggal)->format('d/m/Y') }}</td>
                        <td class="text-center">
                            {{ $qc->warna ? 'Y' : 'T' }}/{{ $qc->tekstur ? 'Y' : 'T' }}/{{ $qc->aroma ? 'Y' : 'T' }}/{{ $qc->ukuran ? 'Y' : 'T' }}/{{ $qc->kemasan ? 'Y' : 'T' }}
                        </td>
                        <td class="text-center font-bold">{{ $qc->status }}</td>
                        <td>{{ $qc->catatan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($reportType === 'penjualan')
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Penjualan</th>
                    <th>Pelanggan</th>
                    <th class="text-center">Tanggal</th>
                    <th>Rincian Roti & Qty</th>
                    <th class="text-right">Total Pembayaran</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $sale)
                    <tr>
                        <td class="font-mono">{{ $sale->nomor_penjualan }}</td>
                        <td class="font-bold">{{ $sale->customer->nama }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($sale->tanggal)->format('d/m/Y') }}</td>
                        <td>
                            @foreach($sale->items as $item)
                                <div>- {{ $item->productInventory->product->nama_produk }} (x{{ number_format($item->qty, 0) }})</div>
                            @endforeach
                        </td>
                        <td class="text-right font-bold">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                        <td>{{ $sale->creator->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($reportType === 'stok')
        <h3>Stok Gudang Bahan Baku</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Bahan Baku</th>
                    <th>Supplier</th>
                    <th class="text-right">Min Stok</th>
                    <th class="text-right">Sisa Stok</th>
                    <th>Satuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['bahan'] as $mat)
                    @php $isLow = $mat->stok_sekarang <= $mat->stok_minimum; @endphp
                    <tr>
                        <td class="font-mono">{{ $mat->kode_bahan }}</td>
                        <td class="font-bold">{{ $mat->nama_bahan }}</td>
                        <td>{{ $mat->supplier->nama_supplier }}</td>
                        <td class="text-right">{{ number_format($mat->stok_minimum, 0) }}</td>
                        <td class="text-right font-bold" style="color: {{ $isLow ? 'red' : 'black' }}">{{ number_format($mat->stok_sekarang, 2) }}</td>
                        <td>{{ $mat->satuan }}</td>
                        <td class="font-bold" style="color: {{ $isLow ? 'red' : 'green' }}">{{ $isLow ? 'Kritis' : 'Aman' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="page-break-before: always;"></div>
        
        <h3>Stok Etalase Roti Jadi</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Batch Number</th>
                    <th>Nama Roti</th>
                    <th class="text-center">Tanggal Produksi</th>
                    <th class="text-center">Expired Date</th>
                    <th class="text-right">Stok Ready</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['produk'] as $inv)
                    @php $isExpired = \Carbon\Carbon::parse($inv->expired_date)->isPast(); @endphp
                    <tr>
                        <td class="font-mono">{{ $inv->batch_number }}</td>
                        <td class="font-bold">{{ $inv->product->nama_produk }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($inv->tanggal_produksi)->format('d/m/Y') }}</td>
                        <td class="text-center" style="color: {{ $isExpired ? 'red' : 'black' }}">{{ \Carbon\Carbon::parse($inv->expired_date)->format('d/m/Y') }}</td>
                        <td class="text-right font-bold">{{ number_format($inv->stok, 0) }} Pcs</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>Laporan dihasilkan secara otomatis oleh Bakery ERP System.</p>
        <p>&copy; {{ date('Y') }} Bakery Delight. All Rights Reserved.</p>
    </div>

</body>
</html>
