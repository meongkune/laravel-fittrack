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
        Schema::table('diet_logs', function (Blueprint $table) {
            $table->integer('protein_g')->nullable()->after('intake_kcal');
        $table->integer('carbs_g')->nullable()->after('protein_g');
        $table->integer('fat_g')->nullable()->after('carbs_g');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diet_logs', function (Blueprint $table) {
            $table->dropColumn(['protein_g','carbs_g','fat_g']);
        });
    }
};
