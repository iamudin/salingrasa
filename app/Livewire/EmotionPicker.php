<?php

namespace App\Livewire;

use App\Models\Emotion;
use App\Models\EmotionLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Bagaimana perasaanmu?')]
class EmotionPicker extends Component
{
    public ?string $selectedEmotion = null;
    public int $sameFeelCount = 0;
    public ?Emotion $emotion = null;
    public array $postedEmotions = [];

    public function mount()
    {
        $rawPosted = session('posted_emotions', []);
        $today = now()->toDateString();
        $validPosted = [];
        
        foreach ($rawPosted as $key => $value) {
            if (is_int($key)) {
                // Legacy format support
                $validPosted[$value] = $today;
            } else if ($value === $today) {
                $validPosted[$key] = $value;
            }
        }
        
        session(['posted_emotions' => $validPosted]);
        $this->postedEmotions = array_keys($validPosted);
    }

    public function selectEmotion(string $emotionId): void
    {
        if (in_array($emotionId, $this->postedEmotions)) {
            session()->flash('error', 'Anda sudah memilih emosi ini pada hari ini.');
            return;
        }

        $this->selectedEmotion = $emotionId;
        $this->emotion = Emotion::find($emotionId);

        // Check if already logged by this user/session today
        $query = EmotionLog::where('emotion_id', $emotionId)
            ->where('logged_at', '>=', now()->startOfDay());

        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_id', session()->getId());
        }

        if (!$query->exists()) {
            // Log the emotion selection
            EmotionLog::create([
                'user_id' => auth()->id(),
                'emotion_id' => $emotionId,
                'session_id' => session()->getId(),
                'logged_at' => now(),
            ]);
        }

        // Count others feeling the same today
        $this->sameFeelCount = EmotionLog::where('emotion_id', $emotionId)
            ->where('logged_at', '>=', now()->startOfDay())
            ->count();
    }

    public function proceed(): void
    {
        if ($this->selectedEmotion) {
            session(['selected_emotion' => $this->selectedEmotion]);

            if (!auth()->check()) {
                session(['redirect_after_login' => route('story.create')]);
                $this->redirect(route('register'), navigate: true);
                return;
            }

            $this->redirect(route('story.create'), navigate: true);
        }
    }

    public function skipToFeed(): void
    {
        if ($this->selectedEmotion) {
            session(['selected_emotion' => $this->selectedEmotion]);
        }
        $this->redirect(route('home'), navigate: true);
    }

    public function render()
    {
        return view('livewire.emotion-picker', [
            'emotions' => Emotion::orderBy('sort_order')->get(),
        ]);
    }
}
