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
        Schema::table('accounts', function (Blueprint $table) {
            $table->integer('goal_weekly_workouts')->default(3);     // 주간 운동 목표 횟수
            $table->integer('goal_weekly_minutes')->default(150);    // ✅ 주간 운동 시간 목표(분)
            $table->integer('goal_weekly_burned_kcal')->default(2000); // ✅ 주간 소모 칼로리 목표(kcal)

            $table->integer('goal_daily_kcal')->default(2000);       // 일일 섭취 칼로리 목표
            $table->integer('goal_daily_protein_g')->default(120);   // 단백질 목표
            $table->integer('goal_daily_carbs_g')->default(250);     // 탄수화물 목표
            $table->integer('goal_daily_fat_g')->default(65);        // 지방 목표
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
              $table->dropColumn([
                'goal_weekly_workouts',
                'goal_weekly_minutes',
                'goal_weekly_burned_kcal',
                'goal_daily_kcal',
                'goal_daily_protein_g',
                'goal_daily_carbs_g',
                'goal_daily_fat_g',
            ]);
        });
    }
};
