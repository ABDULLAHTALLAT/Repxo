<?php

return [
    'name' => 'REPXO',
    'tagline' => 'Smart gym management system',
    'github' => 'https://github.com/ABDULLAHTALLAT/Repxo',
    'whatsapp' => '201225447438',          // international format, no + (wa.me)
    'phone' => '01225447438',
    'email' => 'tallata363@gmail.com',
    'designer' => 'abdullah tallat',
    'designer_url' => 'https://abdullahtallat.com/',
    'currency' => 'ج.م',
    'timezone' => 'Africa/Cairo',

    'muscle_groups' => [
        'chest' => 'الصدر', 'back' => 'الظهر', 'shoulders' => 'الأكتاف',
        'biceps' => 'الباي', 'triceps' => 'التراي', 'legs' => 'الأرجل',
        'abs' => 'البطن', 'cardio' => 'الكارديو', 'full' => 'جسم كامل',
    ],

    'difficulty' => ['beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم'],

    // Carbon::dayOfWeek  (0 = الأحد)
    'weekdays' => [0 => 'الأحد', 1 => 'الإثنين', 2 => 'الثلاثاء', 3 => 'الأربعاء', 4 => 'الخميس', 5 => 'الجمعة', 6 => 'السبت'],

    'payment_methods' => ['cash' => 'نقدي', 'card' => 'بطاقة', 'transfer' => 'تحويل / محفظة'],

    'session_status' => ['scheduled' => 'مجدولة', 'completed' => 'تمت', 'cancelled' => 'ملغاة', 'no_show' => 'لم يحضر'],
];
