<?php

namespace Database\Seeders;

use App\Models\Trainer;
use Illuminate\Database\Seeder;

class TrainerSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['كابتن أحمد سمير', '01011111111', 'كمال أجسام وتضخيم', 150, 80],
            ['كابتن منى خالد', '01022222222', 'لياقة وكارديو ويوجا', 130, 70],
            ['كابتن محمود عادل', '01033333333', 'كروس فيت وتنشيف', 160, 90],
        ] as [$name, $phone, $spec, $private, $class]) {
            Trainer::firstOrCreate(['name' => $name], [
                'phone' => $phone, 'specialty' => $spec, 'session_rate' => $private, 'class_rate' => $class, 'active' => true,
            ]);
        }
    }
}
