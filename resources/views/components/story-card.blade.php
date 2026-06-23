@props(['story'])

@php
    $emotion = $story->emotion;
@endphp

<article class="card p-4 animate-fade-in" id="story-{{ $story->id }}">
    {{-- Header: Avatar + Name + Emotion + Time --}}
    <div class="flex items-start gap-3 mb-3">
        <div class="avatar overflow-hidden">
            @if($story->is_anonymous)
                <span>👤</span>
            @elseif($story->user && $story->user->avatar)
                <img src="{{ Str::startsWith($story->user->avatar, ['http://', 'https://']) ? $story->user->avatar : asset('storage/' . $story->user->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
            @else
                <span>{{ $story->user ? mb_strtoupper(mb_substr($story->user->nickname, 0, 1)) : '?' }}</span>
            @endif
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-sm truncate" style="color: var(--color-text-primary)">
                    {{ $story->author_name }}
                </span>
                <span class="text-base leading-none">{{ $emotion->emoji }}</span>
            </div>
            <span class="text-xs" style="color: var(--color-text-muted)">
                {{ $story->created_at->locale('id')->diffForHumans() }}
            </span>
        </div>
        <span class="px-2 py-0.5 rounded-full text-xs font-medium" style="background: {{ $emotion->color }}20; color: {{ $emotion->color }}">
            {{ $emotion->label }}
        </span>
    </div>

    {{-- Content --}}
    <div class="mb-3">
        <p class="text-[0.9375rem] leading-relaxed mb-3" style="color: var(--color-text-primary)">
            {{ Str::limit($story->content, 280) }}
        </p>

        @if($story->image_path)
            <div class="w-full rounded-xl overflow-hidden bg-gray-100 mb-3" style="max-height: 250px;">
                <img src="{{ asset('storage/' . $story->image_path) }}" alt="Foto cerita" class="w-full h-full object-cover">
            </div>
        @endif

        @if(Str::length($story->content) > 280)
            <a href="{{ route('story.show', $story) }}" class="text-sm font-medium mt-1 inline-block" style="color: var(--color-pink-500)" wire:navigate>
                Baca selengkapnya
            </a>
        @endif
    </div>

    {{-- Reactions --}}
    @if($story->reactions->count() > 0)
        <div class="flex flex-wrap gap-1.5 mb-3">
            @foreach($story->reactions->groupBy('emoji')->take(5) as $emoji => $group)
                <span class="reaction-pill active" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                    <span class="emoji">{{ $emoji }}</span>
                    <span>{{ $group->count() }}</span>
                </span>
            @endforeach
        </div>
    @endif

    {{-- Footer: Support count + Read more --}}
    <div class="flex items-center justify-between pt-2" style="border-top: 1px solid var(--color-border-light)">
        <a href="{{ route('story.show', $story) }}" class="flex items-center gap-1.5 text-sm" style="color: var(--color-text-muted)" wire:navigate>
            <span>💬</span>
            <span>{{ $story->support_count }} dukungan</span>
        </a>
        <a href="{{ route('story.show', $story) }}" class="text-sm font-medium" style="color: var(--color-pink-500)" wire:navigate>
            Beri Dukungan
        </a>
    </div>
</article>
