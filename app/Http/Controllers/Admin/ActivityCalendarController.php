<?php

namespace App\Http\Controllers\Admin;
use App\Model\AcademicCalendar;
use App\Model\AcademicCalendarActivity;
use App\Model\ActivityType;
use App\Model\EventOwner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use PDF;
use Auth;
use Illuminate\Validation\ValidationException;

class ActivityCalendarController extends Controller
{
    //
     public function view(Request $request, $id = null)
    {
        $calendarId = null;
        if ($id !== null) {
            try {
                $calendarId = decrypt($id);
            } catch (\Throwable $e) {
                $calendarId = null;
            }
        }

        $academic = $calendarId !== null ? AcademicCalendar::find($calendarId) : null;
        $activitycalendars = $academic ? AcademicCalendarActivity::where('academic_calendar_id','=',$calendarId)->get() : collect();
        $activitytypes = ActivityType::all();
        $model = 'activitycalendar';

        if ($academic === null) {
            return view('activitycalendar.viewActivityCalendar',compact('activitycalendars','academic','activitytypes','model'));
        }

        if ($request->isMethod('POST')) {
            $activitycalendars = AcademicCalendarActivity::where('academic_calendar_id','=',$calendarId)
            ->when($request->name, function($query) use ($request) {
                return $query->where('academic_calendar_activity_name','LIKE','%'.$request->name.'%');
            })->when($request->acttype, function($query) use ($request) {
                return $query->where('activity_type_id',$request->acttype);
            })->when($request->start_date, function ($query) use ($request) {
                return $query->where('start_date', Carbon::createFromFormat('!d/m/Y', $request->start_date));
            })->when($request->end_date, function ($query) use ($request) {
                return $query->where('end_date', Carbon::createFromFormat('!d/m/Y', $request->end_date));
            })->get();

            $formData['name'] = $request->name;
            $formData['acttype'] = $request->acttype;
            $formData['start_date'] = $request->start_date;
            $formData['end_date'] = $request->end_date;
            return view('activitycalendar.viewActivityCalendar',compact('activitycalendars','academic','activitytypes','formData','model'));
        }
        return view('activitycalendar.viewActivityCalendar',compact('activitycalendars','academic','activitytypes','model'));
    }

    public function search(Request $request)
    {

    }

    public function create($id)
    {
        $academics = AcademicCalendar::find(decrypt($id));
        $activitytypes = ActivityType::select('id','activity_type_name','activity_type_description','activity_type_display_order')->where('isActive','=','Y')->orderBy('activity_type_name')->get();
        $eventowners = EventOwner::select('id','event_owner_name','event_owner_description')->where('isActive','=','Y')->get();
        $model = 'activitycalendar';
    	return view('activitycalendar.createActivityCalendar', compact('academics','activitytypes','eventowners', 'model'));
    }

