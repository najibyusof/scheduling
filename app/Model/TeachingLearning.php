<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TeachingLearning extends Model
{
    protected $table = 'teaching_learnings';
    protected $fillable=['name','description','class_activity_id','slot_duration','slot_require','isActive'];

    public function activity(){
    	return $this->belongsTo('App\Model\ClassActivity','class_activity_id','id');
    }
}
