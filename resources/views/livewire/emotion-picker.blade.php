<div class="px-5 py-6">
    @if(!$selectedEmotion)
        {{-- Emotion Selection Grid --}}
        <div class="animate-fade-in-up">
            <div class="text-center mb-6">
                <span class="text-4xl mb-2 block">🤲</span>
                <h1 class="text-xl font-bold mb-1" style="color: var(--color-text-primary)">
                    Bagaimana perasaanmu hari ini?
                </h1>
                <p class="text-sm" style="color: var(--color-text-muted)">
                    Pilih yang paling menggambarkan perasaanmu
                </p>
            </div>

            @if(session()->has('error'))
                <div class="card p-3 mb-4 text-center" style="background: var(--color-pink-50); border: 1px solid var(--color-pink-200)">
                    <p class="text-sm" style="color: var(--color-pink-600)">{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-3 gap-3">
                @foreach($emotions as $index => $emo)
                    <button
                        wire:click="selectEmotion('{{ $emo->id }}')"
                        class="text-white emotion-btn animate-scale-in stagger-{{ $index + 1 }} {{ in_array($emo->id, $postedEmotions) ? 'bg-red-500 opacity-40 grayscale cursor-not-allowed' : '' }}"
                        id="emotion-{{ $emo->slug }}"
                    >
                        <span class="emoji">{{ $emo->emoji }}</span>
                        <span class="label">{{ $emo->label }}</span>
                    </button>
                @endforeach
            </div>

            <div class="text-center mt-6">
                <a href="{{ route('home') }}" class="text-sm font-medium" style="color: var(--color-text-muted)" wire:navigate>
                    Lewati dan lihat beranda →
                </a>
            </div>
        </div>
    @else
        {{-- Emotion Selected - Show Prompt --}}
        <div class="animate-fade-in-up">
            <div class="text-center mb-8">
                <div class="animate-bounce-in mb-3">
                    <span class="text-6xl">{{ $emotion->emoji }}</span>
                </div>

                @if($emotion->prompt_intro)
                    <p class="text-base mb-2" style="color: var(--color-text-secondary)">
                        {{ $emotion->prompt_intro }}
                    </p>
                @endif

                {{-- Same feel count --}}
                <div class="card inline-flex items-center gap-2 px-4 py-2 mb-4">
                    <span class="text-sm">🤝</span>
                    <span class="text-sm font-medium" style="color: var(--color-text-secondary)">
                        <strong style="color: var(--color-pink-500)">{{ number_format($sameFeelCount) }}</strong> orang merasakan hal serupa hari ini
                    </span>
                </div>

                <h2 class="text-lg font-semibold mt-4" style="color: var(--color-text-primary)">
                    {{ $emotion->prompt_question }}
                </h2>
            </div>

            <div class="flex flex-col gap-3">
                @auth
                    <button wire:click="proceed" class="btn-primary w-full justify-center">
                        ✍️ Ceritakan Perasaanmu
                    </button>
                @else
                    <button wire:click="proceed" class="btn-primary w-full justify-center">
                        🔒 Daftar / Masuk untuk Cerita
                    </button>
                @endauth
                <button wire:click="skipToFeed" class="btn-secondary w-full justify-center">
                    Lihat cerita orang lain
                </button>
                <button wire:click="$set('selectedEmotion', null)" class="text-sm font-medium text-center mt-1" style="color: var(--color-text-muted)">
                    ← Pilih emosi lain
                </button>
            </div>
        </div>
    @endif
</div>
