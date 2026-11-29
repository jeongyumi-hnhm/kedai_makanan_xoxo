<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Category;
use App\Models\Table;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin & Kasir
        User::updateOrCreate([
            'name' => 'Admin Kedai',
            'email' => 'admin@xoxo.com',
            'password' => Hash::make('adminxoxo18'),
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'name' => 'Kasir Kedai',
            'email' => 'kasir@xoxo.com',
            'password' => Hash::make('kasirxoxo26'),
            'role' => 'kasir',
        ]);

        // Kategori Menu Awal
        Category::create(['name' => 'Makanan Utama', 'slug' => 'makanan-utama']);
        Category::create(['name' => 'Minuman', 'slug' => 'minuman']);
        Category::create(['name' => 'Cemilan', 'slug' => 'cemilan']);


    \App\Models\Menu::insert([
    [
        'name' => 'Ayam Geprek XOXO',
        'price' => 18000,
        'category' => 'makanan',
        'image' => 'Ayam-Geprek.jpeg',
        'description' => 'Ayam krispi renyah digeprek dengan sambal bawang pedas nampol.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Ayam Sambal Matah',
        'price' => 20000,
        'category' => 'makanan',
        'image' => 'Ayam-Sambal.jpeg',
        'description' => 'Ayam goreng empuk dengan lumuran sambal matah rempah bali yang segar.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Ayam Penyet Spesial',
        'price' => 19000,
        'category' => 'makanan',
        'image' => 'Ayam-Penyet.jpeg',
        'description' => 'Ayam bumbu kuning gurih dipenyet dengan sambal terasi khas XOXO.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'name' => 'Ayam Kocak Crispy',
        'price' => 18000,
        'category' => 'makanan',
        'image' => 'Ayam-Kocak.jpeg',
        'description' => 'Potongan ayam gurih renyah dengan saus khas racikan kedai.',
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);

        // Meja Awal (Contoh Meja 01 - 05)
        for ($i = 1; $i <= 5; $i++) {
            Table::create([
                'table_number' => sprintf('%02d', $i),
                'qr_token' => Str::random(32),
                'status' => 'kosong',
            ]);
        }
    }
}