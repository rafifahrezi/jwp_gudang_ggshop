<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'id' => '01',
                'name' => 'Mouse',
                'description' => 'Barang-barang mouse',
                'created_at' => '2026-06-05 13:37:00',
                'updated_at' => '2026-06-05 13:37:00',
            ],
            [
                'id' => '02',
                'name' => 'Keyboard',
                'description' => 'Barang-barang Keyboard mengetik ersedia versi mekanik dan membran untuk kenyamanan berbeda',
                'created_at' => '2026-06-05 13:37:00',
                'updated_at' => '2026-06-05 13:37:00',
            ],
            [
                'id' => '03',
                'name' => 'Mousepad Deskmat',
                'description' => 'Alas mouse luas yang melindungi meja dan meningkatkan presisi mouse sekaligus menambah estetika meja kerja',
                'created_at' => '2026-06-05 13:37:00',
                'updated_at' => '2026-06-05 13:37:00',
            ],
            [
                'id' => '04',
                'name' => 'Gamepad',
                'description' => 'Kontroler tangan untuk bermain game di PC atau konsol, dengan tombol dan stik untuk pengalaman bermain yang responsif.',
                'created_at' => '2026-06-05 13:37:00',
                'updated_at' => '2026-06-05 13:37:00',
            ],
            [
                'id' => '05',
                'name' => 'Chair & Desk',
                'description' => 'Kursi ergonomis dan meja kerja yang mendukung postur, kenyamanan, serta produktivitas',
                'created_at' => '2026-06-05 13:37:00',
                'updated_at' => '2026-06-05 13:37:00',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
