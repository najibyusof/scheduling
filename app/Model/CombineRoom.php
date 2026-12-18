<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Room;

class CombineRoom extends Model
{
    protected $table = 'combine_room';
    protected $appends = ['encrypt_id'];
    protected $fillable=['id','combine_room_code','combine_room_name','start_date','end_date','combined_room','campus_id','faculty_id'];

    public function getEncryptIdAttribute()
	{
		return encrypt($this->id) ;
    }

    public function room(){
    	return $this->belongsTo(Room::class,'room_id','id');
    }
}
