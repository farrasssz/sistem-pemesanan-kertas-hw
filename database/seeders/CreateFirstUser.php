<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder lama tidak dipakai lagi. Data awal dikelola oleh DatabaseSeeder.
 */
class CreateFirstUser extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokertas.test'],
            [
                'nama' => 'Admin HW Kertas',
                'password' => Hash::make('password'),
                'no_wa' => '6281111111111',
                'role' => 'pengelola',
                'boleh_teken' => false,
            ]
        );
    }
}
