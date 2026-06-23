<div class="px-5 py-6">
    <div class="animate-fade-in-up">
        {{-- Header --}}
        <div class="text-center mb-8">
            <span class="text-4xl mb-2 block">🤝</span>
            <h1 class="text-xl font-bold mb-1" style="color: var(--color-text-primary)">Bergabung dengan SalingRasa</h1>
            <p class="text-sm" style="color: var(--color-text-muted)">Simpan ceritamu dan dukung orang lain</p>
        </div>

        <form wire:submit="register" class="flex flex-col gap-4">
            {{-- Nickname --}}
            <div>
                <label for="nickname" class="text-sm font-medium mb-1.5 block" style="color: var(--color-text-secondary)">
                    Nickname
                </label>
                <input
                    type="text"
                    id="nickname"
                    wire:model="nickname"
                    class="input-field"
                    placeholder="Nama panggilanmu"
                    maxlength="30"
                    autocomplete="name"
                >
                @error('nickname')
                    <p class="text-xs mt-1" style="color: var(--color-pink-600)">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="text-sm font-medium mb-1.5 block" style="color: var(--color-text-secondary)">
                    Email
                </label>
                <input
                    type="email"
                    id="email"
                    wire:model="email"
                    class="input-field"
                    placeholder="email@example.com"
                    autocomplete="email"
                >
                @error('email')
                    <p class="text-xs mt-1" style="color: var(--color-pink-600)">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="text-sm font-medium mb-1.5 block" style="color: var(--color-text-secondary)">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    wire:model="password"
                    class="input-field"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                >
                @error('password')
                    <p class="text-xs mt-1" style="color: var(--color-pink-600)">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary w-full justify-center mt-2">
                Daftar
            </button>
        </form>

        <div class="my-5 flex items-center gap-3">
            <hr class="flex-1" style="border-color: var(--color-pink-100)">
            <span class="text-xs font-semibold uppercase" style="color: var(--color-text-muted)">Atau</span>
            <hr class="flex-1" style="border-color: var(--color-pink-100)">
        </div>

        <a href="{{ route('auth.google.redirect') }}" class="btn-secondary w-full justify-center flex items-center gap-2 mb-2" style="background: white; border-color: #E2E8F0;">
            <svg class="w-4 h-4" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Daftar dengan Google
        </a>

        <p class="text-sm text-center mt-5" style="color: var(--color-text-muted)">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold" style="color: var(--color-pink-500)" wire:navigate>Masuk</a>
        </p>

        <a href="{{ route('home') }}" class="text-sm font-medium text-center block mt-3" style="color: var(--color-text-muted)" wire:navigate>
            ← Kembali ke beranda
        </a>
    </div>
</div>
