<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Admin HIMIF',
                'nim' => null,
                'email' => 'admin@himif.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Bendahara HIMIF',
                'nim' => null,
                'email' => 'bendahara@himif.test',
                'password' => Hash::make('password'),
                'role' => 'bendahara',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Pengurus HIMIF',
                'nim' => null,
                'email' => 'pengurus@himif.test',
                'password' => Hash::make('password'),
                'role' => 'pengurus',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Anggota HIMIF',
                'nim' => '20220001',
                'email' => 'anggota@himif.test',
                'password' => Hash::make('password'),
                'role' => 'anggota',
                'status' => 'aktif',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']], 
                $user
            );
        }
    }
}
