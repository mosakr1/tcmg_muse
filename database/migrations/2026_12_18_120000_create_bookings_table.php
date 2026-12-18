<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            return;
        }

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('email', 190)->nullable();
            $table->string('name', 160)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('client_type', 40)->nullable();
            $table->string('specialty', 120)->nullable();
            $table->string('lawyer', 160)->nullable();
            $table->text('topic')->nullable();
            $table->string('service', 160)->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('vat')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->boolean('newsletter')->default(false);
            $table->string('payment_method', 40)->nullable();
            $table->string('status', 40)->default('pending');
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
