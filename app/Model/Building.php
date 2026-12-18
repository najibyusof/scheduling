<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $table = 'building';
    protected $fillable=['code','name','description','zone_id','campus_id','isActive'];

    public function zone(){
    	return $this->belongsTo('App\Model\Zone', 'zone_id', 'id');
    }

    public function campus(){
        return $this->belongsTo('App\Model\Campus', 'campus_id', 'id');
    }

	public function level(){
    	return $this->hasMany('App\Model\Level','building_id','id');
    }

    public function room(){
        return $this->hasMany('App\Model\Room','room_id','id');
    }
}
