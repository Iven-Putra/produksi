<div>
    <!-- ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard Bisnis</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Ringkasan KPI dan analisis data produksi bakery.</p>
        </div>
        <div class="text-xs text-slate-400 flex items-center gap-1.5 bg-slate-100 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 rounded-xl px-3 py-2">
            <i data-lucide="clock" class="w-3.5 h-3.5"></i>
            Data diperbarui secara real-time
        </div>
    </div>

    <!-- KPI SUMMARY CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
        <!-- 1. Total Produksi Hari Ini -->
        <div class="glass-panel p-5 rounded-2xl relative overflow-hidden flex flex-col justify-between h-32 group hover:shadow-lg hover:shadow-indigo-600/5 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Produksi Hari Ini</span>
                <span class="p-2 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                    <i data-lucide="cookie" class="w-5 h-5"></i>
                </span>
            </div>
            <div>
                <h3 class="text-2xl font-bold tracking-tight">{{ number_format($totalProduksiHariIni, 0, ',', '.') }}</h3>
                <p class="text-[10px] text-slate-400 mt-1">Pcs roti berhasil dibuat</p>
            </div>
        </div>

        <!-- 2. Total Penjualan Hari Ini -->
        <div class="glass-panel p-5 rounded-2xl relative overflow-hidden flex flex-col justify-between h-32 group hover:shadow-lg hover:shadow-emerald-600/5 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Penjualan Hari Ini</span>
                <span class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </span>
            </div>
            <div>
                <h3 class="text-2xl font-bold tracking-tight">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</h3>
                <p class="text-[10px] text-slate-400 mt-1">Omset penjualan internal</p>
            </div>
        </div>

        <!-- 3. Total Produk Reject -->
        <div class="glass-panel p-5 rounded-2xl relative overflow-hidden flex flex-col justify-between h-32 group hover:shadow-lg hover:shadow-rose-600/5 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Produk Reject (Hari Ini)</span>
                <span class="p-2 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform">
                    <i data-lucide="frown" class="w-5 h-5"></i>
                </span>
            </div>
            <div>
                <h3 class="text-2xl font-bold tracking-tight text-rose-500">{{ number_format($totalRejectHariIni, 0, ',', '.') }}</h3>
                <p class="text-[10px] text-slate-400 mt-1">Gagal produksi/rusak</p>
            </div>
        </div>

        <!-- 4. Nilai Persediaan -->
        <div class="glass-panel p-5 rounded-2xl relative overflow-hidden flex flex-col justify-between h-32 group hover:shadow-lg hover:shadow-amber-600/5 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nilai Persediaan</span>
                <span class="p-2 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </span>
            </div>
            <div>
                <h3 class="text-2xl font-bold tracking-tight">Rp {{ number_format($nilaiPersediaan, 0, ',', '.') }}</h3>
                <p class="text-[10px] text-slate-400 mt-1">Stok Bahan + Roti Jadi</p>
            </div>
        </div>

        <!-- 5. Total Pembelian -->
        <div class="glass-panel p-5 rounded-2xl relative overflow-hidden flex flex-col justify-between h-32 group hover:shadow-lg hover:shadow-indigo-600/5 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pembelian (Bulan Ini)</span>
                <span class="p-2 rounded-xl bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </span>
            </div>
            <div>
                <h3 class="text-2xl font-bold tracking-tight">Rp {{ number_format($totalPembelianBulanIni, 0, ',', '.') }}</h3>
                <p class="text-[10px] text-slate-400 mt-1">Pengeluaran untuk bahan baku</p>
            </div>
        </div>
    </div>

    <!-- CHARTS GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 1. Grafik Produksi Harian (7 Hari Terakhir) -->
        <div class="glass-panel p-5 rounded-2xl lg:col-span-2 flex flex-col justify-between">
            <div class="mb-4">
                <h4 class="font-bold text-base">Produksi Harian (7 Hari Terakhir)</h4>
                <p class="text-xs text-slate-400">Perbandingan produk sukses vs reject.</p>
            </div>
            <div id="chart-produksi"></div>
        </div>

        <!-- 2. Produk Terlaris (Kuantitas) -->
        <div class="glass-panel p-5 rounded-2xl flex flex-col justify-between">
            <div class="mb-4">
                <h4 class="font-bold text-base">Kategori Terlaris</h4>
                <p class="text-xs text-slate-400">Roti paling diminati pelanggan.</p>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <div id="chart-terlaris" class="w-full"></div>
            </div>
        </div>

        <!-- 3. Grafik Penjualan Bulanan (6 Bulan Terakhir) -->
        <div class="glass-panel p-5 rounded-2xl lg:col-span-2 flex flex-col justify-between">
            <div class="mb-4">
                <h4 class="font-bold text-base">Omset Penjualan Bulanan</h4>
                <p class="text-xs text-slate-400">Trend grafik penjualan internal.</p>
            </div>
            <div id="chart-penjualan"></div>
        </div>

        <!-- 4. Trend Reject (Top 5) -->
        <div class="glass-panel p-5 rounded-2xl flex flex-col justify-between">
            <div class="mb-4">
                <h4 class="font-bold text-base">Trend Reject Terbesar</h4>
                <p class="text-xs text-slate-400">Identifikasi kegagalan per produk.</p>
            </div>
            <div class="flex-1 flex items-center justify-center">
                <div id="chart-reject" class="w-full"></div>
            </div>
        </div>
    </div>

    <!-- Chart Initializer scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            initCharts();
        });

        document.addEventListener('livewire:navigated', () => {
            initCharts();
        });

        function initCharts() {
            const isDark = document.documentElement.classList.contains('dark');
            const fontColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? '#334155' : '#e2e8f0';

            // Chart Produksi Harian (Bar)
            const optionsProduksi = {
                series: [{
                    name: 'Sukses (Pcs)',
                    data: @json($chartProduksiHarian['sukses'] ?? [])
                }, {
                    name: 'Reject (Pcs)',
                    data: @json($chartProduksiHarian['reject'] ?? [])
                }],
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: { show: false },
                    background: 'transparent'
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        borderRadius: 6
                    },
                },
                dataLabels: { enabled: false },
                stroke: { show: true, width: 2, colors: ['transparent'] },
                xaxis: {
                    categories: @json($chartProduksiHarian['labels'] ?? []),
                    labels: { style: { colors: fontColor } }
                },
                yaxis: {
                    labels: { style: { colors: fontColor } }
                },
                fill: { opacity: 1 },
                colors: ['#4f46e5', '#f43f5e'],
                grid: { borderColor: gridColor },
                legend: { labels: { colors: fontColor } },
                theme: { mode: isDark ? 'dark' : 'light' }
            };

            const chartProduksiEl = document.querySelector("#chart-produksi");
            if (chartProduksiEl) {
                chartProduksiEl.innerHTML = '';
                new ApexCharts(chartProduksiEl, optionsProduksi).render();
            }

            // Chart Kategori Terlaris (Donut)
            const optionsTerlaris = {
                series: @json($chartProdukTerlaris['qty'] ?? []),
                chart: {
                    type: 'donut',
                    height: 300,
                    background: 'transparent'
                },
                labels: @json($chartProdukTerlaris['labels'] ?? []),
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: { width: 200 },
                        legend: { position: 'bottom' }
                    }
                }],
                colors: ['#4f46e5', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6'],
                legend: { position: 'bottom', labels: { colors: fontColor } },
                theme: { mode: isDark ? 'dark' : 'light' }
            };

            const chartTerlarisEl = document.querySelector("#chart-terlaris");
            if (chartTerlarisEl) {
                chartTerlarisEl.innerHTML = '';
                new ApexCharts(chartTerlarisEl, optionsTerlaris).render();
            }

            // Chart Penjualan Bulanan (Area/Line)
            const optionsPenjualan = {
                series: [{
                    name: 'Omset Penjualan (Rupiah)',
                    data: @json($chartPenjualanBulanan['omset'] ?? [])
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: { show: false },
                    background: 'transparent'
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                xaxis: {
                    categories: @json($chartPenjualanBulanan['labels'] ?? []),
                    labels: { style: { colors: fontColor } }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) { return "Rp " + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."); },
                        style: { colors: fontColor }
                    }
                },
                colors: ['#10b981'],
                grid: { borderColor: gridColor },
                theme: { mode: isDark ? 'dark' : 'light' }
            };

            const chartPenjualanEl = document.querySelector("#chart-penjualan");
            if (chartPenjualanEl) {
                chartPenjualanEl.innerHTML = '';
                new ApexCharts(chartPenjualanEl, optionsPenjualan).render();
            }

            // Chart Trend Reject (Pie/Donut)
            const optionsReject = {
                series: @json($chartTrendReject['reject'] ?? []),
                chart: {
                    type: 'pie',
                    height: 300,
                    background: 'transparent'
                },
                labels: @json($chartTrendReject['labels'] ?? []),
                colors: ['#f43f5e', '#f59e0b', '#64748b', '#0f172a', '#4f46e5'],
                legend: { position: 'bottom', labels: { colors: fontColor } },
                theme: { mode: isDark ? 'dark' : 'light' }
            };

            const chartRejectEl = document.querySelector("#chart-reject");
            if (chartRejectEl) {
                chartRejectEl.innerHTML = '';
                new ApexCharts(chartRejectEl, optionsReject).render();
            }
        }
    </script>
</div>
