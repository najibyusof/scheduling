<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ClassesConstraints extends Model
{
    protected $table = 'classes_constraints';
    protected $fillable=['subject_id','timeslot_id','group_id','group_capacity','lecturer_id','teaching_learning_id','prefer_start_time','prefer_end_time','block_slot','same_day','status','reason','priority','combine_subject'];

    public function timeslot(){
        return $this->belongsTo('App\Model\TimeSlot','timeslot_id','id');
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

    public function teachinglearning(){
        return $this->belongsTo('App\Model\TeachingLearning','teaching_learning_id','id');
    }
}
