<?php

namespace App\Model;

use App\Model\Room;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $table = 'room_types';
   	protected $fillable=['room_type_name','room_type_description','isActive'];

   	public function room()
   	{
   		return $this->belongsTo(Room::class);
   	}
}
