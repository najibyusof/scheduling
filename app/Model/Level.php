<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $table = 'level';
    protected $fillable=['code','name','description','building_id','isActive'];

    public function building(){
    	return $this->belongsTo('App\Model\Building');
    }

    public function room(){
    	return $this->hasMany('App\Model\Room','level_id','id');
    }
}
