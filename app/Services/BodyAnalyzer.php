<?php

namespace App\Services;

use App\Models\BodyAssessment;
use App\Models\Exercise;
use App\Models\Member;

/**
 * تحليل الجسم من القياسات + توصيات التمارين والتغذية.
 * ملحوظة: النتائج تقديرية للإرشاد وليست تشخيصًا طبيًا.
 */
class BodyAnalyzer
{
    public const ACTIVITY = [
        'sedentary' => [1.2, 'قليل الحركة'], 'light' => [1.375, 'نشاط خفيف (1-3 أيام)'], 'moderate' => [1.55, 'نشاط متوسط (3-5 أيام)'],
        'active' => [1.725, 'نشيط (6-7 أيام)'], 'very' => [1.9, 'نشاط شديد جدًا'],
    ];
    public const GOALS = ['fat_loss' => 'خسارة دهون', 'muscle_gain' => 'بناء عضلات', 'strength' => 'زيادة القوة', 'fitness' => 'لياقة عامة', 'maintain' => 'تثبيت الوزن'];
    public const LEVELS = ['beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم'];

    /** نِسَب مثالية لكل محيط بالنسبة للطول (رياضي) */
    private const IDEAL = [
        'male' => ['neck' => 0.215, 'chest' => 0.56, 'waist' => 0.43, 'hip' => 0.53, 'arm' => 0.20, 'forearm' => 0.163, 'thigh' => 0.32, 'calf' => 0.215],
        'female' => ['neck' => 0.19, 'chest' => 0.5, 'waist' => 0.375, 'hip' => 0.56, 'arm' => 0.17, 'forearm' => 0.145, 'thigh' => 0.33, 'calf' => 0.205],
    ];
    public const PART_LABEL = ['neck' => 'الرقبة', 'chest' => 'الصدر', 'waist' => 'الخصر', 'hip' => 'الأرداف', 'arm' => 'الذراع', 'forearm' => 'الساعد', 'thigh' => 'الفخذ', 'calf' => 'السمانة'];
    private const PART_TO_GROUP = ['neck' => ['back'], 'chest' => ['chest'], 'arm' => ['biceps', 'triceps'], 'forearm' => ['biceps'], 'thigh' => ['legs'], 'calf' => ['legs'], 'hip' => ['legs']];

    public function __construct(private Member $member, private BodyAssessment $a)
    {
    }

    public function analyze(): array
    {
        $a = $this->a;
        $male = $this->member->gender !== 'female';
        $age = $this->member->birth_date?->age ?? 25;
        $h = (float) $a->height_cm;
        $w = (float) $a->weight_kg;
        $bmi = $w / (($h / 100) ** 2);

        $bmr = 10 * $w + 6.25 * $h - 5 * $age + ($male ? 5 : -161);
        $tdee = $bmr * (self::ACTIVITY[$a->activity_level][0] ?? 1.55);

        // نسبة الدهون: المُدخلة، أو تقدير Navy من المحيطات، أو من BMI
        $bf = $a->body_fat_pct !== null ? (float) $a->body_fat_pct : null;
        $bfSource = 'مُدخلة';
        if ($bf === null && $a->neck && $a->waist && ($male || $a->hip) && $a->waist > $a->neck) {
            $bf = $male
                ? 495 / (1.0324 - 0.19077 * log10($a->waist - $a->neck) + 0.15456 * log10($h)) - 450
                : 495 / (1.29579 - 0.35004 * log10($a->waist + $a->hip - $a->neck) + 0.22100 * log10($h)) - 450;
            $bfSource = 'تقدير من القياسات';
        }
        if ($bf === null || $bf < 3 || $bf > 60) {
            $bf = 1.2 * $bmi + 0.23 * $age - 10.8 * ($male ? 1 : 0) - 5.4;
            $bfSource = 'تقدير من BMI';
        }
        $bf = max(4, min(55, $bf));
        $fatMass = $w * $bf / 100;
        $lean = $w - $fatMass;

        // الوزن المثالي
        $inchesOver = max(0, $h / 2.54 - 60);
        $devine = ($male ? 50 : 45.5) + 2.3 * $inchesOver;
        $range = [18.5 * ($h / 100) ** 2, 24.9 * ($h / 100) ** 2];

        $goal = $a->goal;
        $targetCal = match ($goal) {
            'fat_loss' => max($bmr, $tdee * 0.8),
            'muscle_gain' => $tdee * 1.12,
            'strength' => $tdee * 1.07,
            default => $tdee,
        };
        $protein = ($goal === 'fat_loss' ? 2.2 : ($goal === 'muscle_gain' ? 2.0 : 1.8)) * $w;
        $fat = $targetCal * 0.25 / 9;
        $carbs = max(0, ($targetCal - $protein * 4 - $fat * 9) / 4);

        return [
            'age' => $age, 'bmi' => round($bmi, 1), 'bmi_cat' => $this->bmiCat($bmi),
            'bmr' => round($bmr), 'tdee' => round($tdee),
            'body_fat' => round($bf, 1), 'bf_source' => $bfSource, 'bf_cat' => $this->bfCat($bf, $male),
            'fat_mass' => round($fatMass, 1), 'lean_mass' => round($lean, 1),
            'ideal_weight' => round($devine, 1), 'weight_range' => [round($range[0], 1), round($range[1], 1)],
            'weight_diff' => round($w - $devine, 1),
            'whr' => ($a->waist && $a->hip) ? round($a->waist / $a->hip, 2) : null,
            'whtr' => $a->waist ? round($a->waist / $h, 2) : null,
            'chest_waist' => ($a->chest && $a->waist) ? round($a->chest / $a->waist, 2) : null,
            'goal_calories' => (int) round($targetCal), 'protein' => (int) round($protein), 'carbs' => (int) round($carbs), 'fat' => (int) round($fat),
            'water' => round(($w * 0.035) + 0.5, 1),
            'parts' => $this->parts($male, $h),
            'type' => $this->bodyType($bmi, $bf, $male),
            'priority' => $this->priority($male, $h, $bf),
        ];
    }

