<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [ 'uid', 'pwd', 'name', 'gender', 'height', 'weight', 'rank', 'email', 'phone' ];

    public function workoutLogs()
{
    return $this->hasMany(\App\Models\WorkoutLog::class, 'account_id');
}

public function dietLogs()
{
    return $this->hasMany(\App\Models\DietLog::class, 'account_id');
}

}
