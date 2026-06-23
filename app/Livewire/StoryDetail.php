<?php

namespace App\Livewire;

use App\Models\EmotionReaction;
use App\Models\Reaction;
use App\Models\Story;
use App\Models\Support as SupportModel;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Cerita')]
class StoryDetail extends Component
{
    public Story $story;

    #[Validate('required|string|min:1|max:160')]
    public string $supportMessage = '';

    public bool $isAnonymousSupport = false;

    public int $supportPerPage = 10;

    public function mount(Story $story): void
    {
        $this->story = $story->load(['user', 'emotion', 'reactions']);
        
        if (auth()->check()) {
            $this->isAnonymousSupport = auth()->user()->anonymous_mode;
        }
    }

    public function loadMoreSupports(): void
    {
        $this->supportPerPage += 10;
    }

    public function react(string $emoji, string $label): void
    {
        if (!auth()->check()) {
            session(['redirect_after_login' => route('story.show', $this->story)]);
            $this->redirect(route('login'), navigate: true);
            return;
        }

        // Prevent self-reaction
        if (auth()->id() === $this->story->user_id) {
            return;
        }

        $existing = Reaction::where('story_id', $this->story->id)
            ->where('user_id', auth()->id())
            ->get();

        $wasAlreadySelectedAndOnlyOne = $existing->count() === 1 && $existing->first()->emoji === $emoji;

        Reaction::where('story_id', $this->story->id)
            ->where('user_id', auth()->id())
            ->delete();

        if (!$wasAlreadySelectedAndOnlyOne) {
            $reaction = Reaction::create([
                'story_id' => $this->story->id,
                'user_id' => auth()->id(),
                'emoji' => $emoji,
                'label' => $label,
            ]);
            $this->dispatch('reaction-added');

            // Notify author
            if ($this->story->user_id) {
                $this->story->user->notify(new \App\Notifications\ReactionReceived($reaction));
            }
        }

        $this->story->refresh();
        $this->story->load(['reactions']);
    }

    public function sendSupport(): void
    {
        if (!auth()->check()) {
            session(['redirect_after_login' => route('story.show', $this->story)]);
            $this->redirect(route('login'), navigate: true);
            return;
        }

        $this->validate();

        $support = SupportModel::create([
            'story_id' => $this->story->id,
            'user_id' => auth()->id(),
            'content' => $this->supportMessage,
            'is_anonymous' => $this->isAnonymousSupport,
            'anonymous_id' => $this->isAnonymousSupport
                ? str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT)
                : null,
        ]);

        $this->story->increment('support_count');
        $this->story->refresh();
        $this->supportMessage = '';

        // Notify author
        if ($this->story->user_id && $this->story->user_id !== auth()->id()) {
            $this->story->user->notify(new \App\Notifications\SupportReceived($support));
        }
    }

    public function toggleHideSupport(string $supportId): void
    {
        if (!auth()->check() || auth()->id() !== $this->story->user_id) return;

        $support = SupportModel::where('story_id', $this->story->id)->find($supportId);
        if ($support) {
            $newState = !$support->is_hidden;
            $support->update(['is_hidden' => $newState]);
            
            if ($newState) {
                $this->story->decrement('support_count');
            } else {
                $this->story->increment('support_count');
            }
        }
    }

    public function deleteSupport(string $supportId): void
    {
        if (!auth()->check()) return;

        $support = SupportModel::where('story_id', $this->story->id)->find($supportId);
        if ($support && $support->user_id === auth()->id()) {
            $isHidden = $support->is_hidden;
            $support->delete();
            
            if (!$isHidden) {
                $this->story->decrement('support_count');
            }
        }
    }

    public function render()
    {
        $emotionReactions = EmotionReaction::where('emotion_id', $this->story->emotion_id)
            ->orderBy('sort_order')
            ->get();

        $userReactions = auth()->check()
            ? Reaction::where('story_id', $this->story->id)
                ->where('user_id', auth()->id())
                ->pluck('emoji')
                ->toArray()
            : [];

        $supportsQuery = $this->story->supports()->with('user')->orderByDesc('created_at');

        if (auth()->id() !== $this->story->user_id) {
            $supportsQuery->where(function($q) {
                $q->where('is_hidden', false);
                if (auth()->check()) {
                    $q->orWhere('user_id', auth()->id());
                }
            });
        }

        $supportsList = $supportsQuery->paginate($this->supportPerPage);

        return view('livewire.story-detail', [
            'emotionReactions' => $emotionReactions,
            'userReactions' => $userReactions,
            'supportsList' => $supportsList,
        ]);
    }
}