    private function bmiCat(float $b): array
    {
        return match (true) {
            $b < 18.5 => ['نحافة', 'info'], $b < 25 => ['وزن طبيعي', 'success'], $b < 30 => ['زيادة وزن', 'warning'], default => ['سمنة', 'danger'],
        };
    }

    private function bfCat(float $bf, bool $male): array
    {
        $x = $male ? $bf : $bf - 8;

        return match (true) {
            $x < 6 => ['دهون أساسية (منخفضة جدًا)', 'info'], $x < 14 => ['رياضي', 'success'], $x < 18 => ['لياقة جيدة', 'success'], $x < 25 => ['متوسط', 'warning'], default => ['مرتفع', 'danger'],
        };
    }

    private function bodyType(float $bmi, float $bf, bool $male): string
    {
        $x = $male ? $bf : $bf - 8;
        if ($bmi < 20 && $x < 15) return 'نحيف (Ectomorph): يحتاج سعرات وتضخيم تدريجي';
        if ($x < 16 && $bmi >= 22) return 'عضلي (Mesomorph): استجابة جيدة للتمرين';
        if ($x >= 22) return 'ممتلئ (Endomorph): يحتاج عجز سعرات وكارديو مع المقاومة';
        return 'متوازن: ابدأ بتمارين مقاومة منتظمة مع تغذية مناسبة';
    }

    private function parts(bool $male, float $h): array
    {
        $ideal = self::IDEAL[$male ? 'male' : 'female'];
        $out = [];
        foreach ($ideal as $p => $ratio) {
            $val = $this->a->{$p};
            if (! $val) continue;
            $target = $ratio * $h;
            $pct = $val / $target;
            $limit = in_array($p, ['waist'], true) ? [0.0, 1.06] : [0.92, 1.12];
            $status = $p === 'waist' ? ($pct > 1.06 ? 'high' : 'ok') : ($pct < 0.92 ? 'weak' : ($pct > 1.12 ? 'strong' : 'ok'));
            $out[$p] = ['label' => self::PART_LABEL[$p], 'value' => (float) $val, 'ideal' => round($target, 1), 'pct' => round($pct * 100), 'status' => $status];
        }

        return $out;
    }

