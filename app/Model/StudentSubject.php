<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StudentSubject extends Model
{
    protected $table = 'student_subjects';
    protected $fillable = ['student_name','student_id','subject_id','program_id','subject_id'];

    public function subject(){
    	return $this->belongsTo('App\Model\Subject','subject_id','id');
    }

    public function program(){
        return $this->belongsTo('App\Model\Program','program_id','id');
    }
}
