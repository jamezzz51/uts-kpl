@extends('layouts.app')

@section('content')
<div class="w-full max-w-5xl mx-auto space-y-6 sm:space-y-8">

    <!-- Header Sapaan & Status Sesi -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-zinc-200">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-900">
                Halo, {{ Auth::user()->name }}
            </h1>
            <p class="text-sm text-zinc-500 mt-1">
                Selamat datang kembali. Akun Anda saat ini aktif dan terlindungi.
            </p>
        </div>
    </div>

    <!-- Ringkasan Keamanan Akun (3 Kartu) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <!-- Kartu 1: Status Sesi -->
        <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-zinc-500 text-xs mb-2">
                    <span class="font-medium">Status Sesi</span>
                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>
                <div class="font-mono text-xs font-semibold text-zinc-900 break-all" title="{{ session()->getId() }}">
                    {{ strlen(session()->getId()) > 20 ? substr(session()->getId(), 0, 10) . '...' . substr(session()->getId(), -8) : session()->getId() }}
                </div>
            </div>
            <div class="text-[11px] text-zinc-400 mt-3 pt-2.5 border-t border-zinc-100 flex items-center justify-between">
                <span>Regenerasi otomatis</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] bg-zinc-100 text-zinc-600 font-medium">Aktif</span>
            </div>
        </div>

        <!-- Kartu 2: Enkripsi Password -->
        <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-zinc-500 text-xs mb-2">
                    <span class="font-medium">Metode Enkripsi</span>
                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="font-mono text-xs font-semibold text-zinc-900">
                    Argon2id
                </div>
            </div>
            <div class="text-[11px] text-zinc-400 mt-3 pt-2.5 border-t border-zinc-100">
                Standar pengamanan memori tinggi
            </div>
        </div>

        <!-- Kartu 3: Alamat IP -->
        <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between text-zinc-500 text-xs mb-2">
                    <span class="font-medium">Alamat IP Saat Ini</span>
                    <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="2" y1="12" x2="22" y2="12"/>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                    </svg>
                </div>
                <div class="font-mono text-xs font-semibold text-zinc-900">
                    {{ request()->ip() }}
                </div>
            </div>
            <div class="text-[11px] text-zinc-400 mt-3 pt-2.5 border-t border-zinc-100 flex items-center justify-between">
                <span>{{ request()->secure() ? 'Koneksi Aman' : 'Koneksi Lokal' }}</span>
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] {{ request()->secure() ? 'bg-emerald-50 text-emerald-700 font-medium' : 'bg-zinc-100 text-zinc-600' }}">
                    {{ request()->secure() ? 'HTTPS' : 'HTTP' }}
                </span>
            </div>
        </div>

    </div>

    <!-- Tabel Riwayat Aktivitas Login (Audit Log) -->
    <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-sm">
        <div class="p-5 sm:px-6 sm:py-5 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-zinc-900">Riwayat Aktivitas Login</h2>
                <p class="text-xs text-zinc-500 mt-0.5">Catatan jejak aktivitas otentikasi dan keamanan akun Anda.</p>
            </div>
            <span class="text-xs font-medium text-zinc-500 bg-zinc-100 px-2.5 py-1 rounded-md self-start sm:self-auto">
                10 Aktivitas Terakhir
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-zinc-50/75 border-b border-zinc-200 text-xs font-medium text-zinc-500">
                        <th class="py-3 px-5 sm:px-6">Waktu</th>
                        <th class="py-3 px-4">Status / Aktivitas</th>
                        <th class="py-3 px-4">Akun Terkait</th>
                        <th class="py-3 px-4">Alamat IP</th>
                        <th class="py-3 px-5 sm:px-6">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 text-xs sm:text-sm">
                    @forelse ($recentLogs as $log)
                        <tr class="hover:bg-zinc-50/60 transition-colors">
                            <td class="py-3.5 px-5 sm:px-6 font-mono text-xs text-zinc-500 whitespace-nowrap">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if (in_array($log->event_type, ['LOGIN_SUCCESS', 'REGISTER_SUCCESS', 'OTP_SENT']))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $log->event_type === 'LOGIN_SUCCESS' ? 'Login Berhasil' : ($log->event_type === 'REGISTER_SUCCESS' ? 'Registrasi Berhasil' : 'OTP Terkirim') }}
                                    </span>
                                @elseif (in_array($log->event_type, ['LOGIN_FAILED', 'OTP_FAILED', 'BRUTE_FORCE_BLOCKED']))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200/80">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        {{ $log->event_type === 'LOGIN_FAILED' ? 'Login Gagal' : ($log->event_type === 'OTP_FAILED' ? 'OTP Gagal' : 'Akses Diblokir') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-zinc-100 text-zinc-700 border border-zinc-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span>
                                        {{ $log->event_type === 'LOGOUT' ? 'Keluar' : $log->event_type }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-zinc-700 text-xs font-mono">
                                {{ $log->email_attempted ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-zinc-600 font-mono text-xs whitespace-nowrap">
                                {{ $log->ip_address }}
                            </td>
                            <td class="py-3.5 px-5 sm:px-6 text-zinc-600 text-xs">
                                {{ $log->description }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-zinc-400 text-sm">
                                <svg class="w-8 h-8 mx-auto mb-2 text-zinc-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Belum ada riwayat aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
