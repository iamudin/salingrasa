<div>
    @section('header')
    <div class="flex items-center justify-between px-4 py-3">
        <div class="animate-fade-in">
            <h1 class="text-xl font-bold" style="color: var(--color-text-primary)">SalingRasa</h1>
            <p class="text-xs" style="color: var(--color-text-muted)">"Kamu tidak sendirian."</p>
        </div>
        <a href="{{ route('onboarding') }}" class="card px-3 py-2 flex items-center gap-2 animate-fade-in" wire:navigate>
            <span class="text-lg">🤲</span>
            <span class="text-xs font-medium" style="color: var(--color-text-secondary)">Perasaanmu?</span>
        </a>
    </div>
    @endsection

    <div class="px-4 pb-4 pt-4">

    {{-- Today's Emotion Stats (if any) --}}
    @if($todayStats->isNotEmpty())
        <div class="card p-4 mb-5 animate-fade-in">
            <h3 class="text-xs font-semibold uppercase tracking-wider mb-3" style="color: var(--color-text-muted)">
                Perasaan Hari Ini
            </h3>
            <div class="flex flex-wrap gap-2">
                @foreach($todayStats as $stat)
                    @if($stat->emotion)
                        <div class="flex items-center gap-1.5 text-sm">
                            <span>{{ $stat->emotion->emoji }}</span>
                            <span class="font-medium" style="color: var(--color-text-secondary)">
                                {{ $stat->emotion->label }}
                            </span>
                            <span class="text-xs px-1.5 py-0.5 rounded-full font-semibold" style="background: {{ $stat->emotion->color }}15; color: {{ $stat->emotion->color }}">
                                {{ $totalToday > 0 ? round(($stat->count / $totalToday) * 100) : 0 }}%
                            </span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    {{-- Emotion Filter Tabs --}}
    <div class="filter-tabs mb-4 -mx-4 px-4 animate-fade-in">
        <button
            wire:click="filterByEmotion(null)"
            class="filter-tab {{ !$emotion ? 'active' : '' }}"
        >
            ✨ Semua
        </button>
        @foreach($emotions as $emo)
            <button
                wire:click="filterByEmotion('{{ $emo->slug }}')"
                class="filter-tab {{ $emotion === $emo->slug ? 'active' : '' }}"
            >
                {{ $emo->emoji }} {{ $emo->label }}
            </button>
        @endforeach
    </div>

    {{-- Stories Feed --}}
    <div class="flex flex-col gap-4">
        @forelse($stories as $story)
            <x-story-card :story="$story" />
        @empty
            <div class="empty-state">
                <span class="emoji">📝</span>
                <p class="title">Belum ada cerita</p>
                <p class="description">Jadilah yang pertama berbagi perasaanmu hari ini</p>
                <a href="{{ route('story.create') }}" class="btn-primary mt-4" wire:navigate>
                    ✍️ Tulis Cerita
                </a>
            </div>
        @endforelse
    </div>

    {{-- Pagination / Infinite Scroll --}}
    @if($stories->hasMorePages())
        <div x-data x-intersect="$wire.loadMore()" class="mt-6 flex justify-center py-4">
            <span class="text-sm font-medium animate-pulse" style="color: var(--color-text-muted)">Memuat cerita lainnya...</span>
        </div>
    @endif
    </div>
</div>
