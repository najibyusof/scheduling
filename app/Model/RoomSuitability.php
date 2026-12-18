<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class RoomSuitability extends Model
{
    protected $table = 'room_suitabilities';
    protected $fillable = ['room_id','suitability_id','capacity'];

    public function suitabilities(){
    	return $this->belongsTo('App\Model\Suitability','suitability_id','id');
    }

    public function rooms(){
    	return $this->belongsTo('App\Model\Room','room_id','id');
    }

}
