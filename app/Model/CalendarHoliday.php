<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CalendarHoliday extends Model
{
    //
    public $table ='calendar_holiday';
    public $primaryKey ='calendar_holiday_id';
    public $timestamps = false;
    public $incrementing = false;
    protected $casts = [
        'holiday_start_date' => 'date',
        'holiday_end_date' => 'date',
    ];
    protected $fillable =['holiday_id','holiday_year_id','holiday_start_date','holiday_end_date'];

    public function holiday()
    {
    	return $this->belongsTo('App\Model\Holiday');
    }

    public function calendarholidaystate()
    {
    	return $this->hasMany('App\Model\CalendarHolidayState','calendar_holiday_id','calendar_holiday_id');
    }

    public function year()
    {
        return $this->hasOne('App\Model\Year','id','holiday_year_id');
    }

    public function getHolidayYearId()
    {
        return $this->belongsTo('App\Model\Year');
    }

}
