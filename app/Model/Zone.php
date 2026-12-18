<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    protected $table = 'zone';
    protected $fillable=['code','name','description','isActive'];

    public function zonecampus(){
    	return $this->hasMany('App\Model\ZoneCampus','zone_id','id');
    }

    public function building(){
    	return $this->hasMany('App\Model\Building','zone_id','id');
    }

    public function program(){
    	return $this->hasMany('App\Model\Program','faculty_id','id');
    }

    public function subject(){
    	return $this->hasMany('App\Model\Subject','faculty_id','id');
    }
    public function group(){
    	return $this->hasMany('App\Model\Group','user_faculty_id','id');
    }
}
