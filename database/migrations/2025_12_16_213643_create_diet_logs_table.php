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
        Schema::create('diet_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('account_id');
            $table->date('date');               // 먹은 날짜
            $table->string('food')->nullable(); // 음식명
            $table->integer('intake_kcal');     // 섭취 칼로리

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diet_logs');
    }
};
