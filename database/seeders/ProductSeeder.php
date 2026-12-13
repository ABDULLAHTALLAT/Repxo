<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['واي بروتين 2 كجم', 'WHEY-2K', 'مكملات', 1650, 1300, 12],
            ['كرياتين 300 جم', 'CRE-300', 'مكملات', 650, 480, 20],
            ['مشروب طاقة', 'EN-DRINK', 'مشروبات', 35, 22, 60],
            ['زجاجة مياه', 'WATER', 'مشروبات', 10, 5, 100],
            ['قفازات تمرين', 'GLOVES', 'إكسسوارات', 180, 110, 15],
            ['شيكر بروتين', 'SHAKER', 'إكسسوارات', 90, 50, 3],
        ] as [$name, $sku, $cat, $price, $cost, $stock]) {
            Product::firstOrCreate(['sku' => $sku], ['name' => $name, 'category' => $cat, 'price' => $price, 'cost' => $cost, 'stock' => $stock, 'active' => true]);
        }
    }
}
