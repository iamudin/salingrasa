@php
    $currentRoute = request()->route()?->getName();
@endphp

<nav class="bottom-nav">
    <div class="bottom-nav-inner">
        {{-- Beranda --}}
        <a href="{{ route('home') }}" class="nav-item {{ $currentRoute === 'home' ? 'active' : '' }}" wire:navigate>
            <span class="nav-icon">🏠</span>
            <span class="nav-label">Beranda</span>
        </a>

        {{-- Dukungan --}}
        <a href="{{ route('support') }}" class="nav-item {{ $currentRoute === 'support' ? 'active' : '' }}" wire:navigate>
            <span class="nav-icon">❤️</span>
            <span class="nav-label">Dukungan</span>
        </a>

        {{-- Create (center button) --}}
        <a href="{{ route('story.create') }}" class="nav-create" wire:navigate>
            <span>＋</span>
        </a>

        {{-- Notifikasi --}}
        <a href="{{ route('notifications') }}" class="nav-item {{ $currentRoute === 'notifications' ? 'active' : '' }}" wire:navigate>
            <span class="nav-icon">🔔</span>
            <span class="nav-label">Notifikasi</span>
        </a>

        {{-- Profil --}}
        <a href="{{ route('profile') }}" class="nav-item {{ $currentRoute === 'profile' ? 'active' : '' }}" wire:navigate>
            <span class="nav-icon">👤</span>
            <span class="nav-label">Profil</span>
        </a>
    </div>
</nav>
