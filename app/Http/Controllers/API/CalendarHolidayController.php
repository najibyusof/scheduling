<?php

namespace App\Http\Controllers\API;

use App\Model\CalendarHoliday;
use App\Model\Year;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CalendarHolidayController extends Controller
{
    public function list() {
        try {
            $years = CalendarHoliday::all()->groupBy('holiday_year_id')->keys();
            $calendar_holidays = CalendarHoliday::all();

            $calendars = [];
            foreach($years as $year) {
                $holidays = [];
                $calendar_holidays = CalendarHoliday::where('holiday_year_id',$year)->get();
                foreach($calendar_holidays as $calendar_holiday) {
                    array_push($holidays,[
                        'holiday_name' => optional($calendar_holiday->holiday)->holiday_name,
                        'holiday_start_date' => $calendar_holiday->holiday_start_date->format('d-m-Y'),
                        'holiday_end_date' => $calendar_holiday->holiday_end_date->format('d-m-Y'),
                    ]);
                }
                $holidayyear = Year::find($year);
                array_push($calendars, [$holidayyear->year => $holidays]);
            }
            return $calendars;
            dd($calendars);

        } catch (\Exception $e) {
            \Log::error($e);
            return $this->sendError('.',$e->getMessage(),500);
        }
    }
}
