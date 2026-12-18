<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\CalendarDay;

class LecturerTrackBlockSlot extends Model
{
    protected $table = 'lecturer_track_block_slots';

    public function tday(){
    	return $this->belongsTo(CalendarDay::class,'day_id','id');
    }
}
