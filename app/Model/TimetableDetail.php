<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimetableDetail extends Model
{
    protected $table = "timetable_details";
    public $incrementing = false;
    protected $fillable=['timetables_id','day_id','slot_id','room_id','subject_id','group_id','lecturer_id','class_activity_id','created_by','updated_by','approve_by','rejected_by','approve_date','rejected_date','approve_notes','reject_reason','isActive'];

    public function timetable(){
    	return $this->belongsTo('App\Model\Timetable','timetables_id','timetables_id');
    }

    public function creater(){
    	return $this->belongsTo('App\User','created_by','id');
    }

    public function updater(){
    	return $this->belongsTo('App\User','updated_by','id');
    }

    public function approver(){
    	return $this->belongsTo('App\User','approve_by','id');
    }

    public function rejecter(){
    	return $this->belongsTo('App\User','rejected_by','id');
    }

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
    }

    public function group(){
        return $this->belongsTo('App\Model\Class_','group_id','id');
    }

    public function lecturer(){
        return $this->belongsTo('App\User','lecturer_id','users_id');
    }

    public function room(){
    	return $this->belongsTo('App\Model\Room','room_id','id');
    }

    public function calendarDay(){
    	return $this->belongsTo('App\Model\CalendarDay','day_id','id');
    }

    public function classactivity(){
        return $this->belongsTo('App\Model\ClassActivity','class_activity_id','id');
    }

    public function slot(){
        return $this->belongsTo('App\Model\Slot','slot_id','id');
    }
}
