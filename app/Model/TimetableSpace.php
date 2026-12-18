<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimetableSpace extends Model
{
    protected $table = 'timetable_spaces';
    protected $fillable = ['room_id','timetables_id'];

    public function room(){
    	return $this->belongsTo('App\Model\Room','room_id','id');
    }

    public function timetable(){
    	return $this->belongsTo('App\Model\Timetable','timetables_id','timetables_id');
    }
}
