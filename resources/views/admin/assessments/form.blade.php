@extends('layouts.app')
@section('title', 'قياسات الجسم')
@section('content')
<div class="page-head"><h1>{{ $a->exists ? 'تعديل القياسات' : 'قياسات جسم جديدة' }}</h1></div>
<form method="POST" action="{{ $a->exists ? route('admin.assessments.update', $a) : route('admin.assessments.store') }}">
    @csrf @if($a->exists) @method('PUT') @endif
    <div class="card mb-3"><div class="card-head">البيانات الأساسية</div><div class="card-body-pad"><div class="row g-3">
        <x-field name="member_id" label="المشترك" type="select" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->name.' — '.$m->code])->all()" :value="$a->member_id" required />
        <x-field name="measured_at" label="تاريخ القياس" type="date" :value="$a->measured_at?->format('Y-m-d')" required />
        <x-field name="height_cm" label="الطول (سم)" type="number" step="0.1" :value="$a->height_cm" required col="col-md-3" />
        <x-field name="weight_kg" label="الوزن (كجم)" type="number" step="0.1" :value="$a->weight_kg" required col="col-md-3" />
        <x-field name="body_fat_pct" label="نسبة الدهون % (إن وُجدت)" type="number" step="0.1" :value="$a->body_fat_pct" col="col-md-3" hint="لو فاضية تُقدَّر من القياسات" />
        <x-field name="muscle_mass_kg" label="كتلة العضلات (كجم)" type="number" step="0.1" :value="$a->muscle_mass_kg" col="col-md-3" />
    </div></div></div>

    <div class="card mb-3"><div class="card-head">محيطات الجسم (سم) — كل ما زادت القياسات زادت دقة الرسم والتحليل</div><div class="card-body-pad"><div class="row g-3">
        @foreach(['neck' => 'الرقبة', 'shoulders' => 'عرض الكتفين', 'chest' => 'الصدر', 'waist' => 'الخصر (عند السرة)', 'hip' => 'الأرداف', 'arm' => 'الذراع (مشدودة)', 'forearm' => 'الساعد', 'thigh' => 'الفخذ', 'calf' => 'السمانة', 'wrist' => 'الرسغ'] as $k => $l)
            <x-field :name="$k" :label="$l" type="number" step="0.1" :value="$a->{$k}" col="col-6 col-md-3" />
        @endforeach
    </div></div></div>

    <div class="card mb-3"><div class="card-head">الهدف والنشاط</div><div class="card-body-pad"><div class="row g-3">
        <x-field name="goal" label="الهدف" type="select" :options="\App\Services\BodyAnalyzer::GOALS" :value="$a->goal" required col="col-md-3" />
        <x-field name="experience" label="مستوى التدريب" type="select" :options="\App\Services\BodyAnalyzer::LEVELS" :value="$a->experience" required col="col-md-3" />
        <x-field name="activity_level" label="مستوى النشاط اليومي" type="select" :options="collect(\App\Services\BodyAnalyzer::ACTIVITY)->map(fn ($v) => $v[1])->all()" :value="$a->activity_level" required col="col-md-3" />
        <x-field name="days_per_week" label="أيام التمرين أسبوعيًا" type="select" :options="[2 => 2, 3 => 3, 4 => 4, 5 => 5, 6 => 6]" :value="$a->days_per_week" required col="col-md-3" />
        <x-field name="nutritionist_id" label="أخصائي التغذية" type="select" :options="$nutritionists->pluck('name', 'id')->all()" :value="$a->nutritionist_id" />
        <x-field name="notes" label="ملاحظات (إصابات، حساسية أكل…)" type="textarea" rows="2" :value="$a->notes" />
    </div></div></div>
    <div class="d-flex gap-2"><button class="btn btn-primary px-4">حفظ وتحليل الجسم</button><a href="{{ url()->previous() }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
