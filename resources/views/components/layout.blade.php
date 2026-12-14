<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="reverb-key" content="{{ config('broadcasting.connections.reverb.key') }}">

    <title>{{ $title ?? 'Pratama Antri' }} - Sistem Manajemen Antrian</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Alpine.js -->
    <!-- QR Code Library -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#059669">
<meta name="apple-mobile-web-app-capable" content="yes">
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen transition-colors duration-300">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <img src="data:image/png;base64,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" alt="Logo Kementerian Kesehatan Republik Indonesia" class="w-9 h-10 object-contain rounded bg-white p-0.5">
                        <span class="text-xl font-semibold text-slate-900 dark:text-white">Pratama Antri</span>
                    </a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="{{ route('locations.index') }}" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 text-sm font-medium">
                        {{ __('Lokasi') }}
                    </a>
                    <a href="{{ route('tickets.check') }}" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 text-sm font-medium">
                        {{ __('Cek Status Tiket') }}
                    </a>
                    <a href="{{ route('bookings.check') }}" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 text-sm font-medium">
                        {{ __('Reservasi') }}
                    </a>
 
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 text-sm font-medium">
                                Admin
                            </a>
                        @endif
                        @if(auth()->user()->isOperator())
                            <a href="{{ route('operator.dashboard') }}" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 text-sm font-medium">
                                Operator
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white px-3 py-2 text-sm font-medium">
                                {{ __('Keluar') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                            {{ __('Masuk') }}
                        </a>
                    @endauth

                    <!-- Language Switcher -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-1 p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors text-sm font-semibold uppercase">
                            🌐 {{ App::getLocale() }}
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-28 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg py-1 z-50">
                            <a href="{{ route('lang.switch', 'id') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 font-medium">
                                🇮🇩 Indonesia
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 font-medium">
                                🇺🇸 English
                            </a>
                        </div>
                    </div>
 
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors" title="Toggle Dark Mode">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        </div>
    @endif
    @if(session('info'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-800 dark:text-blue-300 px-4 py-3 rounded-lg">
                {{ session('info') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <p class="text-center text-slate-500 dark:text-slate-400 text-sm">
                &copy; {{ date('Y') }} Pratama Antri - Sistem Manajemen Antrian
            </p>
        </div>
    </footer>

    <!-- Notification Sound Helper -->
    <script>
        window.playNotificationSound = function() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                oscillator.frequency.setValueAtTime(880, audioCtx.currentTime);
                oscillator.frequency.setValueAtTime(1320, audioCtx.currentTime + 0.1);
                oscillator.frequency.setValueAtTime(880, audioCtx.currentTime + 0.2);
                gainNode.gain.setValueAtTime(0.3, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);
                oscillator.start(audioCtx.currentTime);
                oscillator.stop(audioCtx.currentTime + 0.5);
            } catch (e) {
                console.log('Audio notification not supported');
            }
        };
    </script>

    @stack('scripts')

    <!-- Start Alpine after page components are registered -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('{{ asset('service-worker.js') }}');
}
</script>
</body>
</html>
