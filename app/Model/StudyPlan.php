<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StudyPlan extends Model
{
    protected $table = 'study_plans';
    protected $fillable=['study_plan_code','study_plan_name','study_plan_description','program_id','isActive'];

    public function program(){
    	return $this->belongsTo('App\Model\Program','program_id','id');
    }

    public function studyplandetail()
    {
    	return $this->hasMany('App\Model\StudyPlanDetail','study_plan_id','id');
    }
}