    /** أولويات التدريب: العضلات الأضعف أولًا */
    private function priority(bool $male, float $h, float $bf): array
    {
        $groups = [];
        $parts = $this->parts($male, $h);
        uasort($parts, fn ($x, $y) => $x['pct'] <=> $y['pct']);
        foreach ($parts as $p => $info) {
            if ($info['status'] === 'weak' && isset(self::PART_TO_GROUP[$p])) {
                foreach (self::PART_TO_GROUP[$p] as $g) $groups[$g] = true;
            }
        }
        $cw = ($this->a->chest && $this->a->waist) ? $this->a->chest / $this->a->waist : null;
        if ($cw !== null && $cw < 1.25) { $groups['back'] = true; $groups['shoulders'] = true; }
        $bfHigh = ($male ? $bf : $bf - 8) >= 22 || (($parts['waist']['status'] ?? '') === 'high');
        if ($bfHigh) $groups['cardio'] = true;

        return array_keys($groups);
    }

    /** برنامج تدريب مقترح + طريقة التدريب */
    public function recommend(array $an): array
    {
        $a = $this->a;
        $days = max(2, min(6, (int) $a->days_per_week));
        $goal = $a->goal;

        $scheme = match ($goal) {
            'muscle_gain' => ['sets' => 4, 'reps' => '8-12', 'rest' => 75, 'tempo' => '2 ثانية نزول - 1 ثانية صعود', 'note' => 'ركّز على الإحساس بالعضلة وزوّد الوزن تدريجيًا كل أسبوع'],
            'strength' => ['sets' => 5, 'reps' => '4-6', 'rest' => 150, 'tempo' => 'نزول متحكم - صعود قوي', 'note' => 'أوزان ثقيلة وراحة كاملة بين المجموعات'],
            'fat_loss' => ['sets' => 3, 'reps' => '12-15', 'rest' => 45, 'tempo' => 'إيقاع ثابت بدون توقف', 'note' => 'راحة قصيرة لرفع الحرق، وأضف كارديو بعد التمرين'],
            default => ['sets' => 3, 'reps' => '10-12', 'rest' => 60, 'tempo' => '2 ثانية نزول - 1 ثانية صعود', 'note' => 'ثبّت الأداء الصحيح قبل زيادة الأوزان'],
        };

        [$name, $layout, $weekdays] = match (true) {
            $days <= 3 => ['Full Body — ' . $days . ' أيام', array_fill(0, $days, ['chest', 'back', 'legs', 'shoulders', 'abs']), [6, 1, 3]],
            $days === 4 => ['علوي / سفلي', [['chest', 'back', 'shoulders', 'biceps', 'triceps'], ['legs', 'abs', 'cardio'], ['chest', 'back', 'shoulders', 'biceps', 'triceps'], ['legs', 'abs', 'cardio']], [6, 0, 2, 4]],
            $days === 5 => ['دفع / سحب / أرجل + علوي', [['chest', 'shoulders', 'triceps'], ['back', 'biceps'], ['legs', 'abs'], ['chest', 'back', 'shoulders'], ['biceps', 'triceps', 'abs', 'cardio']], [6, 0, 1, 3, 4]],
            default => ['دفع / سحب / أرجل × 2', [['chest', 'shoulders', 'triceps'], ['back', 'biceps'], ['legs', 'abs'], ['chest', 'shoulders', 'triceps'], ['back', 'biceps'], ['legs', 'abs', 'cardio']], [6, 0, 1, 2, 3, 4]],
        };

        $allowed = match ($a->experience) {
            'advanced' => ['beginner', 'intermediate', 'advanced'], 'intermediate' => ['beginner', 'intermediate'], default => ['beginner', 'intermediate'],
        };
        $groupLabel = config('gym.muscle_groups');
        $dayNames = config('gym.weekdays');
        $used = [];
        $plan = [];
        foreach ($layout as $i => $groups) {
            // نضيف مجموعة ضعيفة للأيام المناسبة
            foreach ($an['priority'] as $pg) {
                if (! in_array($pg, $groups, true) && $i % 2 === 0 && count($groups) < 6) $groups[] = $pg;
            }
            $items = [];
            foreach ($groups as $g) {
                $isPriority = in_array($g, $an['priority'], true);
                $count = $g === 'cardio' ? 1 : ($isPriority ? 3 : 2);
                $count = $days <= 3 ? min($count, $isPriority ? 2 : 1) : $count;
                foreach ($this->pick($g, $count, $allowed, $used) as $ex) {
                    $used[$g][] = $ex->id;
                    $items[] = [
                        'exercise' => $ex,
                        'sets' => $g === 'cardio' ? 1 : $scheme['sets'] + ($isPriority && $goal === 'muscle_gain' ? 1 : 0),
                        'reps' => $g === 'cardio' ? '20 دقيقة' : ($g === 'abs' ? '15-20' : $scheme['reps']),
                        'rest' => $g === 'cardio' ? 0 : $scheme['rest'],
                        'priority' => $isPriority,
                    ];
                }
            }
            $plan[] = ['title' => 'يوم '.($i + 1).': '.collect($groups)->map(fn ($g) => $groupLabel[$g] ?? $g)->implode(' + '), 'weekday' => $weekdays[$i] ?? null, 'weekday_label' => $dayNames[$weekdays[$i] ?? 6] ?? '', 'items' => $items, 'main' => $groups[0] ?? null];
        }

        $tips = [
            'ابدأ كل تمرين بإحماء 5-8 دقائق، واختم بإطالة 5 دقائق.',
            'زوّد الوزن أو التكرارات كل أسبوع أو أسبوعين (Progressive Overload).',
            'نَم 7-9 ساعات، فالعضلات تنمو أثناء الراحة وليس أثناء التمرين.',
            "اشرب {$an['water']} لتر ماء يوميًا على الأقل.",
        ];
        if ($an['priority']) $tips[] = 'العضلات الأضعف عندك: '.collect($an['priority'])->map(fn ($g) => $groupLabel[$g] ?? $g)->implode('، ').' — ابدأ بها في أول التمرين وهي نشيطة.';
        if ($goal === 'fat_loss') $tips[] = 'أضف مشي سريع أو جري خفيف 20-30 دقيقة بعد تمرين المقاومة 3 مرات أسبوعيًا.';
        if ($goal === 'muscle_gain') $tips[] = 'احرص على فائض سعرات بسيط وبروتين موزع على الوجبات، ولا تتجاوز 12-16 مجموعة أسبوعيًا للعضلة الواحدة.';

        return ['split' => $name, 'scheme' => $scheme, 'days' => $plan, 'tips' => $tips];
    }

