<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->name ? trim(strip_tags($this->name)) : null,
            'email' => $this->email ? strtolower(trim( filter_var($this->email, FILTER_SANITIZE_EMAIL) )) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[a-zA-Z0-9\s\.\,\-\']+$/'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()       
                    ->mixedCase()     
                    ->numbers()       
                    ->symbols(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Nama hanya boleh mengandung huruf, angka, spasi, dan tanda baca standar (tanpa karakter tag/kode).',
            'email.unique' => 'Tidak dapat memproses pendaftaran dengan email tersebut.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}