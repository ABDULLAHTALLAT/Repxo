<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('email')->nullable();
            $table->string('gender')->default('male');
            $table->date('birth_date')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->decimal('weight', 5, 1)->nullable();
            $table->string('goal')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->text('notes')->nullable();
            $table->date('joined_at');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('trainers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('specialty')->nullable();
            $table->decimal('session_rate', 10, 2)->default(0); // أجر الكابتن عن الحصة الخاصة
            $table->decimal('class_rate', 10, 2)->default(0);   // أجر الكابتن عن الحصة الجماعية
            $table->text('bio')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('duration_days');
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->restrictOnDelete();
            $table->date('starts_at');
            $table->date('ends_at');
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->string('status')->default('active'); // active | cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('trainer_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedInteger('capacity')->default(20);
            $table->string('room')->nullable();
            $table->string('status')->default('scheduled');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_session_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('booked'); // booked | attended | no_show
            $table->timestamps();
            $table->unique(['member_id', 'class_session_id']);
        });

        Schema::create('private_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trainer_id')->constrained()->restrictOnDelete();
            $table->dateTime('starts_at');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('trainer_fee', 10, 2)->default(0);
            $table->string('status')->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->dateTime('checked_in_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['attendances', 'private_sessions', 'bookings', 'class_sessions', 'subscriptions', 'plans', 'trainers', 'members'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
