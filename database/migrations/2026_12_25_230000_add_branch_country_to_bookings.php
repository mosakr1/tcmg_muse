<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('bookings')) return;
        if (!Schema::hasColumn('bookings', 'branch_country')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('branch_country', 60)->nullable()->index();
            });
        }
        // Existing bookings were all handled by the Egypt branch.
        DB::table('bookings')->whereNull('branch_country')->update(['branch_country' => 'مصر']);
    }
    public function down(): void {
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'branch_country')) {
            Schema::table('bookings', function (Blueprint $table) { $table->dropColumn('branch_country'); });
        }
    }
};
