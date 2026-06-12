<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\RawMaterial;
use App\Models\Recipe;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\MaterialStock;
use App\Models\StockOpname;
use App\Models\Production;
use App\Models\ProductionMaterial;
use App\Models\WorkOrder;
use App\Models\QualityControl;
use App\Models\ProductInventory;
use App\Models\Customer;
use App\Models\Sales;
use App\Models\SalesItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users for each role
        $usersInfo = [
            [
                'name' => 'Super Admin Bakery',
                'email' => 'admin@bakery.com',
                'role' => 'super_admin',
            ],
            [
                'name' => 'Owner Bakery',
                'email' => 'owner@bakery.com',
                'role' => 'owner',
            ],
            [
                'name' => 'Production Manager',
                'email' => 'manager@bakery.com',
                'role' => 'manager_produksi',
            ],
            [
                'name' => 'Production Staff',
                'email' => 'staff@bakery.com',
                'role' => 'staff_produksi',
            ],
            [
                'name' => 'Warehouse Staff',
                'email' => 'gudang@bakery.com',
                'role' => 'gudang',
            ],
            [
                'name' => 'Quality Control Inspector',
                'email' => 'qc@bakery.com',
                'role' => 'quality_control',
            ],
            [
                'name' => 'Cashier Penjualan',
                'email' => 'kasir@bakery.com',
                'role' => 'kasir',
            ],
        ];

        $users = [];
        foreach ($usersInfo as $info) {
            $users[$info['role']] = User::create([
                'name' => $info['name'],
                'email' => $info['email'],
                'password' => Hash::make('password'),
                'role' => $info['role'],
            ]);
        }

        // 2. Seed Categories
        $catSweet = Category::create(['nama_kategori' => 'Roti Manis', 'deskripsi' => 'Roti bertekstur lembut dengan isian manis']);
        $catLoaf = Category::create(['nama_kategori' => 'Roti Tawar', 'deskripsi' => 'Roti tawar untuk sarapan']);
        $catPastry = Category::create(['nama_kategori' => 'Pastry & Croissant', 'deskripsi' => 'Roti renyah berlapis margarin/mentega']);

        // 3. Seed Products
        $prodCokelat = Product::create([
            'category_id' => $catSweet->id,
            'kode_produk' => 'PROD-ROTCOK',
            'nama_produk' => 'Roti Manis Isian Cokelat',
            'berat' => 80.00,
            'harga_jual' => 8000.00,
            'deskripsi' => 'Roti manis dengan pasta cokelat premium di dalamnya.',
            'status' => 'aktif'
        ]);

        $prodKeju = Product::create([
            'category_id' => $catSweet->id,
            'kode_produk' => 'PROD-ROTKEJ',
            'nama_produk' => 'Roti Manis Topping Keju',
            'berat' => 85.00,
            'harga_jual' => 9000.00,
            'deskripsi' => 'Roti manis bertabur keju cheddar parut melimpah.',
            'status' => 'aktif'
        ]);

        $prodTawar = Product::create([
            'category_id' => $catLoaf->id,
            'kode_produk' => 'PROD-ROTAW',
            'nama_produk' => 'Roti Tawar Spesial Kupas',
            'berat' => 400.00,
            'harga_jual' => 15000.00,
            'deskripsi' => 'Roti tawar lembut tanpa kulit pinggiran.',
            'status' => 'aktif'
        ]);

        $prodCroissant = Product::create([
            'category_id' => $catPastry->id,
            'kode_produk' => 'PROD-CROIS',
            'nama_produk' => 'Croissant Butter Perancis',
            'berat' => 70.00,
            'harga_jual' => 18000.00,
            'deskripsi' => 'Croissant renyah berlapis-lapis dengan aroma mentega Perancis.',
            'status' => 'aktif'
        ]);

        // 4. Seed Suppliers
        $supSembako = Supplier::create([
            'kode_supplier' => 'SUP-SEMBAKO',
            'nama_supplier' => 'CV Sembako Utama',
            'alamat' => 'Jl. Industri No. 45, Surabaya',
            'telepon' => '031-5551234',
            'email' => 'sales@sembakoutama.com'
        ]);

        $supTerigu = Supplier::create([
            'kode_supplier' => 'SUP-TERIGU',
            'nama_supplier' => 'PT Terigu Nusantara Jaya',
            'alamat' => 'Kawasan Industri Gresik Kav. 12',
            'telepon' => '031-3982233',
            'email' => 'info@terigunusantara.co.id'
        ]);

        // 5. Seed Raw Materials
        $rawTerigu = RawMaterial::create([
            'supplier_id' => $supTerigu->id,
            'kode_bahan' => 'MAT-TERIGU',
            'nama_bahan' => 'Tepung Terigu Protein Tinggi (Cakra)',
            'satuan' => 'gr',
            'stok_minimum' => 50000.00, // 50 kg
            'harga_per_satuan' => 12.00, // Rp 12.000 / kg = Rp 12 / gr
            'stok_sekarang' => 120000.00 // 120 kg
        ]);

        $rawGula = RawMaterial::create([
            'supplier_id' => $supSembako->id,
            'kode_bahan' => 'MAT-GULA',
            'nama_bahan' => 'Gula Pasir Kristal',
            'satuan' => 'gr',
            'stok_minimum' => 30000.00, // 30 kg
            'harga_per_satuan' => 15.00, // Rp 15.000 / kg = Rp 15 / gr
            'stok_sekarang' => 75000.00 // 75 kg
        ]);

        $rawButter = RawMaterial::create([
            'supplier_id' => $supSembako->id,
            'kode_bahan' => 'MAT-BUTTER',
            'nama_bahan' => 'Butter Corman / Mentega Premium',
            'satuan' => 'gr',
            'stok_minimum' => 10000.00, // 10 kg
            'harga_per_satuan' => 70.00, // Rp 70.000 / kg = Rp 70 / gr
            'stok_sekarang' => 25000.00 // 25 kg
        ]);

        $rawRagi = RawMaterial::create([
            'supplier_id' => $supSembako->id,
            'kode_bahan' => 'MAT-RAGI',
            'nama_bahan' => 'Ragi Instan (Fermipan)',
            'satuan' => 'gr',
            'stok_minimum' => 2000.00, // 2 kg
            'harga_per_satuan' => 120.00, // Rp 120.000 / kg = Rp 120 / gr
            'stok_sekarang' => 5000.00 // 5 kg
        ]);

        $rawCokelat = RawMaterial::create([
            'supplier_id' => $supSembako->id,
            'kode_bahan' => 'MAT-COKELAT',
            'nama_bahan' => 'Cokelat Batang Tulip (Pasta)',
            'satuan' => 'gr',
            'stok_minimum' => 15000.00, // 15 kg
            'harga_per_satuan' => 50.00, // Rp 50.000 / kg = Rp 50 / gr
            'stok_sekarang' => 40000.00 // 40 kg
        ]);

        $rawKeju = RawMaterial::create([
            'supplier_id' => $supSembako->id,
            'kode_bahan' => 'MAT-KEJU',
            'nama_bahan' => 'Keju Cheddar Kraft',
            'satuan' => 'gr',
            'stok_minimum' => 10000.00, // 10 kg
            'harga_per_satuan' => 60.00, // Rp 60.000 / kg = Rp 60 / gr
            'stok_sekarang' => 30000.00 // 30 kg
        ]);

        // 6. Seed Recipes
        // Roti Cokelat Recipe
        Recipe::create(['product_id' => $prodCokelat->id, 'raw_material_id' => $rawTerigu->id, 'jumlah' => 50.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodCokelat->id, 'raw_material_id' => $rawGula->id, 'jumlah' => 10.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodCokelat->id, 'raw_material_id' => $rawButter->id, 'jumlah' => 8.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodCokelat->id, 'raw_material_id' => $rawRagi->id, 'jumlah' => 1.50, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodCokelat->id, 'raw_material_id' => $rawCokelat->id, 'jumlah' => 20.00, 'satuan' => 'gr']);

        // Roti Keju Recipe
        Recipe::create(['product_id' => $prodKeju->id, 'raw_material_id' => $rawTerigu->id, 'jumlah' => 50.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodKeju->id, 'raw_material_id' => $rawGula->id, 'jumlah' => 10.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodKeju->id, 'raw_material_id' => $rawButter->id, 'jumlah' => 8.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodKeju->id, 'raw_material_id' => $rawRagi->id, 'jumlah' => 1.50, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodKeju->id, 'raw_material_id' => $rawKeju->id, 'jumlah' => 15.00, 'satuan' => 'gr']);

        // Roti Tawar Kupas Recipe
        Recipe::create(['product_id' => $prodTawar->id, 'raw_material_id' => $rawTerigu->id, 'jumlah' => 250.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodTawar->id, 'raw_material_id' => $rawGula->id, 'jumlah' => 25.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodTawar->id, 'raw_material_id' => $rawButter->id, 'jumlah' => 20.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodTawar->id, 'raw_material_id' => $rawRagi->id, 'jumlah' => 4.00, 'satuan' => 'gr']);

        // Croissant Recipe
        Recipe::create(['product_id' => $prodCroissant->id, 'raw_material_id' => $rawTerigu->id, 'jumlah' => 40.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodCroissant->id, 'raw_material_id' => $rawGula->id, 'jumlah' => 6.00, 'satuan' => 'gr']);
        Recipe::create(['product_id' => $prodCroissant->id, 'raw_material_id' => $rawButter->id, 'jumlah' => 25.00, 'satuan' => 'gr']); // Banyak butter untuk layering
        Recipe::create(['product_id' => $prodCroissant->id, 'raw_material_id' => $rawRagi->id, 'jumlah' => 1.20, 'satuan' => 'gr']);

        // 7. Seed Initial Purchases (Pembelian Bahan Baku)
        $purchase1 = Purchase::create([
            'nomor_pembelian' => 'PO-20260601-001',
            'supplier_id' => $supTerigu->id,
            'tanggal' => Carbon::now()->subDays(9)->toDateString(),
            'total' => 120000.00 * 12.00 // Total harga terigu
        ]);
        PurchaseItem::create([
            'purchase_id' => $purchase1->id,
            'raw_material_id' => $rawTerigu->id,
            'qty' => 120000.00,
            'harga' => 12.00,
            'subtotal' => 120000.00 * 12.00
        ]);
        MaterialStock::create([
            'raw_material_id' => $rawTerigu->id,
            'tipe' => 'masuk',
            'jumlah' => 120000.00,
            'reference_id' => $purchase1->id,
            'reference_type' => Purchase::class,
            'keterangan' => 'Pembelian bahan baku PO-20260601-001'
        ]);

        $purchase2 = Purchase::create([
            'nomor_pembelian' => 'PO-20260602-001',
            'supplier_id' => $supSembako->id,
            'tanggal' => Carbon::now()->subDays(8)->toDateString(),
            'total' => (75000.00 * 15.00) + (25000.00 * 70.00) + (5000.00 * 120.00) + (40000.00 * 50.00) + (30000.00 * 60.00)
        ]);

        $sembakoItems = [
            ['id' => $rawGula->id, 'qty' => 75000.00, 'price' => 15.00],
            ['id' => $rawButter->id, 'qty' => 25000.00, 'price' => 70.00],
            ['id' => $rawRagi->id, 'qty' => 5000.00, 'price' => 120.00],
            ['id' => $rawCokelat->id, 'qty' => 40000.00, 'price' => 50.00],
            ['id' => $rawKeju->id, 'qty' => 30000.00, 'price' => 60.00],
        ];

        foreach ($sembakoItems as $item) {
            PurchaseItem::create([
                'purchase_id' => $purchase2->id,
                'raw_material_id' => $item['id'],
                'qty' => $item['qty'],
                'harga' => $item['price'],
                'subtotal' => $item['qty'] * $item['price']
            ]);
            MaterialStock::create([
                'raw_material_id' => $item['id'],
                'tipe' => 'masuk',
                'jumlah' => $item['qty'],
                'reference_id' => $purchase2->id,
                'reference_type' => Purchase::class,
                'keterangan' => 'Pembelian bahan baku PO-20260602-001'
            ]);
        }

        // 8. Seed Stock Opname
        StockOpname::create([
            'tanggal' => Carbon::now()->subDays(7)->toDateString(),
            'raw_material_id' => $rawTerigu->id,
            'stok_sistem' => 120000.00,
            'stok_fisik' => 120000.00,
            'selisih' => 0.00,
            'note' => 'Stok opname rutin mingguan, COK.',
            'created_by' => $users['gudang']->id
        ]);

        // 9. Seed Productions & Quality Controls (Historical, to show in Dashboard)
        // Let's create production batch for Roti Cokelat
        $prodNum1 = 'PRD-20260605-001';
        $prod1 = Production::create([
            'nomor_produksi' => $prodNum1,
            'tanggal_produksi' => Carbon::now()->subDays(5)->toDateString(),
            'product_id' => $prodCokelat->id,
            'target_produksi' => 200,
            'shift' => 'pagi',
            'status' => 'Selesai',
            'qty_berhasil' => 195,
            'qty_reject' => 5,
            'biaya_tenaga_kerja' => 100000.00,
            'biaya_overhead' => 50000.00,
            'biaya_bahan_baku' => (200 * 50.00 * 12.00) + (200 * 10.00 * 15.00) + (200 * 8.00 * 70.00) + (200 * 1.50 * 120.00) + (200 * 20.00 * 50.00), // Dihitung dari resep * target * harga bahan
            'hpp_per_pcs' => 0, // Dicalculate below
            'catatan' => 'Selesai produksi dengan baik, 5 pcs gosong.',
            'created_by' => $users['manager_produksi']->id,
            'approved_by' => $users['super_admin']->id
        ]);
        // Update HPP per pcs
        $prod1->hpp_per_pcs = ($prod1->biaya_tenaga_kerja + $prod1->biaya_overhead + $prod1->biaya_bahan_baku) / $prod1->qty_berhasil;
        $prod1->save();

        // Materials used in production 1
        $prod1Materials = [
            ['id' => $rawTerigu->id, 'qty' => 10000.00], // 200 * 50
            ['id' => $rawGula->id, 'qty' => 2000.00], // 200 * 10
            ['id' => $rawButter->id, 'qty' => 1600.00], // 200 * 8
            ['id' => $rawRagi->id, 'qty' => 300.00], // 200 * 1.5
            ['id' => $rawCokelat->id, 'qty' => 4000.00], // 200 * 20
        ];
        foreach ($prod1Materials as $mat) {
            ProductionMaterial::create([
                'production_id' => $prod1->id,
                'raw_material_id' => $mat['id'],
                'qty_resep' => $mat['qty'],
                'qty_aktual' => $mat['qty'],
                'harga_satuan' => RawMaterial::find($mat['id'])->harga_per_satuan,
                'status' => 'released'
            ]);
            // Reduce stock
            $rawM = RawMaterial::find($mat['id']);
            $rawM->stok_sekarang -= $mat['qty'];
            $rawM->save();
            
            MaterialStock::create([
                'raw_material_id' => $mat['id'],
                'tipe' => 'keluar',
                'jumlah' => $mat['qty'],
                'reference_id' => $prod1->id,
                'reference_type' => Production::class,
                'keterangan' => 'Pengeluaran bahan untuk produksi ' . $prodNum1
            ]);
        }

        // Work Order for Production 1
        WorkOrder::create([
            'production_id' => $prod1->id,
            'nomor_work_order' => 'WO-20260605-001',
            'operator' => 'Joko & Slamet',
            'waktu_mulai' => Carbon::now()->subDays(5)->setTime(8, 0, 0),
            'waktu_selesai' => Carbon::now()->subDays(5)->setTime(12, 0, 0)
        ]);

        // Quality Control for Production 1
        $qc1 = QualityControl::create([
            'production_id' => $prod1->id,
            'nomor_qc' => 'QC-20260605-001',
            'tanggal' => Carbon::now()->subDays(5)->toDateString(),
            'warna' => true,
            'tekstur' => true,
            'aroma' => true,
            'ukuran' => true,
            'kemasan' => true,
            'status' => 'Lulus',
            'catatan' => 'Hasil QC memuaskan, siap jual.',
            'checked_by' => $users['quality_control']->id
        ]);

        // Product Inventory for Production 1 (Finished Goods)
        $inv1 = ProductInventory::create([
            'product_id' => $prodCokelat->id,
            'production_id' => $prod1->id,
            'batch_number' => 'BATCH-ROTCOK-001',
            'tanggal_produksi' => Carbon::now()->subDays(5)->toDateString(),
            'expired_date' => Carbon::now()->subDays(5)->addDays(4)->toDateString(), // 4 days shelf life
            'stok_awal' => 195,
            'stok' => 195
        ]);

        // Let's create another production batch for Roti Keju (Expired trend testing)
        $prodNum2 = 'PRD-20260606-001';
        $prod2 = Production::create([
            'nomor_produksi' => $prodNum2,
            'tanggal_produksi' => Carbon::now()->subDays(4)->toDateString(),
            'product_id' => $prodKeju->id,
            'target_produksi' => 150,
            'shift' => 'siang',
            'status' => 'Selesai',
            'qty_berhasil' => 140,
            'qty_reject' => 10,
            'biaya_tenaga_kerja' => 80000.00,
            'biaya_overhead' => 40000.00,
            'biaya_bahan_baku' => (150 * 50.00 * 12.00) + (150 * 10.00 * 15.00) + (150 * 8.00 * 70.00) + (150 * 1.50 * 120.00) + (150 * 15.00 * 60.00),
            'hpp_per_pcs' => 0,
            'catatan' => 'Sebagian gosong karena suhu oven terlalu tinggi.',
            'created_by' => $users['manager_produksi']->id,
            'approved_by' => $users['super_admin']->id
        ]);
        $prod2->hpp_per_pcs = ($prod2->biaya_tenaga_kerja + $prod2->biaya_overhead + $prod2->biaya_bahan_baku) / $prod2->qty_berhasil;
        $prod2->save();

        // Materials used in production 2
        $prod2Materials = [
            ['id' => $rawTerigu->id, 'qty' => 7500.00], // 150 * 50
            ['id' => $rawGula->id, 'qty' => 1500.00], // 150 * 10
            ['id' => $rawButter->id, 'qty' => 1200.00], // 150 * 8
            ['id' => $rawRagi->id, 'qty' => 225.00], // 150 * 1.5
            ['id' => $rawKeju->id, 'qty' => 2250.00], // 150 * 15
        ];
        foreach ($prod2Materials as $mat) {
            ProductionMaterial::create([
                'production_id' => $prod2->id,
                'raw_material_id' => $mat['id'],
                'qty_resep' => $mat['qty'],
                'qty_aktual' => $mat['qty'],
                'harga_satuan' => RawMaterial::find($mat['id'])->harga_per_satuan,
                'status' => 'released'
            ]);
            // Reduce stock
            $rawM = RawMaterial::find($mat['id']);
            $rawM->stok_sekarang -= $mat['qty'];
            $rawM->save();
            
            MaterialStock::create([
                'raw_material_id' => $mat['id'],
                'tipe' => 'keluar',
                'jumlah' => $mat['qty'],
                'reference_id' => $prod2->id,
                'reference_type' => Production::class,
                'keterangan' => 'Pengeluaran bahan untuk produksi ' . $prodNum2
            ]);
        }

        // Work Order for Production 2
        WorkOrder::create([
            'production_id' => $prod2->id,
            'nomor_work_order' => 'WO-20260606-001',
            'operator' => 'Siti & Budi',
            'waktu_mulai' => Carbon::now()->subDays(4)->setTime(13, 0, 0),
            'waktu_selesai' => Carbon::now()->subDays(4)->setTime(17, 0, 0)
        ]);

        // Quality Control for Production 2
        $qc2 = QualityControl::create([
            'production_id' => $prod2->id,
            'nomor_qc' => 'QC-20260606-001',
            'tanggal' => Carbon::now()->subDays(4)->toDateString(),
            'warna' => true,
            'tekstur' => true,
            'aroma' => true,
            'ukuran' => true,
            'kemasan' => true,
            'status' => 'Lulus',
            'catatan' => 'QC Lulus dengan baik.',
            'checked_by' => $users['quality_control']->id
        ]);

        // Product Inventory for Production 2
        $inv2 = ProductInventory::create([
            'product_id' => $prodKeju->id,
            'production_id' => $prod2->id,
            'batch_number' => 'BATCH-ROTKEJ-001',
            'tanggal_produksi' => Carbon::now()->subDays(4)->toDateString(),
            'expired_date' => Carbon::now()->subDays(4)->addDays(4)->toDateString(),
            'stok_awal' => 140,
            'stok' => 140
        ]);

        // Create a Production Plan in "Menunggu Approval" status for Roti Tawar Kupas
        Production::create([
            'nomor_produksi' => 'PRD-20260610-001',
            'tanggal_produksi' => Carbon::now()->toDateString(),
            'product_id' => $prodTawar->id,
            'target_produksi' => 100,
            'shift' => 'pagi',
            'status' => 'Menunggu Approval',
            'qty_berhasil' => 0,
            'qty_reject' => 0,
            'biaya_tenaga_kerja' => 120000.00,
            'biaya_overhead' => 60000.00,
            'biaya_bahan_baku' => 0,
            'hpp_per_pcs' => 0,
            'catatan' => 'Perencanaan produksi roti tawar harian.',
            'created_by' => $users['manager_produksi']->id
        ]);

        // 10. Seed Customers
        $custBudi = Customer::create([
            'kode_pelanggan' => 'CUST-BUDI',
            'nama' => 'Budi Bakery Retail',
            'alamat' => 'Jl. Bubutan No. 12, Surabaya',
            'telepon' => '08123456789'
        ]);

        $custAmanda = Customer::create([
            'kode_pelanggan' => 'CUST-AMANDA',
            'nama' => 'Toko Kue Amanda',
            'alamat' => 'Jl. Dharmahusada Indah No. 56, Surabaya',
            'telepon' => '08776543210'
        ]);

        // 11. Seed Sales (Historical, to show in Dashboard)
        // Sale 1: Budi bought 50 Roti Cokelat
        $sale1 = Sales::create([
            'nomor_penjualan' => 'SLS-20260607-001',
            'customer_id' => $custBudi->id,
            'tanggal' => Carbon::now()->subDays(3)->toDateString(),
            'total' => 50 * 8000.00,
            'created_by' => $users['kasir']->id
        ]);

        SalesItem::create([
            'sales_id' => $sale1->id,
            'product_inventory_id' => $inv1->id,
            'qty' => 50,
            'harga' => 8000.00,
            'subtotal' => 50 * 8000.00
        ]);

        // Update stock
        $inv1->stok -= 50;
        $inv1->save();

        // Sale 2: Toko Kue Amanda bought 80 Roti Cokelat and 40 Roti Keju
        $sale2 = Sales::create([
            'nomor_penjualan' => 'SLS-20260608-001',
            'customer_id' => $custAmanda->id,
            'tanggal' => Carbon::now()->subDays(2)->toDateString(),
            'total' => (80 * 8000.00) + (40 * 9000.00),
            'created_by' => $users['kasir']->id
        ]);

        SalesItem::create([
            'sales_id' => $sale2->id,
            'product_inventory_id' => $inv1->id,
            'qty' => 80,
            'harga' => 8000.00,
            'subtotal' => 80 * 8000.00
        ]);
        SalesItem::create([
            'sales_id' => $sale2->id,
            'product_inventory_id' => $inv2->id,
            'qty' => 40,
            'harga' => 9000.00,
            'subtotal' => 40 * 9000.00
        ]);

        // Update stock
        $inv1->stok -= 80;
        $inv1->save();
        $inv2->stok -= 40;
        $inv2->save();
    }
}
