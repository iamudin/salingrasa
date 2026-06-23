<div class="px-5 py-6">
    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('home') }}" class="text-xl" wire:navigate>←</a>
        <h1 class="text-lg font-bold" style="color: var(--color-text-primary)">Ceritakan Perasaanmu</h1>
    </div>

    @if(!$emotionId)
        {{-- Select emotion first --}}
        <div class="animate-fade-in">
            @if(session()->has('error'))
                <div class="card p-3 mb-4 text-center" style="background: var(--color-pink-50); border: 1px solid var(--color-pink-200)">
                    <p class="text-sm" style="color: var(--color-pink-600)">{{ session('error') }}</p>
                </div>
            @endif
            <p class="text-sm mb-4" style="color: var(--color-text-secondary)">
                Pilih emosi yang sedang kamu rasakan:
            </p>
            <div class="grid grid-cols-3 gap-2.5">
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
        </div>
    @else
        {{-- Story Form --}}
        <div class="animate-fade-in">
            {{-- Emotion badge --}}
            <div class="flex items-center gap-2 mb-4">
                <button wire:click="$set('emotionId', null)" class="text-sm" style="color: var(--color-text-muted)">← Ganti</button>
                <span class="px-3 py-1 rounded-full text-sm font-medium" style="background: {{ $emotion->color }}20; color: {{ $emotion->color }}">
                    {{ $emotion->emoji }} {{ $emotion->label }}
                </span>
            </div>

            {{-- Prompt --}}
            @if($emotion->prompt_intro)
                <p class="text-sm mb-1" style="color: var(--color-text-muted)">
                    {{ $emotion->prompt_intro }}
                </p>
            @endif
            <p class="text-base font-medium mb-4" style="color: var(--color-text-primary)">
                {{ $emotion->prompt_question }}
            </p>

            {{-- Content textarea --}}
            <form wire:submit="save" x-data="{ contentLength: $el.querySelector('textarea').value.length }">
                <textarea
                    wire:model="content"
                    class="input-field"
                    rows="6"
                    placeholder="Tulis ceritamu di sini..."
                    style="resize: none; min-height: 10rem;"
                    maxlength="1000"
                    id="story-content"
                    @input="contentLength = $event.target.value.length"
                ></textarea>

                @error('content')
                    <p class="text-xs mt-1" style="color: var(--color-pink-600)">{{ $message }}</p>
                @enderror

                <div class="flex items-center justify-between mt-1 mb-4">
                    <span class="text-xs" style="color: var(--color-text-muted)" x-text="contentLength + '/1000'">
                    </span>
                </div>

                {{-- Photo upload --}}
                <div class="card p-4 mb-4">
                    <p class="text-sm font-semibold mb-2" style="color: var(--color-text-primary)">Tambahkan Foto (Opsional)</p>
                    
                    @if($photo)
                        <div class="relative w-full rounded-xl overflow-hidden aspect-video bg-gray-100">
                            <img src="{{ $photo->temporaryUrl() }}" class="w-full h-full object-cover">
                            <button type="button" wire:click="removePhoto" class="absolute top-2 right-2 bg-black/50 text-white rounded-full p-1.5 hover:bg-black/70 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    @else
                        <div class="relative">
                            <input type="file" id="story-photo" wire:model.live="photo" class="hidden" accept="image/*">
                            <label for="story-photo" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-xl cursor-pointer hover:border-pink-300 transition-colors" style="border-color: var(--color-pink-200); background: var(--color-pink-50)">
                                <div wire:loading.remove wire:target="photo" class="flex flex-col items-center justify-center">
                                    <span class="text-2xl mb-2">📸</span>
                                    <p class="text-xs text-gray-500">Pilih foto (Maks 2MB)</p>
                                </div>
                                <div wire:loading wire:target="photo" class="flex flex-col items-center justify-center">
                                    <svg class="animate-spin h-6 w-6 text-pink-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    <p class="text-xs text-gray-500">Mengunggah...</p>
                                </div>
                            </label>
                        </div>
                    @endif
                    @error('photo')
                        <p class="text-xs mt-1 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Anonymous toggle --}}
                <div class="card p-4 mb-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold" style="color: var(--color-text-primary)">Kirim sebagai anonim</p>
                            <p class="text-xs mt-0.5" style="color: var(--color-text-muted)">
                                @if($isAnonymous)
                                    Akan ditampilkan sebagai Anonim #{{ str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT) }}
                                @else
                                    Nickname-mu akan ditampilkan
                                @endif
                            </p>
                        </div>
                        <button type="button" wire:click="toggleAnonymous" class="toggle-switch {{ $isAnonymous ? 'active' : '' }}"></button>
                    </div>
                </div>

                {{-- Submit --}}
                <button
                    type="submit"
                    class="btn-primary w-full justify-center"
                    x-bind:disabled="contentLength < 10"
                >
                    @if(!auth()->check())
                        ✍️ Tulis & Daftar
                    @else
                        ✍️ Bagikan Cerita
                    @endif
                </button>

                @if(!auth()->check())
                    <p class="text-xs text-center mt-3" style="color: var(--color-text-muted)">
                        Kamu perlu mendaftar untuk menyimpan ceritamu
                    </p>
                @endif
            </form>
        </div>
    @endif
</div>
