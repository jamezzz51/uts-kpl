<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Pengujian Utama
        $user = User::create([
            'name' => 'Akun Test',
            'email' => 'test@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Password123!'),
        ]);

        // 2. Buat Data Awal Audit Log untuk Pengujian
        AuditLog::create([
            'user_id' => $user->id,
            'email_attempted' => $user->email,
            'event_type' => 'SEEDER_INIT',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Laravel Seeder CLI',
            'description' => 'Uji lewat databaseseeder.',
        ]);
    }
}