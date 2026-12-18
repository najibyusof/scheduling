<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    protected $table = 'slots';
    protected $fillable=['time_slot_id','start_time','end_time','isActive'];

    public function timeslot(){
    	return $this->belongsTo('App\Model\TimeSlot','time_slot_id','id');
    }
}
