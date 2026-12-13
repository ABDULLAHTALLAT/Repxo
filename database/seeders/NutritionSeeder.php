<?php

namespace Database\Seeders;

use App\Models\BodyAssessment;
use App\Models\DietPlan;
use App\Models\Member;
use App\Models\Nutritionist;
use App\Services\BodyAnalyzer;
use Illuminate\Database\Seeder;

class NutritionSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [];
        foreach ([
            ['منى الشريف', '01044444444', 'تغذية علاجية ورياضية', 'ماجستير التغذية العلاجية، خبرة 8 سنوات في برامج خسارة الدهون وبناء العضلات.'],
            ['أحمد فتحي', '01055555555', 'تغذية الرياضيين', 'أخصائي تغذية رياضية للاعبي كمال الأجسام والكروس فيت.'],
        ] as [$name, $phone, $spec, $bio]) {
            $docs[] = Nutritionist::firstOrCreate(['name' => $name], ['phone' => $phone, 'specialty' => $spec, 'bio' => $bio, 'active' => true]);
        }

        if (BodyAssessment::exists() || ! Member::exists()) {
            return;
        }

        $rows = [
            ['01000000001', ['height_cm' => 178, 'weight_kg' => 82, 'neck' => 38, 'shoulders' => 47, 'chest' => 102, 'waist' => 88, 'hip' => 99, 'arm' => 34.5, 'forearm' => 29, 'thigh' => 57, 'calf' => 37, 'wrist' => 17, 'goal' => 'muscle_gain', 'experience' => 'intermediate', 'days_per_week' => 4, 'activity_level' => 'moderate']],
            ['01000000002', ['height_cm' => 165, 'weight_kg' => 64, 'neck' => 31, 'chest' => 90, 'waist' => 74, 'hip' => 98, 'arm' => 28, 'thigh' => 56, 'calf' => 35, 'goal' => 'fat_loss', 'experience' => 'beginner', 'days_per_week' => 3, 'activity_level' => 'light']],
        ];
        foreach ($rows as $i => [$phone, $data]) {
            $m = Member::where('phone', $phone)->first();
            if (! $m) {
                continue;
            }
            $m->update(['nutritionist_id' => $docs[$i % 2]->id]);
            $a = BodyAssessment::create($data + ['member_id' => $m->id, 'nutritionist_id' => $docs[$i % 2]->id, 'measured_at' => today()->subDays(2)]);
            if ($i === 0) {
                BodyAssessment::create(array_merge($data, ['member_id' => $m->id, 'nutritionist_id' => $docs[0]->id, 'measured_at' => today()->subDays(35), 'weight_kg' => 80, 'waist' => 86, 'chest' => 100, 'arm' => 33.5]));
                $ba = new BodyAnalyzer($m, $a);
                $an = $ba->analyze();
                $plan = DietPlan::create([
                    'member_id' => $m->id, 'nutritionist_id' => $docs[0]->id, 'assessment_id' => $a->id, 'title' => 'برنامج تضخيم نظيف', 'goal' => 'بناء عضلات',
                    'calories' => $an['goal_calories'], 'protein_g' => $an['protein'], 'carbs_g' => $an['carbs'], 'fat_g' => $an['fat'], 'water_l' => $an['water'],
                    'starts_at' => today(), 'active' => true, 'notes' => 'ابتعد عن المقليات والمشروبات الغازية، وخذ وجبة بعد التمرين خلال ساعة.',
                ]);
                $plan->meals()->createMany($ba->mealTemplate($an));
            }
        }
    }
}
