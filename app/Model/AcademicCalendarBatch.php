<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AcademicCalendarBatch extends Model
{
    protected $table = 'academic_calendar_batches';
    protected $fillable=['academic_calendar_id','batch_id'];

    public function academic(){
    	return $this->belongsTo('App\Model\AcademicCalendar','academic_calendar_id','academic_calendar_id');
    }

    public function batches(){
    	return $this->belongsTo('App\Model\Batch','batch_id','id');
    }
}
