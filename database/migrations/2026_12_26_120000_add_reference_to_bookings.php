<?php
use App\Support\BookingCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('bookings')) return;
        if (!Schema::hasColumn('bookings', 'reference')) {
            Schema::table('bookings', fn (Blueprint $table) => $table->string('reference', 20)->nullable()->unique());
        }
        $used = DB::table('bookings')->whereNotNull('reference')->pluck('reference')->flip()->all();
        foreach (DB::table('bookings')->whereNull('reference')->pluck('id') as $id) {
            do { $reference = BookingCatalog::generateReference(); } while (isset($used[$reference]));
            $used[$reference] = true;
            DB::table('bookings')->where('id', $id)->update(['reference' => $reference]);
        }
    }
    public function down(): void {
        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'reference')) {
            Schema::table('bookings', fn (Blueprint $table) => $table->dropColumn('reference'));
        }
    }
};
