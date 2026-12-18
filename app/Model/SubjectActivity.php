<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectActivity extends Model
{
    protected $table = 'subject_activities';
    protected $fillable=['subject_id','patern_id','study_mode_id','activity_id','frequency'];

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
    }

    public function patern(){
        return $this->belongsTo('App\Model\Patern','patern_id','id');
    }

    public function studymode(){
        return $this->belongsTo('App\Model\studyMode','study_mode_id','id');
    }

    public function teachinglearning(){
    	return $this->belongsTo('App\Model\TeachingLearning','activity_id','id');
    }
}
