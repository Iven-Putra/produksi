<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Master\Products;
use App\Livewire\Master\RawMaterials;
use App\Livewire\Gudang\StockLog;
use App\Livewire\Gudang\Purchase;
use App\Livewire\Gudang\StockOpname;
use App\Livewire\Production\Planner;
use App\Livewire\Production\ProductionWizard;
use App\Livewire\QualityControl\Inspector;
use App\Livewire\ProductInventory\StockList;
use App\Livewire\Sales\SalesTransaction;
use App\Livewire\Sales\CustomerList;
use App\Livewire\Laporan\Reports;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Redirect / to dashboard
    Route::get('/', function () {
        $user = Auth::user();
        if (in_array($user->role, ['gudang'])) {
            return redirect()->route('gudang.ledger');
        } elseif (in_array($user->role, ['quality_control'])) {
            return redirect()->route('quality-control');
        } elseif (in_array($user->role, ['kasir'])) {
            return redirect()->route('sales');
        } elseif (in_array($user->role, ['staff_produksi'])) {
            return redirect()->route('production.wizard');
        }
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Master Data
    Route::get('/master/products', Products::class)->name('master.products');
    Route::get('/master/materials', RawMaterials::class)->name('master.materials');

    // Gudang
    Route::get('/gudang/ledger', StockLog::class)->name('gudang.ledger');
    Route::get('/gudang/purchase', Purchase::class)->name('gudang.purchase');
    Route::get('/gudang/opname', StockOpname::class)->name('gudang.opname');

    // Produksi
    Route::get('/production/planner', Planner::class)->name('production.planner');
    Route::get('/production/wizard', ProductionWizard::class)->name('production.wizard');

    // Quality Control
    Route::get('/quality-control', Inspector::class)->name('quality-control');

    // Finished Goods
    Route::get('/inventory/products', StockList::class)->name('inventory.products');

    // Penjualan & Pelanggan
    Route::get('/sales', SalesTransaction::class)->name('sales');
    Route::get('/sales/customers', CustomerList::class)->name('sales.customers');

    // Laporan & Audit
    Route::get('/reports', Reports::class)->name('reports');
    Route::get('/audit-trails', \App\Livewire\Laporan\AuditTrails::class)->name('audit-trails');

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});
