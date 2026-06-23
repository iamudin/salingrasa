<?php

namespace App\Livewire;

use App\Models\Emotion;
use App\Models\Story;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Ceritakan Perasaanmu')]
class StoryCreate extends Component
{
    use WithFileUploads;

    public ?string $emotionId = null;
    public ?Emotion $emotion = null;
    public array $postedEmotions = [];

    #[Validate('required|string|min:10|max:1000')]
    public string $content = '';

    #[Validate('nullable|image|max:2048')]
    public $photo;

    public bool $isAnonymous = false;
    public bool $saved = false;

    public function mount(): void
    {
        if (!auth()->check()) {
            session(['redirect_after_login' => route('story.create')]);
            $this->redirect(route('register'), navigate: true);
            return;
        }

        $rawPosted = session('posted_emotions', []);
        $today = now()->toDateString();
        $validPosted = [];
        
        foreach ($rawPosted as $key => $value) {
            if (is_int($key)) {
                $validPosted[$value] = $today;
            } else if ($value === $today) {
                $validPosted[$key] = $value;
            }
        }
        
        session(['posted_emotions' => $validPosted]);
        $this->postedEmotions = array_keys($validPosted);

        $this->emotionId = session('selected_emotion');

        if (!$this->emotionId) {
            $this->redirect(route('onboarding'), navigate: true);
            return;
        }

        if (in_array($this->emotionId, $this->postedEmotions)) {
            session()->flash('error', 'Kamu sudah membagikan perasaan ini di sesi ini.');
            $this->redirect(route('onboarding'), navigate: true);
            return;
        }

        $this->emotion = Emotion::find($this->emotionId);

        if (auth()->check()) {
            $this->isAnonymous = auth()->user()->anonymous_mode;
        }
    }

    public function selectEmotion(string $emotionId): void
    {
        if (in_array($emotionId, $this->postedEmotions)) {
            session()->flash('error', 'Anda sudah memilih emosi ini pada hari ini.');
            return;
        }

        $this->emotionId = $emotionId;
        $this->emotion = Emotion::find($emotionId);
        session(['selected_emotion' => $emotionId]);
    }

    public function toggleAnonymous(): void
    {
        $this->isAnonymous = !$this->isAnonymous;
    }

    public function removePhoto(): void
    {
        $this->photo = null;
    }

    public function save(): void
    {
        if (!auth()->check()) {
            session(['pending_story' => [
                'emotion_id' => $this->emotionId,
                'content' => $this->content,
                'is_anonymous' => $this->isAnonymous,
                // Photo upload not supported in guest mode pending state
            ]]);
            $this->redirect(route('register'), navigate: true);
            return;
        }

        $this->validate();

        $imagePath = null;
        if ($this->photo) {
            $imagePath = $this->photo->store('stories', 'public');
        }

        $story = Story::create([
            'user_id' => auth()->id(),
            'emotion_id' => $this->emotionId,
            'content' => $this->content,
            'image_path' => $imagePath,
            'is_anonymous' => $this->isAnonymous,
            'anonymous_id' => $this->isAnonymous ? str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT) : null,
        ]);

        $rawPosted = session('posted_emotions', []);
        $validPosted = [];
        $today = now()->toDateString();
        foreach ($rawPosted as $key => $value) {
            if (is_int($key)) {
                $validPosted[$value] = $today;
            } else if ($value === $today) {
                $validPosted[$key] = $value;
            }
        }
        
        $validPosted[$this->emotionId] = $today;
        session(['posted_emotions' => $validPosted]);

        $this->saved = true;
        session()->forget('selected_emotion');

        $this->redirect(route('story.show', $story), navigate: true);
    }

    public function render()
    {
        return view('livewire.story-create', [
            'emotions' => Emotion::orderBy('sort_order')->get(),
        ]);
    }
}
