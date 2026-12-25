<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_prices')) {
            Schema::create('service_prices', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('label_ar');
                $table->string('label_en')->nullable();
                $table->unsignedInteger('old_price')->nullable();
                $table->unsignedInteger('price');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('value')->nullable();
                $table->timestamps();
            });
        }
        if (Schema::hasTable('lawyers')) {
            Schema::table('lawyers', function (Blueprint $table) {
                if (!Schema::hasColumn('lawyers', 'slider_role_ar')) {
                    $table->string('slider_role_ar')->nullable();
                }
                if (!Schema::hasColumn('lawyers', 'slider_role_en')) {
                    $table->string('slider_role_en')->nullable();
                }
                if (!Schema::hasColumn('lawyers', 'slider_photo')) {
                    $table->string('slider_photo')->nullable();
                }
                if (!Schema::hasColumn('lawyers', 'show_in_slider')) {
                    $table->boolean('show_in_slider')->default(false);
                }
                if (!Schema::hasColumn('lawyers', 'slider_order')) {
                    $table->unsignedInteger('slider_order')->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_prices');
        Schema::dropIfExists('site_settings');
        if (Schema::hasTable('lawyers')) {
            Schema::table('lawyers', function (Blueprint $table) {
                foreach (['slider_role_ar', 'slider_role_en', 'slider_photo', 'show_in_slider', 'slider_order'] as $col) {
                    if (Schema::hasColumn('lawyers', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
