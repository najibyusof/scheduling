<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SubjectExamPaper extends Model
{
    protected $table = "subject_exam_papers";
    protected $fillable=['subject_id','paper_code','paper_name','duration','isActive'];

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
   }
}