    public function store($id, Request $request)
    {
        $validationRule = [
            'name'=> 'required',
            'acttype'=>'required',
            'eventowner'=>'required',
            'start_date'=>'required',
            'end_date'=>'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'acttype.required' => 'Field activity type is required',
            'eventowner.required' => 'Field event owner is required',
            'start_date.required' => 'Field start date is required',
            'end_date.required' => 'Field end date is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $startDate = Carbon::createFromFormat('d/m/Y', $request->start_date)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $request->end_date)->startOfDay();
        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'end_date' => 'End date cannot be less than start date.',
            ]);
        }

        $activity = new AcademicCalendarActivity;
        $activity->academic_calendar_activity_id = generateId('AT','academic_calendar_activity','academic_calendar_activity_id');
        $activity->activity_type_id = $request->acttype;
        $activity->event_owner_id = $request->eventowner;
        $activity->academic_calendar_activity_name = $request->name;
        $activity->academic_calendar_activity_description= $request->description;
        $activity->text_color = $request->text_color;
        $activity->start_date = $startDate;
        $activity->end_date = $endDate;
        $activity->academic_calendar_id = decrypt($id);
        $activity->save();

        auditTrail('Create','Academic Calendar','Activity Calendar',$activity->academic_calendar_activity_id,$activity->academic_calendar_activity_name.' ('.optional($activity->academicCalendar)->academic_calendar_name.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully add academic calendar activity']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $activitycalendar = AcademicCalendarActivity::find(decrypt($id));
        $activitytypes = ActivityType::all();
        $eventowners = EventOwner::all();
        $model = 'activitycalendar';
    	return view('activitycalendar.editActivityCalendar',compact('activitycalendar','activitytypes','eventowners','model'));
    }


    public function update($id,Request $request)
    {
        $validationRule = [
            'name'=> 'required',
            'acttype'=>'required',
            'eventowner'=>'required',
            'start_date'=>'required',
            'end_date'=>'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'acttype.required' => 'Field activity type is required',
            'eventowner.required' => 'Field event owner is required',
            'start_date.required' => 'Field start date is required',
            'end_date.required' => 'Field end date is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $startDate = Carbon::createFromFormat('d/m/Y', $request->start_date)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $request->end_date)->startOfDay();
        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'end_date' => 'End date cannot be less than start date.',
            ]);
        }

        $activity = AcademicCalendarActivity::find(decrypt($id));
        $activity->activity_type_id = $request->acttype;
        $activity->event_owner_id = $request->eventowner;
        $activity->academic_calendar_activity_name = $request->name;
        $activity->academic_calendar_activity_description= $request->description;
        $activity->text_color = $request->text_color;
        $activity->start_date = $startDate;
        $activity->end_date = $endDate;
        $activity->academic_calendar_id = decrypt($request->academic_calendar);
        $activity->save();

        auditTrail('Edit','Academic Calendar','Activity Calendar',$activity->academic_calendar_activity_id,$activity->academic_calendar_activity_name.' ('.optional($activity->academicCalendar)->academic_calendar_name.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update academic calendar activity']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
    	$activity = AcademicCalendarActivity::find(decrypt($request->id));
        try {
            auditTrail('Delete','Academic Calendar','Activity Calendar',$activity->academic_calendar_activity_id,$activity->academic_calendar_activity_name.' ('.optional($activity->academicCalendar)->academic_calendar_name.')',Auth::user()->users_id);

            $activity->delete();
            session(['successStatus' => 'Successfully remove academic calendar activity']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function viewAcademicActivity($id){
        $activitycalendars = AcademicCalendarActivity::where('academic_calendar_id','=',decrypt($id))->get()->groupBy('activity_type_id');
        $activitycalendarsKey = AcademicCalendarActivity::with(['activityType' => function($query) {
            $query->orderBy('activity_type_name','asc');
        }])->where('academic_calendar_id','=',decrypt($id))->get()->groupBy('activity_type_id')->keys();
        $academic = AcademicCalendar::find(decrypt($id));
        $activitytype = ActivityType::all()->keyBy('id');

        return view('activitycalendar.academicactivityexport',compact('activitycalendars','academic','activitycalendarsKey','activitytype'));
    }

    public function exportAcademicCalendar($id){
        $activitycalendars = AcademicCalendarActivity::where('academic_calendar_id','=',decrypt($id))->get();
        $academic = AcademicCalendar::find(decrypt($id));
        foreach($activitycalendars as $activitycalendar) {
            $start = $activitycalendar->start_date;
            $end = $activitycalendar->end_date;
            $diff = date_diff($start,$end)->days + 1;
            $diffs[$activitycalendar->academic_calendar_activity_id] = $diff;
        }
        $pdf = PDF::loadView('activitycalendar.academiccalendarexport',compact('activitycalendars','academic','diffs'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('AcademicCalendar.pdf');
    }

    public function exportAcademicActivityStudent($id){
        $activitycalendars = AcademicCalendarActivity::where('academic_calendar_id',decrypt($id))->where('student_visible','Y')->get()->groupBy('activity_type_id');
        $activitycalendarsKey = AcademicCalendarActivity::with(['activityType' => function($query) {
            $query->orderBy('activity_type_name','asc');
        }])->where('academic_calendar_id','=',decrypt($id))->get()->groupBy('activity_type_id')->keys();
        $academic = AcademicCalendar::find(decrypt($id));
        $activitytype = ActivityType::all()->keyBy('id');
        $pdf = PDF::loadView('activitycalendar.academicactivitystudentexport',compact('activitycalendars','academic','activitycalendarsKey','activitytype'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('AcademicCalendar.pdf');
    }

    public function exportAcademicActivity($id){
        $activitycalendars = AcademicCalendarActivity::where('academic_calendar_id',decrypt($id))->get()->groupBy('activity_type_id');
        $activitycalendarsKey = AcademicCalendarActivity::with(['activityType' => function($query) {
            $query->orderBy('activity_type_name','asc');
        }])->where('academic_calendar_id','=',decrypt($id))->get()->groupBy('activity_type_id')->keys();
        $academic = AcademicCalendar::find(decrypt($id));
        $activitytype = ActivityType::all()->keyBy('id');
        $pdf = PDF::loadView('activitycalendar.academicactivityexport',compact('activitycalendars','academic','activitycalendarsKey','activitytype'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('AcademicCalendar.pdf');
    }

    public function programCalendarActivity(Request $request){
        $academic = AcademicCalendar::where('program_id','=',$request->program)->select('academic_calendar_id')->get();
        $data = AcademicCalendarActivity::select('academic_calendar_activity_name','academic_calendar_activity_id','academic_calendar_activity_description','start_date','end_date')->where('activity_type_id','=',2)->whereIn('academic_calendar_id',$academic)->get();
        return response()->json($data);
    }

    public function getStartEndDate(Request $request){
        $data = AcademicCalendarActivity::find($request->id);
        return response()->json($data);
    }

    public function updateStatus(Request $request)
    {
         $academic_activity = AcademicCalendarActivity::find(decrypt($request->id));

        $academic_activity->isActive = $request->status;

        try {
                $academic_activity->save();
                session(['successStatus' => 'Successfully update status academic activity type']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    public function updateStudentVisible(Request $request)
    {
        $academic_activity = AcademicCalendarActivity::find(decrypt($request->id));

        $academic_activity->student_visible = $request->status;

        try {
            $academic_activity->save();

            auditTrail('Edit student visible','Academic Calendar','Activity Calendar',$academic_activity->academic_calendar_activity_id,$academic_activity->academic_calendar_activity_name.' ('.optional($activity->academicCalendar)->academic_calendar_name.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status academic activity type']);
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
