<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nutritionists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('specialty')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::table('members', function (Blueprint $table) {
            $table->foreignId('nutritionist_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::create('body_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nutritionist_id')->nullable()->constrained()->nullOnDelete();
            $table->date('measured_at');
            $table->decimal('height_cm', 5, 1);
            $table->decimal('weight_kg', 5, 1);
            $table->decimal('body_fat_pct', 4, 1)->nullable();
            $table->decimal('muscle_mass_kg', 5, 1)->nullable();
            $table->decimal('water_pct', 4, 1)->nullable();
            foreach (['neck', 'shoulders', 'chest', 'waist', 'hip', 'arm', 'forearm', 'thigh', 'calf', 'wrist'] as $c) {
                $table->decimal($c, 5, 1)->nullable();
            }
            $table->string('activity_level')->default('moderate');
            $table->string('goal')->default('fitness');
            $table->string('experience')->default('beginner');
            $table->unsignedTinyInteger('days_per_week')->default(4);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('diet_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nutritionist_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assessment_id')->nullable()->constrained('body_assessments')->nullOnDelete();
            $table->string('title');
            $table->string('goal')->nullable();
            $table->unsignedInteger('calories')->default(0);
            $table->unsignedInteger('protein_g')->default(0);
            $table->unsignedInteger('carbs_g')->default(0);
            $table->unsignedInteger('fat_g')->default(0);
            $table->decimal('water_l', 3, 1)->default(2.5);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('diet_meals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diet_plan_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('meal_time', 8)->nullable();
            $table->text('foods')->nullable();
            $table->unsignedInteger('calories')->default(0);
            $table->unsignedInteger('protein_g')->default(0);
            $table->unsignedInteger('carbs_g')->default(0);
            $table->unsignedInteger('fat_g')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diet_meals');
        Schema::dropIfExists('diet_plans');
        Schema::dropIfExists('body_assessments');
        Schema::table('members', fn (Blueprint $t) => $t->dropConstrainedForeignId('nutritionist_id'));
        Schema::dropIfExists('nutritionists');
    }
};
