<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'room';
    protected $appends = ['encrypt_id'];
    protected $fillable=['code','name','description','level_id','building_id','capacity','suitability_id','isActive','faculty_id'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->id) ;
    }

    public function level(){
    	return $this->belongsTo('App\Model\Level','level_id','id');
    }

    public function building(){
    	return $this->belongsTo('App\Model\Building','building_id','id');
    }

    public function suitability(){
    	return $this->belongsTo('App\Model\Suitability','suitability_id','id');
    }

    public function roomType(){
        return $this->belongsTo('App\Model\RoomType','room_type_id','id');
    }

    public function zone(){
    	return $this->belongsTo('App\Model\Zone','faculty_id','id');
    }

    public function combineRoom(){
        return $this->hasMany(CombineRoomList::class, 'room_id','id');
    }
}
