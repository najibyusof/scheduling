<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Room;
use App\Model\CombineRoom;

class CombineRoomList extends Model
{
    protected $table = 'combine_room_lists';
    protected $appends = ['encrypt_id'];
    protected $fillable=['id','combine_room_id','room_id'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->id) ;
    }

    public function combineroom(){
    	return $this->belongsTo(CombineRoom::class,'combine_room_id','id');
    }

    public function room(){
    	return $this->belongsTo(Room::class,'room_id','id');
    }
}
