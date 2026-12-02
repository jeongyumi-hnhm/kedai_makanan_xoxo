<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin & Kasir (idempoten, aman dijalankan ulang)
        User::updateOrCreate(
            ['email' => 'admin@xoxo.com'],
            [
                'name'     => 'Admin Kedai',
                'password' => Hash::make('adminxoxo18'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@xoxo.com'],
            [
                'name'     => 'Kasir Kedai',
                'password' => Hash::make('kasirxoxo26'),
                'role'     => 'kasir',
            ]
        );

        // Kategori & Menu Awal (hanya diisi jika belum ada data)
        if (Category::count() === 0 && Menu::count() === 0) {
            $makanan = Category::firstOrCreate(
                ['slug' => 'makanan-utama'],
                ['name' => 'Makanan Utama']
            );
            Category::firstOrCreate(
                ['slug' => 'minuman'],
                ['name' => 'Minuman']
            );
            Category::firstOrCreate(
                ['slug' => 'cemilan'],
                ['name' => 'Cemilan']
            );

            $menus = [
                [
                    'category_id'  => $makanan->id,
                    'name'         => 'Ayam Geprek XOXO',
                    'price'        => 18000,
                    'image'        => 'images/Ayam-Geprek.jpeg',
                    'description'  => 'Ayam krispi renyah digeprek dengan sambal bawang pedas nampol.',
                    'is_available' => true,
                ],
                [
                    'category_id'  => $makanan->id,
                    'name'         => 'Ayam Sambal Matah',
                    'price'        => 20000,
                    'image'        => 'images/Ayam-Sambal.jpeg',
                    'description'  => 'Ayam goreng empuk dengan lumuran sambal matah rempah bali yang segar.',
                    'is_available' => true,
                ],
                [
                    'category_id'  => $makanan->id,
                    'name'         => 'Ayam Penyet Spesial',
                    'price'        => 19000,
                    'image'        => 'images/Ayam-Penyet.jpeg',
                    'description'  => 'Ayam bumbu kuning gurih dipenyet dengan sambal terasi khas XOXO.',
                    'is_available' => true,
                ],
                [
                    'category_id'  => $makanan->id,
                    'name'         => 'Ayam Kocak Crispy',
                    'price'        => 18000,
                    'image'        => 'images/Ayam-Kocak.jpeg',
                    'description'  => 'Potongan ayam gurih renyah dengan saus khas racikan kedai.',
                    'is_available' => true,
                ],
            ];

            foreach ($menus as $menu) {
                Menu::firstOrCreate(['name' => $menu['name']], $menu);
            }
        }

        // Meja Awal (Meja 01 - 05, hanya diisi jika belum ada meja)
        if (Table::count() === 0) {
            for ($i = 1; $i <= 5; $i++) {
                $tableNo = sprintf('%02d', $i);
                Table::firstOrCreate(
                    ['table_number' => $tableNo],
                    [
                        'qr_token' => Str::random(32),
                        'status'   => 'kosong',
                    ]
                );
            }
        }
    }
}
