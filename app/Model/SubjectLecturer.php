<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectLecturer extends Model
{
   protected $table = 'subject_lecturers';
   protected $fillable=['subject_id','lecturer_id','class_activity_id','isActive'];

   public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
   }

   public function lecturer(){
    	return $this->belongsTo('App\Model\UserRole','lecturer_id','users_id');
   }

   public function teachinglearning(){
    	return $this->belongsTo('App\Model\ClassActivity','class_activity_id','id');
   }
}
