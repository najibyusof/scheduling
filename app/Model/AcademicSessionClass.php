<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AcademicSessionClass extends Model
{
    protected $table = 'academic_session_classes';
    protected $fillable=['academicsession_id','group_id','group_capacity','lecturer_id','teaching_learning_id','frequency','isActive'];

   public function academicsession(){
        return $this->belongsTo('App\Model\AcademicSession','academicsession_id','id');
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
}
