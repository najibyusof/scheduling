<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LecturerCourse extends Model
{
    protected $table = 'lecturer_courses';
    public $incrementing = false;
    protected $fillable=['lecturer_configs_id','course_id'];

    public function lecturerconfig(){
    	return $this->belongsTo('App\Model\LecturerConfig');
    }

    public function course(){
    	return $this->belongsTo('App\Model\Course');
    }
}
