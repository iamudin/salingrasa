<?php

namespace App\Livewire\Auth;

use App\Models\Story;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Daftar')]
class Register extends Component
{
    #[Validate('required|string|max:30')]
    public string $nickname = '';

    #[Validate('required|email|unique:users,email')]
    public string $email = '';

    #[Validate('required|string|min:8')]
    public string $password = '';

    public function register(): void
    {
        $this->validate();

        $user = User::create([
            'nickname' => $this->nickname,
            'email' => $this->email,
            'password' => $this->password,
        ]);

        event(new Registered($user));
        Auth::login($user);

        // Check for pending story
        $pending = session('pending_story');
        if ($pending) {
            $story = \App\Models\Story::create([
                'user_id' => $user->id,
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

        $this->redirect(session('redirect_after_login', route('home')), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
