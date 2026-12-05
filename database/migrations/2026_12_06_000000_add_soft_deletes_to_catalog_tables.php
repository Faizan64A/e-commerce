<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->index('slug');
            $table->softDeletes();
        });

        Schema::table('subcategories', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->index('slug');
            $table->softDeletes();
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->index('slug');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropIndex(['slug']);
            $table->unique('slug');
        });

        Schema::table('subcategories', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropIndex(['slug']);
            $table->unique('slug');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropIndex(['slug']);
            $table->unique('slug');
        });
    }
};
