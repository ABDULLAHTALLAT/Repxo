<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute يجب أن يكون نصًا.',
    'numeric' => 'حقل :attribute يجب أن يكون رقمًا.',
    'integer' => 'حقل :attribute يجب أن يكون رقمًا صحيحًا.',
    'email' => 'صيغة البريد الإلكتروني غير صحيحة.',
    'date' => 'حقل :attribute ليس تاريخًا صحيحًا.',
    'after' => 'حقل :attribute يجب أن يكون بعد :date.',
    'after_or_equal' => 'حقل :attribute يجب أن يكون بعد أو يساوي :date.',
    'unique' => 'قيمة :attribute مستخدمة من قبل.',
    'exists' => 'القيمة المختارة في :attribute غير صحيحة.',
    'in' => 'القيمة المختارة في :attribute غير صحيحة.',
    'url' => 'رابط :attribute غير صحيح.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'array' => 'حقل :attribute يجب أن يكون قائمة.',
    'boolean' => 'حقل :attribute يجب أن يكون صح أو خطأ.',
    'min' => [
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
        'string' => 'حقل :attribute يجب ألا يقل عن :min حروف.',
        'array' => 'يجب اختيار :min عناصر على الأقل.',
    ],
    'max' => [
        'numeric' => 'حقل :attribute يجب ألا يزيد عن :max.',
        'string' => 'حقل :attribute يجب ألا يزيد عن :max حرفًا.',
        'array' => 'يجب ألا يزيد عن :max عناصر.',
    ],
    'attributes' => [
        'name' => 'الاسم', 'phone' => 'رقم الهاتف', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور',
        'username' => 'اسم المستخدم', 'gender' => 'النوع', 'birth_date' => 'تاريخ الميلاد', 'price' => 'السعر',
        'duration_days' => 'المدة بالأيام', 'member_id' => 'المشترك', 'trainer_id' => 'الكابتن', 'plan_id' => 'الباقة',
        'starts_at' => 'وقت البدء', 'ends_at' => 'تاريخ الانتهاء', 'capacity' => 'السعة', 'title' => 'العنوان',
        'amount' => 'المبلغ', 'method' => 'طريقة الدفع', 'stock' => 'المخزون', 'quantity' => 'الكمية',
        'muscle_group' => 'العضلة', 'steps' => 'خطوات التمرين', 'video_url' => 'رابط الفيديو', 'sets' => 'عدد المجموعات',
        'reps' => 'التكرارات', 'rest_seconds' => 'الراحة', 'session_rate' => 'أجر الحصة الخاصة', 'class_rate' => 'أجر الحصة الجماعية',
        'duration_minutes' => 'مدة الحصة', 'exercise_id' => 'التمرين', 'code' => 'كود المشترك',
    ],
];
