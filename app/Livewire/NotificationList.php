<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Notifikasi')]
class NotificationList extends Component
{
    public function mount()
    {
        if (auth()->check()) {
            auth()->user()->unreadNotifications->markAsRead();
        }
    }

    public int $perPage = 15;

    public function loadMore(): void
    {
        $this->perPage += 15;
    }

    public function render()
    {
        $notifications = auth()->check() 
            ? auth()->user()->notifications()->paginate($this->perPage) 
            : collect();

        return view('livewire.notification-list', [
            'notifications' => $notifications,
        ]);
    }
}
