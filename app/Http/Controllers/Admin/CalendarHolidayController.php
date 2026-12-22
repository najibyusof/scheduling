<?php

namespace App\Http\Controllers\Admin;
Use App\Model\CalendarHoliday;
Use App\Model\CalendarHolidayState;
use App\Model\Holiday;
Use App\Model\State;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use PDF;
use App\Model\Year;
use App\Models;

class CalendarHolidayController extends Controller
{
    public function view_detail($id, Request $request)
    {
        $calendarholiday = CalendarHoliday::where('holiday_year_id','=',decrypt($id)) ->get();
        $model = Models::where('sub_components','calendarholiday')->first();
        $year = Year::find(decrypt($id));
        $holidayyearid = decrypt($id);
        if ($request->isMethod('POST')) {
            $name = $request->name;
            $calendarholiday = CalendarHoliday::when($name, function ($query) use ($name) {
                return $query->whereHas('holiday', function ($que) use ($name) {
                    return $que->where('holiday_name', 'LIKE', "%" . $name . "%");
                });
            })->when($request->start_date, function ($query) use ($request) {
                return $query->where('holiday_start_date', Carbon::createFromFormat('!d/m/Y', $request->start_date));
            })->when($request->end_date, function ($query) use ($request) {
                return $query->where('holiday_end_date', Carbon::createFromFormat('!d/m/Y', $request->end_date));
            })->when($request->status, function ($query) use ($request) {
                return $query->where('isActive', $request->status);
            })->when($request->holidayyearid, function ($query) use ($request) {
                return $query->where('holiday_year_id', $request->holidayyearid);
            })->get();
            $formData['name'] = $request->name;
            $formData['year'] = $request->year;
            $formData['start_date'] = $request->start_date;
            $formData['end_date'] = $request->end_date;
            $formData['status'] = $request->status;

            return view('calendarHoliday.view_calendar_holiday',compact('calendarholiday','formData','holidayyearid','year','model'));
        }
        return view('calendarHoliday.view_calendar_holiday',compact('calendarholiday','holidayyearid','year','model'));
    }

    public function view()
    {
        $years = Year::get();
        $model = 'calendarholiday';
        return view('calendarHoliday.view_year_calendar_holiday',compact('years','model'));
    }

    public function create($id)
    {
        $holidays = Holiday::select('id','holiday_name','holiday_description')->where('isActive','=','Y')->orderBy('holiday_name')->get();
        $states = State::get();
        $year = Year::find(decrypt($id));
        $model = 'calendarholiday';
        return view('calendarHoliday.create_calendar_holiday',compact('holidays','states', 'year','model'));
    }

