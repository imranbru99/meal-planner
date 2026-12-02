<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealPlan extends Model
{
    protected $table = 'meal_plans';

    protected $fillable = ['for_date', 'breakfast', 'lunch', 'dinner', 'need_shop'];

    protected $casts = ['for_date' => 'date', 'need_shop' => 'boolean'];
}
