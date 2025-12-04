<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('1234'),
                'nama' => 'Admin'
            ],
        ]);

        DB::table('konfigurasis')->insert([
            [
                'Judul' => 'admin',
                'foto' => 'admin',
                'deskripsi' => 'Admin',
                'slogan' => 'Admin',
                'instagram' => 'Admin',
                'tiktok' => 'Admin',
                'whatsapp' => 'Admin'
            ],
        ]);
    }
}
