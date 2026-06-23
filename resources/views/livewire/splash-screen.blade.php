<div class="splash-screen">
    <div class="flex flex-col items-center animate-fade-in-up">
        {{-- Logo --}}
        <div class="mb-3 animate-float">
            <span class="text-6xl">🤝</span>
        </div>
        <h1 class="splash-logo">SalingRasa</h1>
        <p class="splash-tagline">"Kamu tidak sendirian."</p>

        {{-- Loading dots --}}
        <div class="flex gap-1.5 mt-8">
            <span class="w-2 h-2 rounded-full animate-pulse-soft" style="background: var(--color-pink-300); animation-delay: 0s; animation: pulse-soft 1.2s ease-in-out infinite;"></span>
            <span class="w-2 h-2 rounded-full animate-pulse-soft" style="background: var(--color-purple-300); animation-delay: 0.2s; animation: pulse-soft 1.2s ease-in-out infinite 0.2s;"></span>
            <span class="w-2 h-2 rounded-full animate-pulse-soft" style="background: var(--color-blue-300); animation-delay: 0.4s; animation: pulse-soft 1.2s ease-in-out infinite 0.4s;"></span>
        </div>
    </div>

    {{-- Auto-redirect --}}
    <script>
        setTimeout(() => {
            window.location.href = '{{ route("onboarding") }}';
        }, 2500);
    </script>
</div>
