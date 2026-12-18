<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class AcademicCalendarActivity extends Model
{
    protected $table = 'academic_calendar_activity';
    protected $primaryKey = 'academic_calendar_activity_id';
    public $incrementing = false;
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    protected $fillable=['academic_calendar_activity_name','academic_calendar_activity_description','activity_type_id','start_date','end_date','event_owner_id'];

    public function academicCalendar(){
        return $this->belongsTo('App\Model\AcademicCalendar',"academic_calendar_id");
    }

    public function activityType(){
    	return $this->belongsTo('App\Model\ActivityType','activity_type_id','id');
    }

    public function eventOwner(){
        return $this->belongsTo('App\Model\EventOwner','event_owner_id','id');
    }
}
