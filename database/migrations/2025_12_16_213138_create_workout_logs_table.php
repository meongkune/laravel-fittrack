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
        Schema::create('workout_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('account_id');
            $table->unsignedBigInteger('exercise_id');
            $table->date('date');                 // 운동한 날짜
            $table->integer('duration_min');      // 운동 시간(분)
            $table->integer('burned_kcal')->nullable(); // 소모 칼로리
            $table->text('memo')->nullable();

            $table->timestamps();

             $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
             $table->foreign('exercise_id')->references('id')->on('exercises')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_logs');
    }
};
