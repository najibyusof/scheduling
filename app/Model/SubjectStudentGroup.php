<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectStudentGroup extends Model
{
    protected $table = 'subject_student_groups';
   protected $fillable=['subject_id','academic_session_id','group_id','group_capacity','lecturer_id','teaching_learning_id','frequency','isActive'];

   public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
   }

   public function group(){
    	return $this->belongsTo('App\Model\Group','group_id','id');
   }

   public function lecturer(){
    	return $this->belongsTo('App\Model\Educator','lecturer_id','id');
   }

   public function teachinglearning(){
    	return $this->belongsTo('App\Model\TeachingLearning','teaching_learning_id','id');
   }

   public function academicsessions(){
      return $this->belongsTo('App\Model\AcademicSession','academic_session_id','id');
   }
}
