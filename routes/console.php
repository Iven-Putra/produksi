<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily scheduler check for raw materials stock levels
Schedule::call(function () {
    $lowStockMaterials = \App\Models\RawMaterial::whereColumn('stok_sekarang', '<=', 'stok_minimum')->get();

    if ($lowStockMaterials->isNotEmpty()) {
        $usersToNotify = \App\Models\User::whereIn('role', ['super_admin', 'owner', 'gudang'])->get();
        
        foreach ($lowStockMaterials as $material) {
            Notification::send(
                $usersToNotify,
                new \App\Notifications\SystemAlertNotification(
                    title: "Stok Bahan Kritis: {$material->nama_bahan}",
                    message: "Stok saat ini ({$material->stok_sekarang} {$material->satuan}) berada di bawah batas minimum ({$material->stok_minimum} {$material->satuan}). Silahkan lakukan pembelian.",
                    type: 'warning',
                    link: '/gudang/ledger'
                )
            );
        }
    }
})->dailyAt('08:00');

// Daily scheduler check for finished product batches expiry
Schedule::call(function () {
    $today = \Carbon\Carbon::today()->toDateString();
    $nearExpiryLimit = \Carbon\Carbon::today()->addDays(2)->toDateString();

    // 1. Expired batches
    $expiredBatches = \App\Models\ProductInventory::with('product')
        ->where('stok', '>', 0)
        ->where('expired_date', '<=', $today)
        ->get();

    if ($expiredBatches->isNotEmpty()) {
        $usersToNotify = \App\Models\User::whereIn('role', ['super_admin', 'owner', 'kasir', 'quality_control'])->get();
        
        foreach ($expiredBatches as $batch) {
            Notification::send(
                $usersToNotify,
                new \App\Notifications\SystemAlertNotification(
                    title: "Produk Kedaluwarsa: Batch {$batch->batch_number}",
                    message: "Roti '{$batch->product->nama_produk}' sisa {$batch->stok} Pcs telah melewati masa kedaluwarsa ({$batch->expired_date}). Tolong segera pisahkan dari etalase.",
                    type: 'danger',
                    link: '/inventory/products'
                )
            );
        }
    }

    // 2. Near expiry batches (within 48 hours)
    $nearExpiryBatches = \App\Models\ProductInventory::with('product')
        ->where('stok', '>', 0)
        ->whereBetween('expired_date', [now()->addDay()->toDateString(), $nearExpiryLimit])
        ->get();

    if ($nearExpiryBatches->isNotEmpty()) {
        $usersToNotify = \App\Models\User::whereIn('role', ['super_admin', 'owner', 'kasir'])->get();
        
        foreach ($nearExpiryBatches as $batch) {
            Notification::send(
                $usersToNotify,
                new \App\Notifications\SystemAlertNotification(
                    title: "Batch Mendekati Expired: {$batch->batch_number}",
                    message: "Roti '{$batch->product->nama_produk}' sisa {$batch->stok} Pcs akan kedaluwarsa pada {$batch->expired_date}.",
                    type: 'warning',
                    link: '/inventory/products'
                )
            );
        }
    }
})->dailyAt('08:30');
