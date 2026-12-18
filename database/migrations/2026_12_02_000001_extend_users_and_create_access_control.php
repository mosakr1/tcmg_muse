<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('role')->default('lawyer')->index()->after('password');
            $table->string('country', 100)->nullable();
            $table->string('phone', 50)->nullable();
            $table->boolean('is_active')->default(true)->index();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role', 50);
            $table->string('module', 50);
            $table->boolean('allowed')->default(true);
            $table->timestamps();
            $table->unique(['role', 'module']);
        });

        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('module', 50);
            $table->boolean('allowed');
            $table->timestamps();
            $table->unique(['user_id', 'module']);
        });

        Schema::create('records', function (Blueprint $table) {
            $table->id();
            $table->string('module', 50)->index();
            $table->json('data');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['module', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('records');
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('role_permissions');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'country', 'phone', 'is_active']);
        });
    }
};
