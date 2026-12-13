<?php

use App\Models\Member;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('qr_token', 32)->nullable()->unique()->after('code');
        });
        Schema::table('attendances', function (Blueprint $table) {
            $table->dateTime('checked_out_at')->nullable()->after('checked_in_at');
        });
        Schema::table('exercises', function (Blueprint $table) {
            $table->string('video_file')->nullable()->after('video_url'); // فيديو مرفوع من الجهاز
        });

        // أعطِ كل مشترك قديم كود QR فريد
        Member::whereNull('qr_token')->each(fn (Member $m) => $m->forceFill(['qr_token' => Member::newQrToken()])->saveQuietly());
    }

    public function down(): void
    {
        Schema::table('members', fn (Blueprint $t) => $t->dropColumn('qr_token'));
        Schema::table('attendances', fn (Blueprint $t) => $t->dropColumn('checked_out_at'));
        Schema::table('exercises', fn (Blueprint $t) => $t->dropColumn('video_file'));
    }
};
