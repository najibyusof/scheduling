<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ZoneBuilding extends Model
{
    protected $table = 'zone_buildings';
    protected $fillable=['buildingzone_id','building_id'];

    public function building(){
    	return $this->belongsTo('App\Model\Building','building_id','id');
    }

    public function zone(){
    	return $this->belongsTo('App\Model\BuildingZone','buildingzone_id','id');
    }
}
