<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    protected $table = 'campus';
    protected $fillable=['state_id','code','name','description','isActive'];

    public function state(){
    	return $this->belongsTo('App\Model\State','state_id','id');
    }

    public function zonecampus(){
    	return $this->hasMany('App\Model\ZoneCampus','campus_id','id');
    }

    public function department(){
    	return $this->hasMany('App\Model\Department','campus_id','id');
    }

    public function building(){
    	return $this->hasMany('App\Model\Building','campus_id','id');
    }
    public function group(){
    	return $this->hasMany('App\Model\Group','campus_id','id');
    }
}
