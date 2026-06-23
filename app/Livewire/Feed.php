<?php

namespace App\Livewire;

use App\Models\Emotion;
use App\Models\EmotionLog;
use App\Models\Story;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Beranda')]
class Feed extends Component
{
    use WithPagination;

    #[Url]
    public ?string $emotion = null;

    public int $perPage = 10;

    public function filterByEmotion(?string $slug): void
    {
        $this->emotion = $slug;
        $this->perPage = 10;
        $this->resetPage();
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }

    public function render()
    {
        $query = Story::with(['user', 'emotion', 'reactions'])
            ->recent();

        if ($this->emotion) {
            $emotionModel = Emotion::where('slug', $this->emotion)->first();
            if ($emotionModel) {
                $query->byEmotion($emotionModel->id);
            }
        }

        // Today's emotion stats
        $todayStats = EmotionLog::where('logged_at', '>=', now()->startOfDay())
            ->selectRaw('emotion_id, COUNT(*) as count')
            ->groupBy('emotion_id')
            ->orderByDesc('count')
            ->get()
            ->map(function ($log) {
                $log->emotion = Emotion::find($log->emotion_id);
                return $log;
            });

        $totalToday = $todayStats->sum('count');

        return view('livewire.feed', [
            'stories' => $query->paginate($this->perPage),
            'emotions' => Emotion::orderBy('sort_order')->get(),
            'todayStats' => $todayStats,
            'totalToday' => $totalToday,
        ]);
    }
}
