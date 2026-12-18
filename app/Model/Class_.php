<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Class_ extends Model
{
    protected $table = 'classes';
    protected $appends = ['encrypt_id'];
    protected $fillable=['subject_id','study_mode_id','classes_code','classes_name','classes_description','teaching_learning_id','frequency','capacity','academicsession_id','lecturer_id','faculty_id','campus_id','isActive'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->id) ;
    }

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
   	}

    public function studymode(){
        return $this->belongsTo('App\Model\studyMode','study_mode_id','id');
    }

    public function teachinglearning(){
    	return $this->belongsTo('App\Model\TeachingLearning','teaching_learning_id','id');
    }

    public function academicsessions(){
        return $this->belongsTo('App\Model\AcademicSession','academicsession_id','id');
    }

    public function lecturer(){
        return $this->belongsTo('App\User','lecturer_id','users_id');
    }

    public function classroomsuitabilities(){
        return $this->hasMany('App\Model\ClassRoomSuitabilities', 'classes_id', 'id');
    }
    public function faculty(){
        return $this->belongsTo('App\Model\Zone','faculty_id','id');
    }

    public function campus(){
        return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function studentgroup(){
        return $this->hasMany('App\Model\ClassStudentGroup', 'class_id', 'id');
    }

    public function classconstraint(){
        return $this->hasMany('App\Model\ClassesConstraint', 'class_id', 'id');
    }
}
