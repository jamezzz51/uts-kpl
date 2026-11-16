<?php

namespace App\Http\Requests\Auth;

use App\Models\AuditLog;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->email ? strtolower(trim(filter_var($this->email, FILTER_SANITIZE_EMAIL))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey(), 60);

            AuditLog::create([
                'user_id' => null,
                'email_attempted' => $this->input('email'),
                'event_type' => 'LOGIN_FAILED',
                'ip_address' => $this->ip(),
                'user_agent' => $this->userAgent(),
                'description' => 'Percobaan login gagal.',
            ]);

            // Bab 2.D: Audit Trail Logging untuk event Login Gagal
            Log::channel('security')->info(json_encode([
                'timestamp'  => now()->toIso8601String(),
                'event'      => 'LOGIN_FAILED',
                'user_id'    => null,
                'email'      => Crypt::encryptString((string) $this->input('email')),
                'ip_address' => $this->ip(),
                'user_agent' => $this->userAgent(),
            ], JSON_UNESCAPED_SLASHES));

            throw ValidationException::withMessages([
                'email' => 'Kredensial yang Anda masukkan salah.',
            ]);
        }

        // Bersihkan hitungan throttle jika login berhasil
        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        AuditLog::create([
            'user_id' => null,
            'email_attempted' => $this->input('email'),
            'event_type' => 'BRUTE_FORCE_BLOCKED',
            'ip_address' => $this->ip(),
            'user_agent' => $this->userAgent(),
            'description' => 'Percobaan login diblokir karena melebihi batas 5x/menit.',
        ]);

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.",
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}