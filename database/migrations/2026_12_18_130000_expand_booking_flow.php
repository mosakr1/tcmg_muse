<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'date_of_birth')) {
                    $table->date('date_of_birth')->nullable();
                }
                if (! Schema::hasColumn('users', 'client_category')) {
                    $table->string('client_category', 60)->nullable();
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                }
                if (! Schema::hasColumn('bookings', 'service_key')) {
                    $table->string('service_key', 60)->nullable()->index();
                }
                if (! Schema::hasColumn('bookings', 'duration')) {
                    $table->unsignedSmallInteger('duration')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'company_name')) {
                    $table->string('company_name', 190)->nullable();
                }
                if (! Schema::hasColumn('bookings', 'company_category')) {
                    $table->string('company_category', 80)->nullable();
                }
                if (! Schema::hasColumn('bookings', 'whatsapp_notifications')) {
                    $table->boolean('whatsapp_notifications')->default(false);
                }
            });
        }

        if (Schema::hasTable('business_registrations')) {
            Schema::table('business_registrations', function (Blueprint $table) {
                if (! Schema::hasColumn('business_registrations', 'name')) {
                    $table->string('name', 160)->nullable();
                }
                if (! Schema::hasColumn('business_registrations', 'sector')) {
                    $table->string('sector', 120)->nullable();
                }
                if (! Schema::hasColumn('business_registrations', 'website')) {
                    $table->string('website', 255)->nullable();
                }
                if (! Schema::hasColumn('business_registrations', 'employees')) {
                    $table->string('employees', 40)->nullable();
                }
                if (! Schema::hasColumn('business_registrations', 'details')) {
                    $table->text('details')->nullable();
                }
                if (! Schema::hasColumn('business_registrations', 'service_key')) {
                    $table->string('service_key', 60)->nullable()->index();
                }
                if (! Schema::hasColumn('business_registrations', 'price')) {
                    $table->unsignedInteger('price')->nullable();
                }
                if (! Schema::hasColumn('business_registrations', 'duration')) {
                    $table->unsignedSmallInteger('duration')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('business_registrations')) {
            Schema::table('business_registrations', function (Blueprint $table) {
                $columns = array_values(array_filter(
                    ['name', 'sector', 'website', 'employees', 'details', 'service_key', 'price', 'duration'],
                    fn (string $column) => Schema::hasColumn('business_registrations', $column)
                ));
                if ($columns) {
                    $table->dropColumn($columns);
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (Schema::hasColumn('bookings', 'user_id')) {
                    $table->dropConstrainedForeignId('user_id');
                }
                $columns = array_values(array_filter(
                    ['service_key', 'duration', 'company_name', 'company_category', 'whatsapp_notifications'],
                    fn (string $column) => Schema::hasColumn('bookings', $column)
                ));
                if ($columns) {
                    $table->dropColumn($columns);
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $columns = array_values(array_filter(
                    ['date_of_birth', 'client_category'],
                    fn (string $column) => Schema::hasColumn('users', $column)
                ));
                if ($columns) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
