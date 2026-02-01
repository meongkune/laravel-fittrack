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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();

            $table->string('uid')->unique();
            $table->string('pwd');
            $table->string('name');

            $table->string('gender')->nullable(); // M / F
            $table->integer('height')->nullable(); // cm
            $table->float('weight')->nullable();   // kg

            $table->tinyInteger('rank')->default(0);  // 0=user, 1=admin
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
