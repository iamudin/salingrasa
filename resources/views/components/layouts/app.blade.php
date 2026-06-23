<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#FFF0F5">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="description" content="SalingRasa — Media sosial berbasis empati. Kamu tidak sendirian.">

    <link rel="manifest" href="/manifest.json">
    <title>{{ $title ?? 'SalingRasa' }} — Kamu tidak sendirian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased">
    <div class="app-shell">
        @hasSection('header')
            <header class="sticky top-0 z-40" style="background: rgba(253, 246, 245, 0.85); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid var(--color-border-light);">
                @yield('header')
            </header>
        @endif

        <main>
            {{ $slot }}
        </main>
    </div>

    @if(!request()->routeIs('splash'))
        <x-bottom-nav />
    @endif

    @livewireScripts

    {{-- PWA Install Prompt --}}
    <div 
        x-data="{ 
            deferredPrompt: null, 
            showInstallPrompt: false,
            init() {
                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    this.deferredPrompt = e;
                    this.showInstallPrompt = true;
                });
                
                window.addEventListener('appinstalled', () => {
                    this.showInstallPrompt = false;
                    this.deferredPrompt = null;
                });
            },
            async installPwa() {
                if (this.deferredPrompt !== null) {
                    this.deferredPrompt.prompt();
                    const { outcome } = await this.deferredPrompt.userChoice;
                    if (outcome === 'accepted') {
                        this.showInstallPrompt = false;
                    }
                    this.deferredPrompt = null;
                }
            }
        }"
        x-show="showInstallPrompt"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-full"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-full"
        style="display: none;"
        class="fixed bottom-20 left-4 right-4 z-50 bg-white rounded-2xl p-4 shadow-[0_-4px_20px_rgba(0,0,0,0.08)] border border-pink-50"
    >
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-pink-50 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                🤲
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-gray-800">Install SalingRasa</h4>
                <p class="text-xs text-gray-500 mt-1 mb-3 leading-snug">
                    Pasang ke layar utama untuk akses lebih cepat, aman, dan nyaman.
                </p>
                <div class="flex items-center gap-2">
                    <button @click="showInstallPrompt = false" class="text-xs font-semibold text-gray-600 px-3 py-2 bg-gray-100 rounded-xl hover:bg-gray-200 flex-1 transition-colors">Nanti</button>
                    <button @click="installPwa()" class="text-xs font-bold text-white px-3 py-2 rounded-xl flex-[1.5] shadow-sm transition-transform active:scale-95" style="background-color: #f43f5e;">Install Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(err => {
                    console.log('SW registration failed: ', err);
                });
            });
        }
    </script>
</body>
</html>
