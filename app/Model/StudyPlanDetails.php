<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StudyPlanDetails extends Model
{
    protected $table = 'study_plan_details';
    protected $fillable=['study_plan_id','semester_id','subject_id','isActive'];

    public function studyPlan(){
    	return $this->belongsTo('App\Model\StudyPlan','study_plan_id','id');
    }

    public function semester(){
    	return $this->belongsTo('App\Model\Semester','semester_id','id');
    }

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
    }
}
