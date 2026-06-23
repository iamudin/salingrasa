<?php

namespace App\Livewire;

use App\Models\Story;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Dukungan')]
class SupportList extends Component
{
    public function render()
    {
        $supportedStories = collect();

        if (auth()->check()) {
            $supportedStoryIds = auth()->user()->supports()
                ->select('story_id')
                ->distinct()
                ->pluck('story_id');

            $supportedStories = Story::with(['user', 'emotion', 'reactions'])
                ->whereIn('id', $supportedStoryIds)
                ->recent()
                ->get();
        }

        return view('livewire.support-list', [
            'stories' => $supportedStories,
        ]);
    }
}
