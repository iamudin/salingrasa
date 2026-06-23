<?php

namespace App\Notifications;

use App\Models\Reaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ReactionReceived extends Notification
{
    use Queueable;

    public function __construct(public Reaction $reaction)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'story_id' => $this->reaction->story_id,
            'reaction_id' => $this->reaction->id,
            'emoji' => $this->reaction->emoji,
            'label' => $this->reaction->label,
            'author_name' => $this->reaction->user->nickname ?? 'Seseorang',
            'author_avatar' => $this->reaction->user?->avatar,
            'type' => 'reaction',
        ];
    }
}
