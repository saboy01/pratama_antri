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
                        <img src="data:image/png;base64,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" alt="Logo kesehatan Pratama Antri" class="w-9 h-10 object-contain rounded bg-white p-0.5">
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
