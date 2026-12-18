<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ClassRoomSuitabilities extends Model
{
    protected $table = 'class_room_suitabilities';
    protected $fillable = ['classes_id', 'suitabilities_id'];

    public function classes(){
        return $this->belongsTo('App\Model\Class_','classes_id','id');
    }

    public function suitability(){
        return $this->belongsTo('App\Model\Suitability','suitabilities_id','id');
    }
}
