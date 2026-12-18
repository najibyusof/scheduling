<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Class_;
use App\Model\LecturerWeek;
use App\User;

class ClassLecturer extends Model
{
    protected $table = 'class_lecturer';

    public function lecturer(){
    	return $this->belongsTo(User::class,'users_id','users_id');
    }

    public function class(){
    	return $this->belongsTo(Class_::class,'classes_id','id');
    }

    public function startlecturerweek(){
    	return $this->belongsTo(LecturerWeek::class,'start_week','id');
    }

    public function endlecturerweek(){
    	return $this->belongsTo(LecturerWeek::class,'end_week','id');
    }
}
