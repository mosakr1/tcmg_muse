<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('public_consultations')) {
            return;
        }

        Schema::create('public_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('phone', 40);
            $table->string('email', 190)->nullable();
            $table->string('service', 160)->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('public_consultations')) {
            Schema::drop('public_consultations');
        }
    }
};
