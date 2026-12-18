<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ClassStudentGroup extends Model
{
    protected $table = 'class_student_groups';
    protected $fillable=['class_id','group_id'];

    public function classes(){
    	return $this->belongsTo('App\Model\Class_','class_id','id');
   	}

   	public function groups(){
    	return $this->belongsTo('App\Model\Group','group_id','id');
    }
}
