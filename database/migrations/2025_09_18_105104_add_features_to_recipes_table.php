<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->json('nutrition_info')->nullable()->after('instructions');
            $table->json('tags')->nullable()->after('nutrition_info');
            $table->integer('servings')->default(4)->after('tags');
            $table->string('prep_time')->nullable()->after('servings');
            $table->string('cook_time')->nullable()->after('prep_time');
            $table->string('total_time')->nullable()->after('cook_time');
            $table->decimal('calories_per_serving', 8, 2)->nullable()->after('total_time');
            $table->boolean('is_vegetarian')->default(false)->after('calories_per_serving');
            $table->boolean('is_vegan')->default(false)->after('is_vegetarian');
            $table->boolean('is_gluten_free')->default(false)->after('is_vegan');
            $table->boolean('is_dairy_free')->default(false)->after('is_gluten_free');
            $table->boolean('is_nut_free')->default(false)->after('is_dairy_free');
            $table->integer('views_count')->default(0)->after('is_nut_free');
            $table->integer('likes_count')->default(0)->after('views_count');
            $table->integer('saves_count')->default(0)->after('likes_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn([
                'nutrition_info',
                'tags',
                'servings',
                'prep_time',
                'cook_time',
                'total_time',
                'calories_per_serving',
                'is_vegetarian',
                'is_vegan',
                'is_gluten_free',
                'is_dairy_free',
                'is_nut_free',
                'views_count',
                'likes_count',
                'saves_count'
            ]);
        });
    }
};
