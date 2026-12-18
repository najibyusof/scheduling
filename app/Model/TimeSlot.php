<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $table = 'timeslot';
    protected $fillable=['study_mode_id','campus_id', 'name','start_time','end_time','start_day','end_day','weekend','duration','patern','isActive'];

    public function studymode(){
    	return $this->belongsTo('App\Model\studyMode','study_mode_id','id');
    }

    public function campus(){
    	return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function calendarday(){
    	return $this->belongsTo('App\Model\CalendarDay');
    }
}
