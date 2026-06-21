<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Beras
            ['sku' => 'BRS001', 'name' => 'Beras Ramos 5kg',        'category' => 'Beras',      'brand' => 'Ramos',         'buy_price' => 75000,  'unit' => 'pack'],
            ['sku' => 'BRS002', 'name' => 'Beras Pandan Wangi 5kg', 'category' => 'Beras',      'brand' => 'Cap Ayam',      'buy_price' => 80000,  'unit' => 'pack'],
            ['sku' => 'BRS003', 'name' => 'Beras IR64 10kg',         'category' => 'Beras',      'brand' => 'Rojolele',      'buy_price' => 130000, 'unit' => 'pack'],

            // Gula
            ['sku' => 'GLA001', 'name' => 'Gula Pasir 1kg',          'category' => 'Gula',       'brand' => 'Gulaku',        'buy_price' => 18000,  'unit' => 'pack'],
            ['sku' => 'GLA002', 'name' => 'Gula Merah 250g',         'category' => 'Gula',       'brand' => 'Lokal',         'buy_price' => 8000,   'unit' => 'pack'],
            ['sku' => 'GLA003', 'name' => 'Gula Pasir 5kg',          'category' => 'Gula',       'brand' => 'Gulaku',        'buy_price' => 85000,  'unit' => 'pack'],

            // Minyak
            ['sku' => 'MYK001', 'name' => 'Minyak Goreng 1L',        'category' => 'Minyak',     'brand' => 'Bimoli',        'buy_price' => 22000,  'unit' => 'botol'],
            ['sku' => 'MYK002', 'name' => 'Minyak Goreng 2L',        'category' => 'Minyak',     'brand' => 'Bimoli',        'buy_price' => 42000,  'unit' => 'botol'],
            ['sku' => 'MYK003', 'name' => 'Minyak Goreng 5L',        'category' => 'Minyak',     'brand' => 'Tropical',      'buy_price' => 95000,  'unit' => 'jerigen'],

            // Tepung
            ['sku' => 'TPG001', 'name' => 'Tepung Terigu 1kg',       'category' => 'Tepung',     'brand' => 'Segitiga Biru', 'buy_price' => 13000,  'unit' => 'pack'],
            ['sku' => 'TPG002', 'name' => 'Tepung Beras 500g',       'category' => 'Tepung',     'brand' => 'Rose Brand',    'buy_price' => 9000,   'unit' => 'pack'],
            ['sku' => 'TPG003', 'name' => 'Tepung Tapioka 500g',     'category' => 'Tepung',     'brand' => 'Cap Pak Tani',  'buy_price' => 8000,   'unit' => 'pack'],

            // Mie
            ['sku' => 'MIE001', 'name' => 'Mie Instan Goreng',       'category' => 'Mie',        'brand' => 'Indomie',       'buy_price' => 3500,   'unit' => 'pcs'],
            ['sku' => 'MIE002', 'name' => 'Mie Instan Kuah',         'category' => 'Mie',        'brand' => 'Indomie',       'buy_price' => 3500,   'unit' => 'pcs'],
            ['sku' => 'MIE003', 'name' => 'Bihun 200g',              'category' => 'Mie',        'brand' => 'Rose Brand',    'buy_price' => 7000,   'unit' => 'pack'],

            // Telur
            ['sku' => 'TLR001', 'name' => 'Telur Ayam 1kg',          'category' => 'Telur',      'brand' => 'Lokal',         'buy_price' => 28000,  'unit' => 'kg'],
            ['sku' => 'TLR002', 'name' => 'Telur Ayam 1 Papan',      'category' => 'Telur',      'brand' => 'Lokal',         'buy_price' => 55000,  'unit' => 'papan'],

            // Bumbu
            ['sku' => 'GRM001', 'name' => 'Garam Halus 250g',        'category' => 'Bumbu',      'brand' => 'Refina',        'buy_price' => 4000,   'unit' => 'pack'],
            ['sku' => 'BMB001', 'name' => 'Kecap Manis 135ml',       'category' => 'Bumbu',      'brand' => 'Bango',         'buy_price' => 9000,   'unit' => 'botol'],
            ['sku' => 'BMB002', 'name' => 'Saos Tomat 140ml',        'category' => 'Bumbu',      'brand' => 'ABC',           'buy_price' => 8000,   'unit' => 'botol'],
            ['sku' => 'BMB003', 'name' => 'Royco Ayam 460g',         'category' => 'Bumbu',      'brand' => 'Royco',         'buy_price' => 22000,  'unit' => 'pack'],

            // Minuman
            ['sku' => 'MNM001', 'name' => 'Air Mineral 600ml',       'category' => 'Minuman',    'brand' => 'Aqua',          'buy_price' => 4000,   'unit' => 'botol'],
            ['sku' => 'MNM002', 'name' => 'Air Mineral 1500ml',      'category' => 'Minuman',    'brand' => 'Aqua',          'buy_price' => 6000,   'unit' => 'botol'],
            ['sku' => 'MNM003', 'name' => 'Teh Celup 25pcs',         'category' => 'Minuman',    'brand' => 'Sosro',         'buy_price' => 12000,  'unit' => 'pack'],
            ['sku' => 'MNM004', 'name' => 'Kopi Sachet',             'category' => 'Minuman',    'brand' => 'Kapal Api',     'buy_price' => 2000,   'unit' => 'pcs'],

            // Kebersihan
            ['sku' => 'SBN001', 'name' => 'Sabun Mandi 75g',         'category' => 'Kebersihan', 'brand' => 'Lifebuoy',      'buy_price' => 5000,   'unit' => 'pcs'],
            ['sku' => 'SBN002', 'name' => 'Sabun Cuci Piring 750ml', 'category' => 'Kebersihan', 'brand' => 'Sunlight',      'buy_price' => 18000,  'unit' => 'botol'],
            ['sku' => 'SBN003', 'name' => 'Deterjen Bubuk 1kg',      'category' => 'Kebersihan', 'brand' => 'Rinso',         'buy_price' => 22000,  'unit' => 'pack'],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'sell_price' => (int) round($product['buy_price'] * 1.10),
                'is_active'  => true,
            ]));
        }
    }
}
