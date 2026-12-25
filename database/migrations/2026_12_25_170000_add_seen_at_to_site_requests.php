<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        foreach (['bookings','business_registrations','public_consultations'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table,'seen_at')) {
                Schema::table($table, fn (Blueprint $t) => $t->timestamp('seen_at')->nullable());
            }
        }
    }
    public function down(): void {
        foreach (['bookings','business_registrations','public_consultations'] as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table,'seen_at')) {
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn('seen_at'));
            }
        }
    }
};
