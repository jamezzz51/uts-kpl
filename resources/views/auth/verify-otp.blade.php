@extends('layouts.app')

@section('content')
<div class="w-full max-w-md mx-auto">

    <div class="bg-white border border-zinc-200/80 rounded-2xl p-6 sm:p-8 shadow-sm">
        
        <!-- Header Formulir -->
        <div class="mb-6">
            <div class="w-10 h-10 rounded-xl bg-zinc-100 flex items-center justify-center text-zinc-800 mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">
                Verifikasi Kode OTP
            </h1>
            <p class="text-sm text-zinc-500 mt-1">
                Masukkan 6 digit kode yang telah dikirimkan ke alamat email Anda untuk menyelesaikan proses masuk.
            </p>
        </div>

        <!-- Notifikasi Status -->
        @if (session('status'))
            <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200/70 text-emerald-800 text-sm rounded-xl flex items-start gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="leading-relaxed">{{ session('status') }}</div>
            </div>
        @endif

        <!-- Notifikasi Kesalahan -->
        @if ($errors->any())
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200/70 text-rose-800 text-sm rounded-xl flex items-start gap-2.5">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Formulir Verifikasi OTP -->
        <form method="POST" action="{{ route('2fa.verify.post') }}" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="otp" class="block text-sm font-medium text-zinc-700 mb-2 text-center">
                    Kode Verifikasi
                </label>
                <input
                    id="otp"
                    type="text"
                    name="otp"
                    inputmode="numeric"
                    maxlength="6"
                    required
                    autofocus
                    autocomplete="one-time-code"
                    placeholder="······"
                    class="w-full px-4 py-3 bg-zinc-50 border border-zinc-300 rounded-xl text-center text-2xl tracking-[0.5em] font-mono font-bold text-zinc-900 placeholder:text-zinc-300 focus:bg-white focus:outline-none focus:border-zinc-900 focus:ring-2 focus:ring-zinc-900/10 transition"
                >
                <p class="text-xs text-zinc-400 text-center mt-2">
                    Kode berlaku selama 5 menit. Jaga kerahasiaan kode Anda.
                </p>
            </div>

            <button
                type="submit"
                class="w-full py-2.5 px-4 bg-zinc-900 hover:bg-zinc-800 text-white font-medium text-sm rounded-lg shadow-sm transition duration-150 cursor-pointer flex items-center justify-center gap-2"
            >
                Verifikasi
            </button>
        </form>

        <!-- Aksi Kirim Ulang & Batal -->
        <div class="mt-6 pt-5 border-t border-zinc-100 flex flex-col items-center gap-3 text-sm">
            <div class="flex items-center gap-1.5 text-zinc-500">
                <span>Tidak menerima kode?</span>
                <form method="POST" action="{{ route('2fa.resend') }}" class="inline">
                    @csrf
                    <button type="submit" class="font-medium text-zinc-900 hover:underline cursor-pointer">
                        Kirim ulang kode
                    </button>
                </form>
            </div>
            <a href="{{ route('login') }}" class="text-xs text-zinc-400 hover:text-zinc-600 transition">
                &larr; Batal dan kembali ke halaman masuk
            </a>
        </div>

    </div>

</div>
@endsection
