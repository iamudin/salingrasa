<?php

namespace App\Notifications;

use App\Models\Support;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SupportReceived extends Notification
{
    use Queueable;

    public function __construct(public Support $support)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'story_id' => $this->support->story_id,
            'support_id' => $this->support->id,
            'author_name' => $this->support->author_name,
            'author_avatar' => $this->support->is_anonymous ? null : $this->support->user?->avatar,
            'content' => $this->support->content,
            'is_anonymous' => $this->support->is_anonymous,
            'type' => 'support',
        ];
    }
}
