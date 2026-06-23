<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\EmotionPicker;
use App\Livewire\Feed;
use App\Livewire\NotificationList;
use App\Livewire\Profile;
use App\Livewire\SplashScreen;
use App\Livewire\StoryCreate;
use App\Livewire\StoryDetail;
use App\Livewire\SupportList;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', SplashScreen::class)->name('splash');
Route::get('/mulai', EmotionPicker::class)->name('onboarding');
Route::get('/beranda', Feed::class)->name('home');
Route::get('/cerita/{story}', StoryDetail::class)->name('story.show');

// Auth routes
Route::get('/masuk', Login::class)->name('login');
Route::get('/daftar', Register::class)->name('register');
Route::post('/keluar', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('splash');
})->name('logout');

// Authenticated routes (or guest-accessible with redirect)
Route::get('/tulis', StoryCreate::class)->name('story.create');
Route::get('/dukungan', SupportList::class)->name('support');
Route::get('/notifikasi', NotificationList::class)->name('notifications');
Route::get('/profil', Profile::class)->name('profile');

// Google OAuth Routes
Route::get('/auth/google/redirect', function () {
    return \Laravel\Socialite\Facades\Socialite::driver('google')->redirect();
})->name('auth.google.redirect');

Route::get('/auth/google/callback', function () {
    try {
        $googleUser = \Laravel\Socialite\Facades\Socialite::driver('google')->user();
        
        $user = \App\Models\User::where('email', $googleUser->email)->first();
        
        if ($user) {
            $user->update([
                'google_id' => $googleUser->id,
                'avatar' => $user->avatar ?? $googleUser->avatar,
            ]);
        } else {
            $user = \App\Models\User::create([
                'nickname' => $googleUser->name ?? explode('@', $googleUser->email)[0],
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => null,
            ]);
        }
        
        Auth::login($user);
        
        // Handle pending story just like in standard login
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
            return redirect()->route('story.show', $story);
        }

        $redirect = session('redirect_after_login', route('home'));
        session()->forget('redirect_after_login');
        return redirect()->to($redirect);
    } catch (\Exception $e) {
        return redirect()->route('login')->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
    }
})->name('auth.google.callback');
