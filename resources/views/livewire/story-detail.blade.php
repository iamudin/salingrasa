<div>
    <div class="px-5 py-5">
        {{-- Back button --}}
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('home') }}" class="text-xl" wire:navigate>←</a>
            <h1 class="text-lg font-bold" style="color: var(--color-text-primary)">Cerita</h1>
        </div>

        {{-- Story Card --}}
        <div class="card-lg p-5 mb-5 animate-fade-in">
            {{-- Author --}}
            <div class="flex items-start gap-3 mb-4">
                <div class="avatar overflow-hidden">
                    @if($story->is_anonymous)
                        <span>👤</span>
                    @elseif($story->user && $story->user->avatar)
                        <img src="{{ Str::startsWith($story->user->avatar, ['http://', 'https://']) ? $story->user->avatar : asset('storage/' . $story->user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                    @else
                        <span>{{ $story->user ? mb_strtoupper(mb_substr($story->user->nickname, 0, 1)) : '?' }}</span>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-sm" style="color: var(--color-text-primary)">
                            {{ $story->author_name }}
                        </span>
                        <span>{{ $story->emotion->emoji }}</span>
                    </div>
                    <span class="text-xs" style="color: var(--color-text-muted)">
                        {{ $story->created_at->locale('id')->diffForHumans() }}
                    </span>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-medium" style="background: {{ $story->emotion->color }}20; color: {{ $story->emotion->color }}">
                    {{ $story->emotion->label }}
                </span>
            </div>

            {{-- Prompt --}}
            @if($story->emotion->prompt_intro)
                <p class="text-xs italic mb-2" style="color: var(--color-text-muted)">
                    "{{ $story->emotion->prompt_question }}"
                </p>
            @endif

            {{-- Content --}}
            <p class="text-[0.9375rem] leading-relaxed whitespace-pre-line mb-4" style="color: var(--color-text-primary)">{{ $story->content }}</p>

            @if($story->image_path)
                <div class="w-full rounded-xl overflow-hidden bg-gray-100 mb-5">
                    <img src="{{ asset('storage/' . $story->image_path) }}" alt="Foto cerita" class="w-full h-auto object-contain">
                </div>
            @endif

            {{-- Reactions --}}
            <div class="mb-4">
                <p class="text-xs font-semibold uppercase tracking-wider mb-2.5" style="color: var(--color-text-muted)">
                    Beri Reaksi
                </p>
                <div class="flex flex-wrap gap-2">
                    @php
                        $isOwnStory = auth()->check() && auth()->id() === $story->user_id;
                    @endphp
                    @foreach($emotionReactions as $er)
                        <button
                            wire:click="react('{{ $er->emoji }}', '{{ $er->label }}')"
                            class="reaction-pill {{ in_array($er->emoji, $userReactions) ? 'active' : '' }}"
                            @if($isOwnStory) disabled style="opacity: 0.6; cursor: default;" @endif
                        >
                            <span class="emoji">{{ $er->emoji }}</span>
                            <span>{{ $er->label }}</span>
                            @php
                                $count = $story->reactions->where('emoji', $er->emoji)->count();
                            @endphp
                            @if($count > 0)
                                <span class="text-xs font-bold" style="opacity: 0.7">{{ $count }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Support Messages --}}
        <div class="mb-5">
            <h3 class="text-sm font-semibold mb-3" style="color: var(--color-text-primary)">
                💬 Dukungan ({{ $story->support_count }})
            </h3>

            @if($supportsList->isEmpty())
            @if($story->user_id != auth()->id())
                <div class="card p-4 text-center">
                    <p class="text-sm" style="color: var(--color-text-muted)">
                        Jadilah yang pertama memberikan dukungan ❤️
                    </p>
                </div>
            @else 
             <div class="card p-4 text-center">
                    <p class="text-sm" style="color: var(--color-text-muted)">
                        Belum ada dukungan
                    </p>
                </div>
            @endif
            @else
                <div class="flex flex-col gap-2.5">
                    @foreach($supportsList as $support)
                        <div class="card p-3.5 animate-fade-in">
                            <div class="flex items-start gap-2.5">
                                <div class="avatar avatar-sm overflow-hidden">
                                    @if($support->is_anonymous)
                                        <span style="font-size: 0.625rem">👤</span>
                                    @elseif($support->user && $support->user->avatar)
                                        <img src="{{ Str::startsWith($support->user->avatar, ['http://', 'https://']) ? $support->user->avatar : asset('storage/' . $support->user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                    @else
                                        <span>{{ $support->user ? mb_strtoupper(mb_substr($support->user->nickname, 0, 1)) : '?' }}</span>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2 mb-0.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-semibold" style="color: var(--color-text-primary)">
                                                {{ $support->author_name }}
                                            </span>
                                            <span class="text-xs" style="color: var(--color-text-muted)">
                                                {{ $support->created_at->locale('id')->diffForHumans() }}
                                            </span>
                                            @if($support->is_hidden)
                                                <span class="text-[10px] bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded font-medium">Disembunyikan</span>
                                            @endif
                                        </div>

                                        @auth
                                            <div class="flex items-center gap-2 flex-shrink-0">
                                                @if(auth()->id() === $story->user_id)
                                                    <button wire:click="toggleHideSupport('{{ $support->id }}')" class="text-[11px] font-medium transition-colors {{ $support->is_hidden ? 'text-green-500 hover:text-green-600' : 'text-gray-400 hover:text-gray-600' }}">
                                                        {{ $support->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}
                                                    </button>
                                                @endif
                                                
                                                @if(auth()->id() === $support->user_id)
                                                    <button 
                                                        @click.prevent="$dispatch('open-delete-support-modal', { id: '{{ $support->id }}' })" 
                                                        class="p-1 rounded text-red-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                                        title="Hapus dukungan"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        @endauth
                                    </div>
                                    <p class="text-sm {{ $support->is_hidden ? 'opacity-50 italic' : '' }}" style="color: var(--color-text-secondary)">
                                        {{ $support->content }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Infinite Scroll Trigger --}}
                @if($supportsList->hasMorePages())
                    <div x-data x-intersect="$wire.loadMoreSupports()" class="mt-4 flex justify-center py-2">
                        <span class="text-xs font-medium animate-pulse" style="color: var(--color-text-muted)">Memuat dukungan lainnya...</span>
                    </div>
                @endif
            @endif
        </div>
        {{-- Support Input Form --}}
        @auth
            @if(auth()->id() !== $story->user_id)
                <div class="mt-2 mb-8">
                    <form wire:submit="sendSupport" class="card p-3" style="display: flex; flex-direction: column; align-items: stretch; gap: 0.5rem;">
                        <div class="flex gap-2 w-full">
                            <input
                                type="text"
                                wire:model.live="supportMessage"
                                class="input-field flex-1"
                                placeholder="Tulis dukunganmu... (maks 160)"
                                maxlength="160"
                                style="padding: 0.625rem 0.875rem; font-size: 0.875rem;"
                            >
                            <button type="submit" class="btn-primary" style="padding: 0.625rem 1rem; font-size: 0.875rem;" @if(strlen($supportMessage) < 1) disabled @endif>
                                Kirim
                            </button>
                        </div>
                        <div class="flex items-center justify-between px-1 mt-1">
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="$toggle('isAnonymousSupport')" class="toggle-switch {{ $isAnonymousSupport ? 'active' : '' }}" style="transform: scale(0.7); transform-origin: left center;"></button>
                                <span class="text-xs font-medium" style="color: var(--color-text-muted)">Kirim sebagai anonim</span>
                            </div>
                            <span class="text-xs font-medium" style="color: var(--color-text-muted)" x-data x-text="$wire.supportMessage.length + '/160'"></span>
                        </div>
                    </form>
                </div>
            @endif
        @else
            <div class="mt-2 mb-8">
                <a href="{{ route('login') }}" class="btn-secondary w-full justify-center text-sm" wire:navigate>
                    Masuk untuk memberikan dukungan ❤️
                </a>
            </div>
        @endauth
    </div>

    @script
    <script>
        $wire.on('reaction-added', () => {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(600, audioCtx.currentTime);
                oscillator.frequency.exponentialRampToValueAtTime(100, audioCtx.currentTime + 0.1);
                
                gainNode.gain.setValueAtTime(0.2, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.1);
                
                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                
                oscillator.start();
                oscillator.stop(audioCtx.currentTime + 0.1);
            } catch (e) {
                console.log('Audio playback failed', e);
            }
        });
    </script>
    @endscript
    {{-- Delete Support Confirmation Modal --}}
    <div 
        x-data="{ show: false, supportId: null }"
        @open-delete-support-modal.window="show = true; supportId = $event.detail.id"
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
            
            <h3 class="text-xl font-bold text-center mb-2" style="color: var(--color-text-primary)">Hapus Dukungan?</h3>
            <p class="text-sm text-center mb-7 leading-relaxed" style="color: var(--color-text-muted)">
                Kiriman dukungan Anda akan dihapus secara permanen. Tindakan ini tidak bisa dibatalkan.
            </p>
            
            <div class="flex items-center gap-3">
                <button @click="show = false" class="btn-secondary flex-1 justify-center py-3 rounded-2xl font-semibold">Batal</button>
                <button 
                    @click="$wire.deleteSupport(supportId); show = false" 
                    class="flex-1 justify-center py-3 rounded-2xl font-semibold text-white transition-all duration-200 active:scale-[0.98]" 
                    style="background-color: #f43f5e; box-shadow: 0 4px 12px rgba(244, 63, 94, 0.25);"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
