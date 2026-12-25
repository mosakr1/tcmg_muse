<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'payment_status')) {
                    $table->string('payment_status', 40)->default('pending')->index();
                }
                if (! Schema::hasColumn('bookings', 'admin_notes')) {
                    $table->text('admin_notes')->nullable();
                }
            });
            // Backfill only rows still at the default.
            DB::table('bookings')->where('status', 'paid')->where('payment_status', 'pending')
                ->update(['payment_status' => 'confirmed']);
        }

        if (Schema::hasTable('business_registrations') && ! Schema::hasColumn('business_registrations', 'admin_notes')) {
            Schema::table('business_registrations', function (Blueprint $table) {
                $table->text('admin_notes')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            $columns = array_values(array_filter(
                ['payment_status', 'admin_notes'],
                fn (string $column) => Schema::hasColumn('bookings', $column)
            ));
            if ($columns) {
                Schema::table('bookings', fn (Blueprint $table) => $table->dropColumn($columns));
            }
        }
        if (Schema::hasTable('business_registrations') && Schema::hasColumn('business_registrations', 'admin_notes')) {
            Schema::table('business_registrations', fn (Blueprint $table) => $table->dropColumn('admin_notes'));
        }
    }
};
