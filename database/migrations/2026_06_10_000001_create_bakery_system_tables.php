<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 2. Products
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->string('kode_produk')->unique()->index();
            $table->string('nama_produk');
            $table->decimal('berat', 8, 2); // Grams
            $table->decimal('harga_jual', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'non-aktif'])->default('aktif');
            $table->timestamps();
        });

        // 3. Suppliers
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('kode_supplier')->unique()->index();
            $table->string('nama_supplier');
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        // 4. Raw Materials
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
            $table->string('kode_bahan')->unique()->index();
            $table->string('nama_bahan');
            $table->string('satuan'); // gr, ml, pcs, kg, etc.
            $table->decimal('stok_minimum', 12, 2)->default(0);
            $table->decimal('harga_per_satuan', 12, 2)->default(0);
            $table->decimal('stok_sekarang', 12, 2)->default(0);
            $table->timestamps();
        });

        // 5. Recipes
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('restrict');
            $table->decimal('jumlah', 12, 4);
            $table->string('satuan');
            $table->timestamps();
            $table->unique(['product_id', 'raw_material_id']);
        });

        // 6. Purchases
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pembelian')->unique()->index();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
            $table->date('tanggal');
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();
        });

        // 7. Purchase Items
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('restrict');
            $table->decimal('qty', 12, 2);
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });

        // 8. Material Stocks (Ledger)
        Schema::create('material_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('restrict');
            $table->enum('tipe', ['masuk', 'keluar', 'penyesuaian', 'mutasi']);
            $table->decimal('jumlah', 12, 2);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // 9. Stock Opnames
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('restrict');
            $table->decimal('stok_sistem', 12, 2);
            $table->decimal('stok_fisik', 12, 2);
            $table->decimal('selisih', 12, 2);
            $table->text('note')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });

        // 10. Productions
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_produksi')->unique()->index();
            $table->date('tanggal_produksi');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->decimal('target_produksi', 10, 2);
            $table->enum('shift', ['pagi', 'siang', 'malam']);
            $table->enum('status', ['Draft', 'Menunggu Approval', 'Disetujui', 'Produksi', 'Selesai', 'Dibatalkan'])->default('Draft');
            $table->decimal('qty_berhasil', 10, 2)->default(0);
            $table->decimal('qty_reject', 10, 2)->default(0);
            $table->decimal('biaya_tenaga_kerja', 12, 2)->default(0);
            $table->decimal('biaya_overhead', 12, 2)->default(0);
            $table->decimal('biaya_bahan_baku', 12, 2)->default(0);
            $table->decimal('hpp_per_pcs', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });

        // 11. Production Materials (Reservations / Actual consumption)
        Schema::create('production_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('restrict');
            $table->decimal('qty_resep', 12, 2);
            $table->decimal('qty_aktual', 12, 2)->default(0);
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->enum('status', ['reserved', 'released'])->default('reserved');
            $table->timestamps();
        });

        // 12. Work Orders
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->string('nomor_work_order')->unique()->index();
            $table->string('operator');
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_selesai')->nullable();
            $table->timestamps();
        });

        // 13. Quality Controls
        Schema::create('quality_controls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->string('nomor_qc')->unique()->index();
            $table->date('tanggal');
            $table->boolean('warna')->default(true);
            $table->boolean('tekstur')->default(true);
            $table->boolean('aroma')->default(true);
            $table->boolean('ukuran')->default(true);
            $table->boolean('kemasan')->default(true);
            $table->enum('status', ['Lulus', 'Rework', 'Reject'])->default('Lulus');
            $table->text('catatan')->nullable();
            $table->foreignId('checked_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });

        // 14. Product Inventories (Finished Goods Inventory)
        Schema::create('product_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('production_id')->nullable()->constrained('productions')->onDelete('restrict');
            $table->string('batch_number')->unique()->index();
            $table->date('tanggal_produksi');
            $table->date('expired_date');
            $table->decimal('stok_awal', 10, 2);
            $table->decimal('stok', 10, 2);
            $table->timestamps();
        });

        // 15. Customers
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pelanggan')->unique()->index();
            $table->string('nama');
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->timestamps();
        });

        // 16. Sales
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_penjualan')->unique()->index();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('restrict');
            $table->date('tanggal');
            $table->decimal('total', 15, 2)->default(0);
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });

        // 17. Sales Items
        Schema::create('sales_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('product_inventory_id')->constrained('product_inventories')->onDelete('restrict');
            $table->decimal('qty', 10, 2);
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });

        // 18. Audit Trails
        Schema::create('audit_trails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('aktivitas');
            $table->string('ip_address', 45)->nullable();
            $table->json('payload')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_trails');
        Schema::dropIfExists('sales_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('product_inventories');
        Schema::dropIfExists('quality_controls');
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('production_materials');
        Schema::dropIfExists('productions');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('material_stocks');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('recipes');
        Schema::dropIfExists('raw_materials');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
