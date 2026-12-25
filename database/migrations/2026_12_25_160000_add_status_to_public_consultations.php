<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('public_consultations') && !Schema::hasColumn('public_consultations','status')) {
            Schema::table('public_consultations', function (Blueprint $table) {
                $table->string('status',32)->default('new')->index();
            });
            // Existing rows are not new: only future submissions count in the bell.
            DB::table('public_consultations')->where('service', 'الاشتراك في القائمة البريدية')->update(['status' => 'active']);
            DB::table('public_consultations')->where('service', '!=', 'الاشتراك في القائمة البريدية')->update(['status' => 'reviewing']);
        }
    }
    public function down(): void {
        if (Schema::hasTable('public_consultations') && Schema::hasColumn('public_consultations','status')) {
            Schema::table('public_consultations', fn (Blueprint $table) => $table->dropColumn('status'));
        }
    }
};
