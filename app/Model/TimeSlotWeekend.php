<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimeSlotWeekend extends Model
{
    protected $table = 'timeslot_weekends';
    protected $fillable =['timeslot_id','weekend_id'];
}
