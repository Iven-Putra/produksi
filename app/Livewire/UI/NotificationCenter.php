<?php

namespace App\Livewire\UI;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NotificationCenter extends Component
{
    public function getNotificationsProperty()
    {
        $user = Auth::user();
        if ($user) {
            return $user->unreadNotifications()->take(10)->get();
        }
        return collect();
    }

    public function getUnreadCountProperty()
    {
        $user = Auth::user();
        return $user ? $user->unreadNotifications()->count() : 0;
    }

    public function markAsRead(string $id)
    {
        $user = Auth::user();
        if ($user) {
            $notification = $user->notifications()->find($id);
            if ($notification) {
                $notification->markAsRead();
                $this->dispatch('swal', message: 'Notifikasi ditandai telah dibaca', type: 'success');
            }
        }
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        if ($user) {
            $user->unreadNotifications->markAsRead();
            $this->dispatch('swal', message: 'Semua notifikasi telah dibaca', type: 'success');
        }
    }

    public function render()
    {
        return view('livewire.ui.notification-center');
    }
}
