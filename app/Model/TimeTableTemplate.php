<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimeTableTemplate extends Model
{
    protected $table = 'time_table_templates';
    protected $fillable = ['timetable_courses_id','prefer_start_time','prefer_end_time','day_id','room_id'];

    public function timetablecourses(){
      	return $this->belongsTo('App\Model\TimetableCourse','timetable_courses_id','id');
    }

    public function preferday(){
  	return $this->belongsTo('App\Model\CalendarDay','day_id','id');
    }

    public function preferroom(){
      	return $this->belongsTo('App\Model\Room','room_id','id');
    }
}
