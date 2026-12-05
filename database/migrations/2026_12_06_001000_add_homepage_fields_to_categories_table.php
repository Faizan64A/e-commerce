<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->string('tagline')->nullable()->after('image');
            $table->boolean('show_on_home')->default(false)->after('is_active');
            $table->unsignedInteger('home_sort_order')->default(0)->after('show_on_home');
        });

        $ids = DB::table('categories')
            ->whereNull('deleted_at')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(5)
            ->pluck('id');

        foreach ($ids as $index => $id) {
            DB::table('categories')->where('id', $id)->update([
                'show_on_home' => true,
                'home_sort_order' => $index + 1,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn(['tagline', 'show_on_home', 'home_sort_order']);
        });
    }
};
