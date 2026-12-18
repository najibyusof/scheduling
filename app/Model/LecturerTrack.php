<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Zone;
use App\Model\LecturerTrackBlockSlot;

class LecturerTrack extends Model
{
    protected $table = 'lecturer_tracks';
	protected $appends = ['encrypt_id'];
    
    public function getEncryptIdAttribute()
	{
		return encrypt($this->id) ;
    }
    public function faculty(){
    	return $this->belongsTo(Zone::class,'lecturer_track_faculty_id','id');
    }
    public function blockslots(){
    	return $this->hasMany(LecturerTrackBlockSlot::class,'lecturer_track_id','id');
    }
}
