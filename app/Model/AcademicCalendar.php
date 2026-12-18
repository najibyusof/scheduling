<?php

namespace App\Model;

use App\Model\Year;
use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    protected $table = 'academic_calendar';
    protected $primaryKey = 'academic_calendar_id';
    public $incrementing = false;
    protected $fillable=['academic_calendar_name','academic_calendar_description','academic_calendar_year_id','academic_session_id','isActive'];

    public function academicSession(){
    	return $this->belongsTo('App\Model\AcademicSession','academic_session_id','id');
    }

    public function year(){
    	return $this->belongsTo(Year::class,'academic_calendar_year_id','id');
    }

    public function programme(){
    	return $this->belongsTo('App\Model\Program','program_id','id');
    }

    public function academicBatches(){
        return $this->hasMany('App\Model\AcademicCalendarBatch','academic_calendar_id','academic_calendar_id');
    }

    public function academicActivity(){
        return $this->hasMany('App\Model\AcademicCalendarActivity','academic_calendar_id','academic_calendar_id');
    }
}
