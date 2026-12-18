<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CalendarHolidayState extends Model
{
    //
    public $table = 'calendar_holiday_state';
    public $primaryKey ='calendar_holiday_state_id';
    public $timestamps = false;
    protected $fillable =['calendar_holiday_id','state_code'];

    public function calendarholidays()
    {
    	return $this->belongsTo('App\Model\CalendarHoliday');
    }

    public function states()
    {
    	return $this->belongsTo('App\Model\State');
    }
}
