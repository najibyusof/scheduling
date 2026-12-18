<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class LecturerSpecificRoom extends Model
{
    private $tables = 'lecturer_specific_rooms';
    protected $fillable=['lecturer_configs_id','room_id','reason'];

    public function config(){
    	return $this->belongsTo('App\Model\LecturerConfig','lecturer_configs_id','lecturer_configs_id');
    }

    public function room(){
    	return $this->belongsTo('App\Model\Room','room_id','id');
    }
}
