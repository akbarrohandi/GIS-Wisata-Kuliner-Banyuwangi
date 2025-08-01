<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel users.
     */
    public function run(): void
    {
        // Cek apakah user admin sudah ada
        $adminEmail = 'admin@gmail.com';

        if (!User::where('email', $adminEmail)->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => $adminEmail,
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'), // Pastikan ini cocok dengan login Anda
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->command->info('✅ Admin user berhasil dibuat.');
        } else {
            $this->command->info('ℹ️ Admin user sudah ada, tidak dibuat ulang.');
        }
    }
}
