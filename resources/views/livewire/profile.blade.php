<div class="px-4 py-5">
    @auth
        {{-- Profile Header --}}
          <div class="mb-5 animate-fade-in">
        <h1 class="text-xl font-bold" style="color: var(--color-text-primary)">Profile</h1>
        <p class="text-sm" style="color: var(--color-text-muted)">Informasi akun kamu</p>
    </div>

        <div class="card p-5 mb-5 animate-fade-in">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <input type="file" id="avatar-upload" wire:model.live="photo" class="hidden" accept="image/*">
                    <label for="avatar-upload" class="avatar avatar-lg cursor-pointer overflow-hidden border-2 border-transparent hover:border-pink-300 transition-colors relative group" title="Ubah Foto Profil">
                        @if($user->avatar)
                            <img src="{{ Str::startsWith($user->avatar, ['http://', 'https://']) ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            <span>{{ mb_strtoupper(mb_substr($user->nickname, 0, 1)) }}</span>
                        @endif
                        <div wire:loading wire:target="photo" class="absolute inset-0 flex items-center justify-center" style="background: rgba(0,0,0,0.4)">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>
                    </label>

                    {{-- Edit Badge --}}
                    <label for="avatar-upload" class="absolute bottom-0 right-0 bg-white rounded-full p-1.5 shadow-sm border border-gray-100 cursor-pointer text-gray-600 hover:text-pink-500 hover:bg-pink-50 transition-colors" style="transform: translate(15%, 15%);" title="Ubah Foto Profil">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"></path></svg>
                    </label>

                    @error('photo') <span class="text-xs text-red-500 absolute -bottom-5 left-0 whitespace-nowrap">{{ $message }}</span> @enderror
                </div>
                <div class="flex-1">
                    <h1 class="text-lg font-bold" style="color: var(--color-text-primary)">
                        {{ $user->nickname }}
                    </h1>
                    @if($user->bio)
                        <p class="text-sm mt-0.5" style="color: var(--color-text-secondary)">{{ $user->bio }}</p>
                    @endif
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-sm" style="color: var(--color-text-muted)">
                            📝 <strong style="color: var(--color-text-primary)">{{ $storyCount }}</strong> cerita
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Emotions --}}
        @if($topEmotions->isNotEmpty())
            <div class="card p-4 mb-5 animate-fade-in">
                <h3 class="text-xs font-semibold uppercase tracking-wider mb-3" style="color: var(--color-text-muted)">
                    Perjalanan Rasa
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($topEmotions as $item)
                        @if($item->emotion)
                            <span class="px-3 py-1.5 rounded-full text-sm font-medium" style="background: {{ $item->emotion->color }}15; color: {{ $item->emotion->color }}">
                                {{ $item->emotion->emoji }} {{ $item->emotion->label }} × {{ $item->count }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Recent Stories --}}
        <div class="mb-5">
            <h3 class="text-sm font-semibold mb-3" style="color: var(--color-text-primary)">Ceritamu</h3>
            <div class="flex flex-col gap-3">
                @forelse($stories as $story)
                    <div class="card p-3.5 relative">
                        <a href="{{ route('story.show', $story) }}" class="block pr-8" wire:navigate>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span>{{ $story->emotion->emoji }}</span>
                                <span class="text-xs font-medium" style="color: {{ $story->emotion->color }}">{{ $story->emotion->label }}</span>
                                <span class="text-xs" style="color: var(--color-text-muted)">{{ $story->created_at->locale('id')->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm" style="color: var(--color-text-secondary)">
                                {{ Str::limit($story->content, 100) }}
                            </p>
                        </a>
                        <button 
                            @click.prevent="$dispatch('open-delete-modal', { id: '{{ $story->id }}' })"
                            class="absolute top-3 right-3 p-1.5 rounded-full text-red-400 bg-red-50 transition-colors hover:bg-red-100"
                            title="Hapus Cerita"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                @empty
                    <div class="empty-state">
                        <span class="emoji">📝</span>
                        <p class="title">Belum ada cerita</p>
                        <p class="description">Mulai bagikan perasaanmu</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Settings --}}
        <div class="card p-4 mb-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold" style="color: var(--color-text-primary)">Mode Anonim Default</p>
                    <p class="text-xs" style="color: var(--color-text-muted)">Ceritamu akan dikirim sebagai anonim</p>
                </div>
                <button type="button" wire:click="toggleAnonymous" class="toggle-switch {{ $user->anonymous_mode ? 'active' : '' }}"></button>
            </div>
        </div>

        {{-- Logout --}}
        <button wire:click="logout" class="btn-secondary w-full justify-center" style="color: var(--color-text-muted)">
            Keluar
        </button>
    @else
        {{-- Not logged in --}}
        <div class="empty-state" style="min-height: 60dvh;">
            <span class="emoji animate-float">👤</span>
            <p class="title">Belum masuk</p>
            <p class="description">Masuk untuk menyimpan cerita dan melihat profil kamu</p>
            <div class="flex flex-col gap-2 mt-5 w-full max-w-xs">
                <a href="{{ route('login') }}" class="btn-primary w-full justify-center" wire:navigate>
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="btn-secondary w-full justify-center" wire:navigate>
                    Daftar
                </a>
            </div>
        </div>
    @endauth

    {{-- Delete Confirmation Modal --}}
    <div 
        x-data="{ show: false, storyId: null }"
        @open-delete-modal.window="show = true; storyId = $event.detail.id"
        x-show="show"
        style="display: none;"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        {{-- Backdrop --}}
        <div 
            x-show="show" 
            x-transition.opacity.duration.300ms
            @click="show = false"
            class="absolute inset-0 bg-black/40 backdrop-blur-sm"
        ></div>

        {{-- Modal Content --}}
        <div 
            x-show="show"
            x-transition.scale.80.duration.300ms
            class="bg-white rounded-3xl p-6 w-full max-w-[320px] relative z-10 shadow-2xl"
        >
            <div class="w-14 h-14 rounded-full bg-red-50 text-red-500 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            
            <h3 class="text-xl font-bold text-center mb-2" style="color: var(--color-text-primary)">Hapus Cerita?</h3>
            <p class="text-sm text-center mb-7 leading-relaxed" style="color: var(--color-text-muted)">
                Cerita ini akan dihapus permanen beserta semua dukungannya. Tindakan ini tidak bisa dibatalkan.
            </p>
            
            <div class="flex items-center gap-3">
                <button @click="show = false" class="btn-secondary flex-1 justify-center py-3 rounded-2xl font-semibold">Batal</button>
                <button 
                    @click="$wire.deleteStory(storyId); show = false" 
                    class="flex-1 justify-center py-3 rounded-2xl font-semibold text-white transition-all duration-200 active:scale-[0.98]" 
                    style="background-color: #f43f5e; box-shadow: 0 4px 12px rgba(244, 63, 94, 0.25);"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
