<div class="px-4 py-5">
    <div class="mb-5 animate-fade-in">
        <h1 class="text-xl font-bold" style="color: var(--color-text-primary)">Notifikasi</h1>
        <p class="text-sm" style="color: var(--color-text-muted)">Pesan dukungan dan reaksi untukmu</p>
    </div>

    @auth
        @if($notifications->isEmpty())
            <div class="empty-state">
                <span class="emoji">🔔</span>
                <p class="title">Belum ada notifikasi</p>
                <p class="description">Notifikasi akan muncul saat seseorang merespon ceritamu</p>
            </div>
        @else
            <div class="flex flex-col gap-3">
                @foreach($notifications as $notification)
                    <a href="{{ route('story.show', $notification->data['story_id'] ?? 0) }}" class="card p-4 block animate-fade-in" style="{{ is_null($notification->read_at) ? 'background-color: var(--color-pink-50); border: 1px solid var(--color-pink-200);' : '' }}" wire:navigate>
                        <div class="flex items-start gap-3">
                            <div class="avatar avatar-sm flex-shrink-0 overflow-hidden">
                                @if(isset($notification->data['is_anonymous']) && $notification->data['is_anonymous'])
                                    <span style="font-size: 0.625rem">👤</span>
                                @elseif(!empty($notification->data['author_avatar']))
                                    <img src="{{ Str::startsWith($notification->data['author_avatar'], ['http://', 'https://']) ? $notification->data['author_avatar'] : asset('storage/' . $notification->data['author_avatar']) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <span>{{ mb_strtoupper(mb_substr($notification->data['author_name'] ?? '?', 0, 1)) }}</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm leading-snug" style="color: var(--color-text-primary)">
                                    <span class="font-semibold">{{ $notification->data['author_name'] ?? 'Seseorang' }}</span> 
                                    @if(isset($notification->data['type']) && $notification->data['type'] === 'reaction')
                                        memberikan reaksi <span class="font-bold">{{ $notification->data['emoji'] ?? '' }} {{ $notification->data['label'] ?? '' }}</span> pada ceritamu.
                                    @else
                                        memberikan dukungan pada ceritamu.
                                    @endif
                                </p>
                                @if(isset($notification->data['type']) && $notification->data['type'] === 'support')
                                    <p class="text-sm mt-1.5 italic" style="color: var(--color-text-secondary)">
                                        "{{ Str::limit($notification->data['content'] ?? '', 100) }}"
                                    </p>
                                @endif
                                <p class="text-xs mt-1.5" style="color: var(--color-text-muted)">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            
            @if(method_exists($notifications, 'hasMorePages') && $notifications->hasMorePages())
                <div x-data x-intersect="$wire.loadMore()" class="mt-6 flex justify-center py-4">
                    <span class="text-sm font-medium animate-pulse" style="color: var(--color-text-muted)">Memuat notifikasi lainnya...</span>
                </div>
            @endif
        @endif
    @else
        <div class="empty-state">
            <span class="emoji">🔒</span>
            <p class="title">Masuk untuk melihat notifikasi</p>
            <p class="description">Notifikasi dukungan akan tersimpan setelah masuk</p>
            <a href="{{ route('login') }}" class="btn-primary mt-4" wire:navigate>
                Masuk
            </a>
        </div>
    @endauth
</div>
