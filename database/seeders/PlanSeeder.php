<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['حصة يومية', 1, 80, 'دخول ليوم واحد'],
            ['اشتراك شهري', 30, 500, 'استخدام كامل الأجهزة + الحصص الجماعية'],
            ['اشتراك 3 شهور', 90, 1300, 'وفّر 200 جنيه'],
            ['اشتراك 6 شهور', 180, 2400, 'وفّر 600 جنيه'],
            ['اشتراك سنوي', 365, 4200, 'أفضل قيمة'],
        ] as [$name, $days, $price, $desc]) {
            Plan::firstOrCreate(['name' => $name], ['duration_days' => $days, 'price' => $price, 'description' => $desc, 'active' => true]);
        }
    }
}
