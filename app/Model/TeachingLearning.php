<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TeachingLearning extends Model
{
    protected $table = 'teaching_learnings';
    protected $fillable=['name','description','class_activity_id','slot_duration','slot_require','isActive'];

    public const ALLOWED_DURATIONS = [
        30, 60, 90, 120, 150, 180, 210, 240, 270, 300,
        330, 360, 390, 420, 450, 480, 510, 540, 570, 600,
    ];

    public function activity(){
    	return $this->belongsTo('App\Model\ClassActivity','class_activity_id','id');
    }
}
