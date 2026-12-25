<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('language', 5)->default('ar');
                $table->string('slug');
                $table->string('title');
                $table->text('excerpt')->nullable();
                $table->longText('body_html')->nullable();
                $table->string('cover_image')->nullable();
                $table->date('published_at')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();
                $table->unique(['language','slug']);
            });
        }
    }
    public function down(): void { Schema::dropIfExists('articles'); }
};