    public function store(Request $request)
    {
        $validationRule = [
            'holidayid'=> 'required',
            'holidayyear'=>'required',
            'startdate'=>'required|date_format:"d/m/Y"',
            'enddate'=>'required|date_format:"d/m/Y"',
            'stateid'=>'required',
        ];

        $validationMessage = [
            'holidayid.required' => 'Field holiday is required',
            'holidayyear.required' => 'Field year is required',
            'startdate.required' => 'Field start date is required',
            'startdate.date_format' => 'Field start date format must be d/m/y',
            'enddate.required' => 'Field end date is required',
            'enddate.date_format' => 'Field end date format must be d/m/y',
            'enddate.after_or_equal' => 'Field end date must be after equal or after start date',
            'stateid.required' => 'Field state is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $startDate = Carbon::createFromFormat('d/m/Y', $request->startdate)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $request->enddate)->startOfDay();
        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'enddate' => 'End date cannot be less than start date.',
            ]);
        }

        $checker = CalendarHoliday::when($request->holidayid, function ($query) use ($request){
            return $query->where('holiday_id',$request->holidayid);
        })->when($request->holidayyear, function ($query) use ($request){
            return $query->where('holiday_year_id',$request->holidayyear);
        })->get();

        if(!$checker->isEmpty()){

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Data already existed.'],
            ), 422);
        }
        else{

            $calholiday = new CalendarHoliday;
            $calholiday->calendar_holiday_id = generateId('CH','calendar_holiday','calendar_holiday_id');
            $calholiday->holiday_year_id = $request->holidayyear;
            $calholiday->holiday_start_date = $startDate;
            $calholiday->holiday_end_date = $endDate;
            $calholiday->holiday_id = $request->holidayid;
            $calstate = $request->stateid;
            $calholiday->save();

            foreach ($calstate as $calstates) {
                $calholidaystate= new CalendarHolidayState;
                $calholidaystate->calendar_holiday_state_id = generateId('CS','calendar_holiday_state','calendar_holiday_state_id');
                $calholidaystate->calendar_holiday_id = $calholiday->calendar_holiday_id;
                $calholidaystate->state_code = $calstates;
                $calholidaystate->save();
            }
        }

        auditTrail('Create','Academic Calendar','Calendar Holiday',$calholiday->calendar_holiday_id,optional($calholiday->year)->year.' ('.$calholiday->holiday_year_id.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully add holiday']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $calholiday = CalendarHoliday::find(decrypt($id));
        $holiday = Holiday::get();
        $state = State::get();
        $year = Year::where('id',$calholiday->holiday_year_id)->first();
        $calholidaystate = CalendarHolidayState::where('calendar_holiday_id','=',decrypt($id)) ->get();
        $model = 'calendarholiday';
        return view('calendarHoliday.edit_calendar_holiday',compact('holiday','state','calholiday','calholidaystate', 'year','model'));
    }


    public function update($id,Request $request)
    {

        $validationRule = [
            'holidayid'=> 'required',
            'holidayyear'=>'required',
            'startdate'=>'required|date_format:"d/m/Y"',
            'enddate'=>'required|date_format:"d/m/Y"',
            'stateid'=>'required',
        ];

        $validationMessage = [
            'holidayid.required' => 'Field holiday is required',
            'holidayyear.required' => 'Field year is required',
            'startdate.required' => 'Field start date is required',
            'startdate.date_format' => 'Field start date format must be d/m/y',
            'enddate.required' => 'Field end date is required',
            'enddate.date_format' => 'Field end date format must be d/m/y',
            'enddate.after_or_equal' => 'Field end date must be after equal or after start date',
            'stateid.required' => 'Field year is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $startDate = Carbon::createFromFormat('d/m/Y', $request->startdate)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $request->enddate)->startOfDay();
        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'enddate' => 'End date cannot be less than start date.',
            ]);
        }

        $calholiday = CalendarHoliday::find(decrypt($id));

        $calholiday->holiday_id = $request->holidayid;
        $calholiday->holiday_year_id = $request->holidayyear;
        $calholiday->holiday_start_date= $startDate;
        $calholiday->holiday_end_date = $endDate;
        $calstate= $request->stateid;
        $calholiday->save();
        $calholidaystate= CalendarHolidayState::where('calendar_holiday_id','=',decrypt($id));
        $calholidaystate->delete();

        foreach ($calstate as $calstates) {
            $calholidaystate= new CalendarHolidayState;
            $calholidaystate->calendar_holiday_state_id = generateId('CS','calendar_holiday_state','calendar_holiday_state_id');
            $calholidaystate->calendar_holiday_id = $calholiday->calendar_holiday_id;
            $calholidaystate->state_code = $calstates;
            $calholidaystate->save();
        }

        auditTrail('Edit','Academic Calendar','Calendar Holiday',$calholiday->calendar_holiday_id,optional($calholiday->year)->year.' ('.$calholiday->holiday_year_id.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update holiday']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
        $calendarholiday = CalendarHoliday::find(decrypt($request->id));
        try {
            auditTrail('Delete','Academic Calendar','Calendar Holiday',$calendarholiday->calendar_holiday_id,optional($calendarholiday->year)->year.' ('.$calendarholiday->holiday_year_id.')',Auth::user()->users_id);

            $calendarholiday->calendarholidaystate()->delete();
            $calendarholiday->delete();
            session(['successStatus' => 'Successfully remove holiday']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function exportcalendar(){
        $datas = getCalendarHoliday(2018);
        $pdf = PDF::loadView('calendarExport',compact('datas'));
        return $pdf->download('CalendarHoliday.pdf');
    }

    public function duplicate()
    {
        $years = Year::all();
        return view('calendarHoliday.duplicate_calendar_holiday', compact('years'));
    }

    public function storeduplicate(Request $request)
    {
        $validationRule = [
            'fromyear'=> 'required',
            'toyear'=> 'required'
        ];

        $validationMessage = [
            'fromyear.required' => 'Field from year is required',
            'toyear.required' => 'Field to year is required'
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $fromyear = CalendarHoliday::where('holiday_year_id', $request->fromyear)->get();
        $toyear = CalendarHoliday::where('holiday_year_id', $request->toyear)->get();

        foreach($toyear as $year_to_duplicate){
            $calstate = CalendarHolidayState::where('calendar_holiday_id',$year_to_duplicate->calendar_holiday_id)->delete();
            $year_to_duplicate->delete();
        }

        foreach ($fromyear as $year_for_duplicate) {
            $calholiday = new CalendarHoliday;
            $calholiday->calendar_holiday_id = generateId('CH','calendar_holiday','calendar_holiday_id');
            $calholiday->holiday_year_id = $request->toyear;
            $calholiday->holiday_start_date = $year_for_duplicate->holiday_start_date;
            $calholiday->holiday_end_date = $year_for_duplicate->holiday_end_date;
            $calholiday->holiday_id = $year_for_duplicate->holiday_id;
            $calholiday->save();

            $fromcalstates = CalendarHolidayState::where('calendar_holiday_id', $year_for_duplicate->calendar_holiday_id)->get();

            foreach ($fromcalstates as $cal_state_for_duplicate) {
                $calholidaystate= new CalendarHolidayState;
                $calholidaystate->calendar_holiday_state_id = generateId('CS','calendar_holiday_state','calendar_holiday_state_id');
                $calholidaystate->calendar_holiday_id = $calholiday->calendar_holiday_id;
                $calholidaystate->state_code = $cal_state_for_duplicate->state_code;
                $calholidaystate->save();
            }
        }

        auditTrail('Duplicate','Academic Calendar','Calendar Holiday',$calholiday->calendar_holiday_id,optional($calholiday->year)->year.' ('.$calholiday->holiday_year_id.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully add holiday']);
        return response()->json(array('success' => true));
    }

    public function updateStatus(Request $request)
    {
        $calholiday = CalendarHoliday::find(decrypt($request->id));

        $calholiday->isActive = $request->status;

        try {
            $calholiday->save();

            auditTrail('Edit status','Academic Calendar','Calendar Holiday',$calholiday->calendar_holiday_id,optional($calholiday->year)->year.' ('.$calholiday->holiday_year_id.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status calendar holiday']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

}
