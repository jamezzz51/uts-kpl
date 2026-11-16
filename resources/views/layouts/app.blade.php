<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SecureAuth - Portal Akun' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 text-zinc-900 min-h-screen flex flex-col justify-between font-sans antialiased selection:bg-zinc-900 selection:text-white">

    <!-- Header Navigasi -->
    <header class="bg-white border-b border-zinc-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-semibold text-zinc-900 hover:text-zinc-700 transition">
                <div class="w-8 h-8 rounded-lg bg-zinc-900 flex items-center justify-center text-white shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </div>
                <span class="text-base tracking-tight font-medium">SecureAuth</span>
            </a>

            <nav class="flex items-center gap-3 sm:gap-4 text-sm">
                @auth
                    <div class="hidden sm:flex items-center gap-2 text-zinc-600 text-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span>{{ Auth::user()->email }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-zinc-700 bg-white border border-zinc-200 rounded-lg hover:bg-zinc-100 hover:text-zinc-900 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 text-sm font-medium rounded-lg transition {{ request()->routeIs('login') ? 'text-zinc-900 bg-zinc-100' : 'text-zinc-600 hover:text-zinc-900 hover:bg-zinc-50' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-1.5 text-sm font-medium text-white bg-zinc-900 hover:bg-zinc-800 rounded-lg transition shadow-sm">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-grow flex items-center justify-center px-4 py-8 sm:py-12">
        @yield('content')
    </main>

    <!-- Footer Minimalis -->
    <footer class="bg-white border-t border-zinc-200 py-4 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-500">
            <span>&copy; {{ date('Y') }} SecureAuth &bull; Keamanan Perangkat Lunak</span>
            <span>S1 Teknologi Informasi</span>
        </div>
    </footer>

</body>
</html>
