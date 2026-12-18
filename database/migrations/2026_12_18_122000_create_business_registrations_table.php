<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('business_registrations')) {
            return;
        }
        Schema::create('business_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('company_name', 190)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('industry', 120)->nullable();
            $table->string('country', 120)->nullable();
            $table->string('num_of_attendance', 40)->nullable();
            $table->string('major', 120)->nullable();
            $table->text('message')->nullable();
            $table->text('how_did_you_hear_about_us')->nullable();
            $table->boolean('agree_to_privacy')->default(false);
            $table->string('status', 40)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_registrations');
    }
};
