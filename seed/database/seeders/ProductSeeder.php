<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'CTN Coffee Beans',
                'price' => 1200,
                'description' => '深煎りのブレンド豆 200g',
            ],
            [
                'name' => 'CTN Drip Bag Set',
                'price' => 900,
                'description' => '手軽に楽しめるドリップバッグ 10袋',
            ],
            [
                'name' => 'CTN Mug Cup',
                'price' => 1500,
                'description' => '保温性の高いセラミックマグ',
            ],
            [
                'name' => 'CTN T-Shirt',
                'price' => 2400,
                'description' => 'ECサイト定番のロゴTシャツ',
            ],
            [
                'name' => 'CTN Tote Bag',
                'price' => 1800,
                'description' => '毎日使えるキャンバストート',
            ],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
