<?php

namespace App\Livewire;

use App\Models\Emotion;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Profil')]
class Profile extends Component
{
    use WithFileUploads;

    public $photo;

    public function updatedPhoto()
    {
        $this->validate([
            'photo' => 'image|max:2048', // 2MB Max
        ]);

        $path = $this->photo->store('avatars', 'public');

        auth()->user()->update([
            'avatar' => $path,
        ]);

        $this->photo = null; // reset state
    }

    public function toggleAnonymous()
    {
        $user = auth()->user();
        if ($user) {
            $user->update(['anonymous_mode' => !$user->anonymous_mode]);
        }
    }

    public function logout(): void
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirect(route('splash'), navigate: true);
    }

    public function deleteStory(string $storyId): void
    {
        $user = auth()->user();
        if ($user) {
            $story = $user->stories()->find($storyId);
            if ($story) {
                $story->delete();
            }
        }
    }

    public function render()
    {
        $user = auth()->user();
        $stories = [];
        $storyCount = 0;
        $topEmotions = collect();

        if ($user) {
            $stories = $user->stories()->with('emotion')->recent()->take(10)->get();
            $storyCount = $user->stories()->count();

            // Top emotions
            $topEmotions = $user->stories()
                ->selectRaw('emotion_id, COUNT(*) as count')
                ->groupBy('emotion_id')
                ->orderByDesc('count')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    $item->emotion = Emotion::find($item->emotion_id);
                    return $item;
                });
        }

        return view('livewire.profile', [
            'user' => $user,
            'stories' => $stories,
            'storyCount' => $storyCount,
            'topEmotions' => $topEmotions,
        ]);
    }
}
