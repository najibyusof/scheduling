<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectTeachingLearning extends Model
{
   protected $table = 'subject_teaching_learnings';
   protected $fillable=['subject_id','teaching_learning_id'];

   public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
   }

   public function teachinglearning(){
    	return $this->belongsTo('App\Model\TeachingLearning','teaching_learning_id','id');
   }
}
