<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CalendarDay extends Model
{
    protected $table = 'calendar_day';
    protected $fillable=['name','description','isActive'];
}
