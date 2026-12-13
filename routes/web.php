<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Portal\PortalController;
use Illuminate\Support\Facades\Route;

// Public landing page (EN/AR) + SEO files
Route::get('/', fn () => view('landing'))->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::get('/sitemap.xml', [\App\Http\Controllers\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/lang/{lang}', function (string $lang) {
    session(['lang' => $lang === 'en' ? 'en' : 'ar']);

    return back();
})->name('lang');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/* ================= لوحة التحكم (مدير / موظف استقبال) ================= */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    // المشتركين
    Route::get('member-cards', [Admin\MemberController::class, 'cards'])->name('members.cards');
    Route::get('members/{member}/card', [Admin\MemberController::class, 'card'])->name('members.card');
    Route::post('members/{member}/qr', [Admin\MemberController::class, 'regenerateQr'])->name('members.qr.regenerate');
    Route::resource('members', Admin\MemberController::class);
    Route::get('attendance', [Admin\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [Admin\AttendanceController::class, 'store'])->name('attendance.store');
    Route::delete('attendance/{attendance}', [Admin\AttendanceController::class, 'destroy'])->name('attendance.destroy');

    // الاشتراكات والباقات والمدفوعات
    Route::resource('plans', Admin\PlanController::class)->except('show');
    Route::resource('subscriptions', Admin\SubscriptionController::class)->except(['edit', 'update']);
    Route::patch('subscriptions/{subscription}/cancel', [Admin\SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [Admin\PaymentController::class, 'store'])->name('payments.store');
    Route::delete('payments/{payment}', [Admin\PaymentController::class, 'destroy'])->name('payments.destroy');

    // الكباتن
    Route::resource('trainers', Admin\TrainerController::class);

    // الحصص الجماعية والحجوزات
    Route::resource('class-sessions', Admin\ClassSessionController::class)->parameters(['class-sessions' => 'classSession']);
    Route::patch('class-sessions/{classSession}/status', [Admin\ClassSessionController::class, 'status'])->name('class-sessions.status');
    Route::post('class-sessions/{classSession}/bookings', [Admin\BookingController::class, 'store'])->name('bookings.store');
    Route::patch('bookings/{booking}', [Admin\BookingController::class, 'update'])->name('bookings.update');
    Route::delete('bookings/{booking}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');

    // الحصص الخاصة (البرايفت)
    Route::resource('private-sessions', Admin\PrivateSessionController::class)->except('show')->parameters(['private-sessions' => 'privateSession']);
    Route::patch('private-sessions/{privateSession}/status', [Admin\PrivateSessionController::class, 'status'])->name('private-sessions.status');

    // التغذية وتحليل الجسم
    Route::resource('nutritionists', Admin\NutritionistController::class)->except('show');
    Route::resource('assessments', Admin\AssessmentController::class);
    Route::post('assessments/{assessment}/create-workout', [Admin\AssessmentController::class, 'createWorkout'])->name('assessments.create-workout');
    Route::post('assessments/{assessment}/create-diet', [Admin\AssessmentController::class, 'createDiet'])->name('assessments.create-diet');
    Route::resource('diet-plans', Admin\DietPlanController::class)->parameters(['diet-plans' => 'dietPlan']);
    Route::post('diet-plans/{dietPlan}/meals', [Admin\DietPlanController::class, 'storeMeal'])->name('diet-plans.meals.store');
    Route::delete('diet-meals/{meal}', [Admin\DietPlanController::class, 'destroyMeal'])->name('diet-meals.destroy');

    // المتجر
    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::get('sales-report', [Admin\OrderController::class, 'report'])->name('orders.report');
    Route::resource('orders', Admin\OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    // التمارين وجداول التمرين
    Route::resource('exercises', Admin\ExerciseController::class);
    Route::resource('workout-plans', Admin\WorkoutPlanController::class)->parameters(['workout-plans' => 'workoutPlan']);
    Route::post('workout-plans/{workoutPlan}/days', [Admin\WorkoutPlanController::class, 'storeDay'])->name('workout-plans.days.store');
    Route::delete('workout-days/{workoutDay}', [Admin\WorkoutPlanController::class, 'destroyDay'])->name('workout-days.destroy');
    Route::post('workout-days/{workoutDay}/items', [Admin\WorkoutPlanController::class, 'storeItem'])->name('workout-days.items.store');
    Route::delete('workout-items/{item}', [Admin\WorkoutPlanController::class, 'destroyItem'])->name('workout-items.destroy');
});

/* ================= بوابة المشترك ================= */
Route::prefix('my')->name('portal.')->middleware(['auth', 'role:member'])->group(function () {
    Route::get('/', [PortalController::class, 'home'])->name('home');
    Route::get('card', [PortalController::class, 'card'])->name('card');
    Route::get('schedule', [PortalController::class, 'schedule'])->name('schedule');
    Route::post('schedule/{classSession}/book', [PortalController::class, 'book'])->name('book');
    Route::delete('bookings/{booking}', [PortalController::class, 'cancel'])->name('cancel');
    Route::get('body', [PortalController::class, 'body'])->name('body');
    Route::get('diet', [PortalController::class, 'diet'])->name('diet');
    Route::get('workouts', [PortalController::class, 'workouts'])->name('workouts');
    Route::get('workouts/{workoutDay}', [PortalController::class, 'player'])->name('player');
    Route::post('workouts/{workoutDay}/complete', [PortalController::class, 'complete'])->name('complete');
});
