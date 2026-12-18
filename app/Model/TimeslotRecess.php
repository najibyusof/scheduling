<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimeslotRecess extends Model
{
    protected $table = 'timeslot_recess';
    protected $fillable=['timeslot_id','day_id','start_time','end_time',];
}
