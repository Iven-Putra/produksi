<?php

namespace App\Listeners;

use App\Events\ProductionCompleted;
use App\Models\User;
use App\Notifications\SystemAlertNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class NotifyOwnerOfCompletion implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(ProductionCompleted $event): void
    {
        $production = $event->production;
        $productName = $production->product->nama_produk;

        // Fetch users to notify (Super Admin and Owner)
        $usersToNotify = User::whereIn('role', ['super_admin', 'owner', 'quality_control'])->get();

        $title = "Produksi Selesai: {$production->nomor_produksi}";
        $message = "Produksi {$productName} sejumlah {$production->qty_berhasil} pcs telah selesai. Menunggu pemeriksaan Quality Control (QC).";
        
        Notification::send(
            $usersToNotify,
            new SystemAlertNotification(
                title: $title,
                message: $message,
                type: 'success',
                link: '/quality-control' // Redirect route
            )
        );
    }
}
