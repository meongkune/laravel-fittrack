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
        Schema::table('workout_logs', function (Blueprint $table) {
        $table->integer('sets')->nullable()->after('duration_min');
        $table->integer('reps')->nullable()->after('sets');
        $table->float('weight_kg')->nullable()->after('reps');
        $table->float('distance_km')->nullable()->after('weight_kg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workout_logs', function (Blueprint $table) {
            $table->dropColumn(['sets','reps','weight_kg','distance_km']);
        });
    }
};
