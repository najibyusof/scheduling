<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class BuildingZone extends Model
{
    protected $table = 'building_zones';
    protected $fillable=['code','name','description','isActive'];
    protected $appends = ['encrypt_id'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->id) ;
    }
}
