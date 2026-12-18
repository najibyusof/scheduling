<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TimetableConstraintSubjectGroup extends Model
{
    protected $table = 'timetable_constraint_subject_groups';
    protected $fillable=['timetable_courses_id','group_id','day_id','slot_id','status','reason'];

    public function timetablecourse(){
      	return $this->belongsTo('App\Model\TimetableCourse','timetable_courses_id','id');
    }

    public function group(){
        return $this->belongsTo('App\Model\SubjectStudentGroup','group_id','id');
    }

    public function day(){
        return $this->belongsTo('App\Model\CalendarDay','dayid','id');
    }

    public function slot(){
        return $this->belongsTo('App\Model\Slot','slot_id','id');
    }
}
