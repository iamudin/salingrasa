<div class="px-4 py-5">
    <div class="mb-5 animate-fade-in">
        <h1 class="text-xl font-bold" style="color: var(--color-text-primary)">Dukungan</h1>
        <p class="text-sm" style="color: var(--color-text-muted)">Cerita yang telah kamu dukung</p>
    </div>

    @auth
        <div class="flex flex-col gap-4">
            @forelse($stories as $story)
                <x-story-card :story="$story" />
            @empty
                <div class="empty-state">
                    <span class="emoji">❤️</span>
                    <p class="title">Belum ada dukungan</p>
                    <p class="description">Baca cerita orang lain dan berikan kata-kata yang menguatkan</p>
                    <a href="{{ route('home') }}" class="btn-primary mt-4" wire:navigate>
                        Lihat Beranda
                    </a>
                </div>
            @endforelse
        </div>
    @else
        <div class="empty-state">
            <span class="emoji">🔒</span>
            <p class="title">Masuk untuk melihat dukunganmu</p>
            <p class="description">Riwayat dukunganmu akan tersimpan setelah masuk</p>
            <a href="{{ route('login') }}" class="btn-primary mt-4" wire:navigate>
                Masuk
            </a>
        </div>
    @endauth
</div>
