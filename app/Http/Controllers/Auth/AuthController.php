<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\OtpVerificationMail;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'email_attempted' => $user->email,
            'event_type' => 'REGISTER_SUCCESS',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => 'Registrasi pengguna baru berhasil.',
        ]);

        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil! Silakan login menggunakan akun Anda.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Tahap 1 Login: Verifikasi Kredensial lalu Kirim Email OTP (2FA)
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Ambil user yang lolos verifikasi password, lalu logout sementara sebelum 2FA lulus
        $user = Auth::user();
        $remember = $request->boolean('remember');
        Auth::logout();

        $request->session()->regenerate();
        $request->session()->put('2fa:user:id', $user->id);
        $request->session()->put('2fa:remember', $remember);

        $this->generateAndSendOtp($user, $request);

        return redirect()->route('2fa.verify')
            ->with('status', 'Kode OTP 6 digit telah dikirim ke email Anda (cek Mailpit / storage/logs/laravel.log).');
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    /**
     * Tahap 2 Login: Verifikasi Kode Email OTP & Regenerasi Sesi Final
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        if (! $userId) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi 2FA telah kedaluwarsa.']);
        }

        $throttleKey = 'otp-verify:' . $userId . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors(['otp' => "Terlalu banyak percobaan OTP gagal. Coba lagi dalam {$seconds} detik."]);
        }

        $user = User::findOrFail($userId);
        $cachedHashedOtp = Cache::get('2fa_otp_' . $user->id);

        if (! $cachedHashedOtp || ! Hash::check($request->input('otp'), $cachedHashedOtp)) {
            RateLimiter::hit($throttleKey, 60);

            AuditLog::create([
                'user_id' => $user->id,
                'email_attempted' => $user->email,
                'event_type' => 'OTP_FAILED',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'description' => 'Verifikasi Email OTP gagal atau kedaluwarsa.',
            ]);

            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        // OTP Valid: Hapus OTP dari cache (Single-use) & selesaikan login
        Cache::forget('2fa_otp_' . $user->id);
        RateLimiter::clear($throttleKey);

        $remember = $request->session()->pull('2fa:remember', false);
        $request->session()->forget('2fa:user:id');

        Auth::login($user, $remember);

        // Bab 2.C: Wajib Session Regeneration setelah otentikasi penuh berhasil
        $request->session()->regenerate();

        AuditLog::create([
            'user_id' => $user->id,
            'email_attempted' => $user->email,
            'event_type' => 'LOGIN_SUCCESS',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => 'Pengguna berhasil login dengan verifikasi 2FA Email OTP.',
        ]);

        // Bab 2.D: Audit Trail Logging ke file terstruktur/terenkripsi
        Log::channel('security')->info(json_encode([
            'timestamp'  => now()->toIso8601String(),
            'event'      => 'LOGIN_SUCCESS',
            'user_id'    => $user->id,
            'email'      => Crypt::encryptString($user->email),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ], JSON_UNESCAPED_SLASHES));

        return redirect()->intended(route('dashboard'));
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('2fa:user:id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);
        $this->generateAndSendOtp($user, $request);

        return back()->with('status', 'Kode OTP baru telah dikirim ulang.');
    }

    private function generateAndSendOtp(User $user, Request $request): void
    {
        // Gunakan random_int() (CSPRNG) bukan rand()
        $otp = (string) random_int(100000, 999999);

        // Simpan hash OTP di cache selama 5 menit (300 detik)
        Cache::put('2fa_otp_' . $user->id, Hash::make($otp), now()->addMinutes(5));

        Mail::to($user->email)->send(new OtpVerificationMail($otp, $user->name));

        AuditLog::create([
            'user_id' => $user->id,
            'email_attempted' => $user->email,
            'event_type' => 'OTP_SENT',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => 'Kode OTP 2FA dikirim ke email pengguna.',
        ]);
    }

    public function dashboard(): View
    {
        $recentLogs = AuditLog::where('user_id', Auth::id())
            ->orWhere('email_attempted', Auth::user()->email)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact('recentLogs'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            AuditLog::create([
                'user_id' => $user->id,
                'email_attempted' => $user->email,
                'event_type' => 'LOGOUT',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'description' => 'Pengguna melakukan logout.',
            ]);

            // Bab 2.D: Audit Trail Logging untuk event Logout
            Log::channel('security')->info(json_encode([
                'timestamp'  => now()->toIso8601String(),
                'event'      => 'LOGOUT',
                'user_id'    => $user->id,
                'email'      => Crypt::encryptString($user->email),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ], JSON_UNESCAPED_SLASHES));
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Anda telah keluar dengan aman.');
    }
}