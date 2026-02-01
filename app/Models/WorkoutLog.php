<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class WorkoutLog extends Model
{
    protected $fillable = [
        'account_id',
        'exercise_id',
        'exercise_name',
        'date',
        'duration_min',

        'sets',
        'reps',
        'weight_kg',
        'distance_km',
        'burned_kcal',
        'memo',
    ];//

     protected $casts = [
        'date' => 'date',
    ];

     public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class, 'exercise_id');
    }
}
