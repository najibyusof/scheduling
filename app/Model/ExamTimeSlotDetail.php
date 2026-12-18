<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ExamTimeSlotDetail extends Model
{
    protected $table = 'exam_time_slot_details';
    protected $fillable = ['exam_time_slots_id','day_id','start_time'];

    public function timeslot(){
    	return $this->belongsTo('App\Model\ExamTimeSlot','exam_time_slots_id','id');
    }
}
