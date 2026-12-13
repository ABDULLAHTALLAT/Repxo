<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->string('animation')->nullable()->after('video_url');       // مفتاح الحركة المتحركة
            $table->decimal('tempo_seconds', 4, 1)->nullable()->after('animation'); // زمن التكرار الواحد بالثواني
        });
    }

    public function down(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->dropColumn(['animation', 'tempo_seconds']);
        });
    }
};
