<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use App\Model\AcademicCalendar;
use App\Model\AcademicCalendarActivity;
use App\Model\AcademicCalendarBatch;
use App\Model\AcademicSession;
use App\Model\ActivityType;
use App\Model\EventOwner;
use App\Model\Program;
use App\Model\Batch;
use App\Model\CalendarHoliday;

class AcademicCalendarController extends BaseController
{
    public function getAcademicCalendarDetail(Request $request)
    {
        try
        {
            $program = Program::where('slim_id',$request->program_id)->first();
            $batch = Batch::where('slim_id',$request->batch_id)->first();
            $program_id = $program->id;

            $academicCalendar = AcademicCalendar::with('academicActivity','academicBatches')
                    ->when($program_id, function ($query) use ($program_id) {
                        return $query->where('program_id',$program_id);
                    })->when($batch->id, function ($query) use ($batch) {
                        return $query->whereHas('academicBatches', function ($que) use ($batch) {
                                return $que->where('batch_id', $batch->id);
                        });
                    })->first();


            if($academicCalendar)
            {
                $holiday = CalendarHoliday::with('holiday')->where('holiday_year',$academicCalendar->academic_calendar_year)->get();
                $arr = array('holiday' => $holiday, 'academicCalendar' => $academicCalendar);
                return $arr;
            }
            else
            {
                $arr = array('holiday' => null, 'academicCalendar' => null);
                return $arr;
            }

            }
        catch (\Exception $e){
            \Log::error($e);
            return $this->sendError('.',$e->getMessage(),500);
        }
    }
}
