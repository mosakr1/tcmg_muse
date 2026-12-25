<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('site_settings') && !Schema::hasColumn('site_settings','value')) {
            Schema::table('site_settings', function (Blueprint $table) { $table->text('value')->nullable(); });
        }
        if (Schema::hasTable('site_settings') && !Schema::hasColumn('site_settings','key')) {
            Schema::table('site_settings', function (Blueprint $table) { $table->string('key')->nullable(); });
        }
    }
    public function down(): void {}
};
