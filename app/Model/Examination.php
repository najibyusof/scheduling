<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    protected $table = 'examinations';
    protected $primaryKey = 'examinations_id';
    public $incrementing = false;
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    protected $fillable = ['name','description','program_id','academic_calendar_activity_id','campus_id','exam_time_slot_id','start_date','end_date','created_by'];


    public function campus(){
    	return $this->belongsTo('App\Model\Campus','campus_id','id');
    }

    public function program(){
        return $this->belongsTo('App\Model\Program','program_id','id');
    }

    public function CalendarActivity(){
        return $this->belongsTo('App\Model\AcademicCalendarActivity','academic_calendar_activity_id','academic_calendar_activity_id');
    }

    public function examtimeslot(){
    	return $this->belongsTo('App\Model\ExamTimeSlot','exam_time_slot_id','id');
    }
}
