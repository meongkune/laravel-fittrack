<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DietLog extends Model
{
    protected $fillable = [
        'account_id',
        'date',
        'meal_type',
        'food',
        'intake_kcal',
        'protein_g',
        'carbs_g',
        'fat_g',
        'memo',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
