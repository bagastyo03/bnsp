<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun admin
        User::updateOrCreate(
            ['email' => 'admin@ujikom.com'],
            [
                'name'       => 'Administrator',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
                'id_peserta' => null,
            ]
        );

        $this->command->info('✅ Akun Admin dibuat: admin@ujikom.com / admin123');
    }
}
