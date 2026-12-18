<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Educator extends Model
{ 
   protected $table = 'educator';
   protected $fillable=['educator_name','educator_description','isActive'];

   public function subjectlecturer(){
    	return $this->hasMany('App\Model\SubjectLecturer', 'lecturer_id');
    }
}