    private function pick(string $group, int $count, array $allowed, array $used)
    {
        $skip = $used[$group] ?? [];
        $all = Exercise::where('muscle_group', $group)->whereIn('difficulty', $allowed)->orderBy('id')->get();
        $sorted = $all->sortBy(fn ($e) => [in_array($e->id, $skip, true) ? 1 : 0, $e->video_kind ? 0 : 1])->values();

        return $sorted->take($count);
    }

    /** وجبات مقترحة موزعة على السعرات */
    public function mealTemplate(array $an): array
    {
        $cal = $an['goal_calories']; $p = $an['protein']; $c = $an['carbs']; $f = $an['fat'];
        $split = [
            ['الفطار', '08:00', 0.25, 'بيض مسلوق/أومليت (3 بيضات) + خبز أسمر + فول أو جبنة قريش + خضار'],
            ['سناك صباحي', '11:00', 0.10, 'زبادي يوناني + موز أو تفاح + حفنة مكسرات'],
            ['الغداء', '14:30', 0.30, 'صدور دجاج مشوية أو سمك + أرز/بطاطس مسلوقة + سلطة خضراء'],
            ['قبل التمرين', '17:30', 0.10, 'تمر (3 حبات) + قطعة خبز توست بالزبدة والفول السوداني'],
            ['العشاء (بعد التمرين)', '21:00', 0.25, 'تونة أو لحم مشوي + بطاطا حلوة + خضار سوتيه'],
        ];
        if ($this->a->goal === 'fat_loss') {
            $split[0][3] = 'أومليت بياض البيض + شوفان بالحليب الخالي + خيار وطماطم';
            $split[4][3] = 'سمك مشوي أو دجاج + سلطة كبيرة + ملعقة زيت زيتون';
        }
        if ($this->a->goal === 'muscle_gain') {
            $split[1][3] = 'شيك بروتين + موز + ملعقتين زبدة فول سوداني';
        }

        return array_map(fn ($m, $i) => [
            'name' => $m[0], 'meal_time' => $m[1], 'foods' => $m[3], 'sort_order' => $i,
            'calories' => (int) round($cal * $m[2]), 'protein_g' => (int) round($p * $m[2]), 'carbs_g' => (int) round($c * $m[2]), 'fat_g' => (int) round($f * $m[2]),
        ], $split, array_keys($split));
    }
}
