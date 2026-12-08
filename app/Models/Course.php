<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['user_id', 'code', 'title', 'slug', 'lecturer', 'room', 'day_of_week', 'start_time', 'end_time', 'color_variant', 'category_badge'];
}
