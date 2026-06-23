<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Masuk')]
class Login extends Component
{
    #[Validate('required|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $failed = false;

    public function login(): void
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], true)) {
            session()->regenerate();

            $redirect = session('redirect_after_login', route('home'));
            session()->forget('redirect_after_login');

            // Check for pending story
            $pending = session('pending_story');
            if ($pending) {
                $story = \App\Models\Story::create([
                    'user_id' => auth()->id(),
                    'emotion_id' => $pending['emotion_id'],
                    'content' => $pending['content'],
                    'is_anonymous' => $pending['is_anonymous'],
                    'anonymous_id' => $pending['is_anonymous']
                        ? str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT)
                        : null,
                ]);

                $posted = session('posted_emotions', []);
                if (!in_array($pending['emotion_id'], $posted)) {
                    $posted[] = $pending['emotion_id'];
                    session(['posted_emotions' => array_values($posted)]);
                }

                session()->forget('pending_story');
                $this->redirect(route('story.show', $story), navigate: true);
                return;
            }

            $this->redirect($redirect, navigate: true);
            return;
        }

        $this->failed = true;
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
