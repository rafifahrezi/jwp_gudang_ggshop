<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Category;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create Mouse category
        $mouseCategory = Category::firstOrCreate(
            ['name' => 'Mouse'],
            ['description' => 'Kategori untuk semua jenis mouse/tikus komputer']
        );
        
        $barangs = [
            // Logitech
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-001',
                'name' => 'Logitech MX Master 3S',
                'price' => '1299000',
                'brand' => 'Logitech',
                'stock' => 15,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-002',
                'name' => 'Logitech G Pro X Superlight 2',
                'price' => '999000',
                'brand' => 'Logitech',
                'stock' => 12,
                'minimum_stock' => 5,
            ],
            // Razer
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-003',
                'name' => 'Razer DeathAdder V3',
                'price' => '899000',
                'brand' => 'Razer',
                'stock' => 18,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-004',
                'name' => 'Razer Viper V3 Pro',
                'price' => '1099000',
                'brand' => 'Razer',
                'stock' => 10,
                'minimum_stock' => 5,
            ],
            // Corsair
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-005',
                'name' => 'Corsair M65 RGB Ultra',
                'price' => '799000',
                'brand' => 'Corsair',
                'stock' => 20,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-006',
                'name' => 'Corsair Sabre RGB Pro',
                'price' => '699000',
                'brand' => 'Corsair',
                'stock' => 16,
                'minimum_stock' => 5,
            ],
            // Steelseries
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-007',
                'name' => 'Steelseries Prime Pro',
                'price' => '899000',
                'brand' => 'Steelseries',
                'stock' => 14,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-008',
                'name' => 'Steelseries Aerox 3 Wireless',
                'price' => '799000',
                'brand' => 'Steelseries',
                'stock' => 11,
                'minimum_stock' => 5,
            ],
            // HyperX
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-009',
                'name' => 'HyperX Pulsefire Haste 2',
                'price' => '699000',
                'brand' => 'HyperX',
                'stock' => 19,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-010',
                'name' => 'HyperX Cloud Mouse',
                'price' => '599000',
                'brand' => 'HyperX',
                'stock' => 13,
                'minimum_stock' => 5,
            ],
            // Glorious
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-011',
                'name' => 'Glorious Model O 2',
                'price' => '599000',
                'brand' => 'Glorious',
                'stock' => 22,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-012',
                'name' => 'Glorious Model O 2 Mini',
                'price' => '549000',
                'brand' => 'Glorious',
                'stock' => 17,
                'minimum_stock' => 5,
            ],
            // Pulsar
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-013',
                'name' => 'Pulsar X2 Wireless',
                'price' => '749000',
                'brand' => 'Pulsar',
                'stock' => 9,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-014',
                'name' => 'Pulsar XLite Wireless',
                'price' => '699000',
                'brand' => 'Pulsar',
                'stock' => 8,
                'minimum_stock' => 5,
            ],
            // Lamzu
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-015',
                'name' => 'Lamzu Maya Wireless',
                'price' => '649000',
                'brand' => 'Lamzu',
                'stock' => 6,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-016',
                'name' => 'Lamzu Atlantis Wireless',
                'price' => '699000',
                'brand' => 'Lamzu',
                'stock' => 7,
                'minimum_stock' => 5,
            ],
            // MCHOSE
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-017',
                'name' => 'MCHOSE A7 Wireless',
                'price' => '399000',
                'brand' => 'MCHOSE',
                'stock' => 25,
                'minimum_stock' => 5,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-019',
                'name' => 'Fantech UX3 Pro Wireless',
                'price' => '299000',
                'brand' => 'Fantech',
                'stock' => 35,
                'minimum_stock' => 10,
            ],
            [
                'category_id' => $mouseCategory->id,
                'code' => 'MOU-020',
                'name' => 'Fantech GX7 RGB Gaming',
                'price' => '249000',
                'brand' => 'Fantech',
                'stock' => 40,
                'minimum_stock' => 10,
            ],
        ];

        foreach ($barangs as $barang) {
            Barang::create($barang);
        }
    }
}
