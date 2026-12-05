<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('excerpt', 320)->nullable();
            $table->longText('body');
            $table->string('cover_image')->nullable();
            $table->string('cover_alt')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 180)->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('author_name')->default('Revecart Editorial');
            $table->unsignedTinyInteger('reading_time_minutes')->default(1);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index(['is_published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
