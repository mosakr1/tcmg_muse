<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Office-consultation date/time chosen in the booking flow (was validated but never stored).
        if (Schema::hasTable('bookings') && ! Schema::hasColumn('bookings', 'consultation_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dateTime('consultation_at')->nullable()->index();
            });
        }

        // Business-registration newsletter opt-in gets its own column
        // (it was previously stored in agree_to_privacy).
        if (Schema::hasTable('business_registrations') && ! Schema::hasColumn('business_registrations', 'newsletter')) {
            Schema::table('business_registrations', function (Blueprint $table) {
                $table->boolean('newsletter')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('business_registrations') && Schema::hasColumn('business_registrations', 'newsletter')) {
            Schema::table('business_registrations', function (Blueprint $table) {
                $table->dropColumn('newsletter');
            });
        }

        if (Schema::hasTable('bookings') && Schema::hasColumn('bookings', 'consultation_at')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropColumn('consultation_at');
            });
        }
    }
};
