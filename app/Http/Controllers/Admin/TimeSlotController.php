<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\TimeSlot;
use App\Model\TimeSlotWeekend;
use App\Model\TimeslotRecess;
use App\Model\Campus;
use App\Model\Patern;
use App\Model\CalendarDay;
use App\Model\Slot;
use App\Model\studyMode;
use Validator;
use Carbon\Carbon;
use Auth;
use App\Models;

class TimeSlotController extends Controller
{
    public function view(){
        switch (Auth::user()->rolesession->name){
            case 'Admin':
                $timeslots = TimeSlot::all();
                break;
            case 'HEA Administrator':
                $timeslots = TimeSlot::all();
                break;
            case 'AR Campus':
                $timeslots = TimeSlot::where('campus_id',Auth::user()->campussession->id)->get();
                break;
            case 'AR Faculty':
                $timeslots = TimeSlot::where('campus_id',Auth::user()->campussession->id)->get();
                break;
            case 'Timetable Committee':
                $timeslots = TimeSlot::where('campus_id',Auth::user()->campussession->id)->get();
                break;
        }

        $slots = Slot::get();
        $model = Models::where('sub_components','timeslot')->first();
    	return view('timeslot.viewTimeSlot',compact('timeslots','slots','model'));
    }

    public function create(){
        switch (Auth::user()->rolesession->name){
            case 'Admin':
                $campus = Campus::orderBy('code')->get();
                break;
            case 'HEA Administrator':
                $campus = Campus::orderBy('code')->get();
                break;
            case 'AR Campus':
                $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                break;
            case 'AR Faculty':
                $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                break;
        }

        $sdays = CalendarDay::all();
        $paterns = Patern::all();
        $modes = studyMode::orderBy('study_mode_code','ASC')->get();
        $model = 'timeslot';
    	return view('timeslot.createTimeSlot', compact('campus','sdays','paterns','modes','model'));
    }

    public function edit($id){
        switch (Auth::user()->rolesession->name){
            case 'Admin':
                $campus = Campus::orderBy('code')->get();
                break;
            case 'HEA Administrator':
                $campus = Campus::orderBy('code')->get();
                break;
            case 'AR Campus':
                $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                break;
            case 'AR Faculty':
                $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                break;
        }

    	$timeslots = TimeSlot::find(decrypt($id));
        $sdays = CalendarDay::all();
        $paterns = Patern::all();
        $weekends = TimeSlotWeekend::where('timeslot_id','=',$timeslots->id)->get();
        $rehats = TimeslotRecess::where('timeslot_id','=',$timeslots->id)->orderBy('day_id','ASC')->get();
        $slots = Slot::where('time_slot_id','=',$timeslots->id)->get();
        $modes = studyMode::orderBy('study_mode_code','ASC')->get();
        $model = 'timeslot';
    	return view('timeslot.editTimeSlot',compact('timeslots','campus','sdays','paterns','weekends','rehats','slots','modes','model'));
    }

    public function viewdetail($id){
        $timeslots = TimeSlot::find(decrypt($id));
        $campus = Campus::all();
        $sdays = CalendarDay::all();
        $paterns = Patern::all();
        $weekends = TimeSlotWeekend::where('timeslot_id','=',$timeslots->id)->get();
        $rehats = TimeslotRecess::where('timeslot_id','=',$timeslots->id)->orderBy('day_id','ASC')->get();
        $slots = Slot::where('time_slot_id','=',$timeslots->id)->get();
        return view('timeslot.viewTimeSlotDetail',compact('timeslots','campus','sdays','paterns','weekends','rehats','slots'));
    }

    public function delete(Request $request){
    	try {
            $timeslots = TimeSlot::find(decrypt($request->id));
            $weekend = TimeSlotWeekend::where('timeslot_id','=',$timeslots->id);
            $rehat = TimeslotRecess::where('timeslot_id','=',$timeslots->id);

            auditTrail('Delete','Timetable Management','Time Slot',$timeslots->id,$timeslots->name,Auth::user()->users_id);

            $weekend->delete();
            $rehat->delete();
            $timeslots->delete();
            session(['successStatus' => 'Successfully remove time slot']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    /**
     * Update the specified resource status
     *
     */
 	public function updateStatus(Request $request)
    {
        $timeslot = TimeSlot::find(decrypt($request->id));
        $timeslot->isActive = $request->status;
        $timeslot->save();

        auditTrail('Edit status','Timetable Management','Time Slot',$timeslot->id,$timeslot->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update time slot status']);
        return response()->json(array('success' => true));
    }

    /**
     * Store a newly created resource in storage.
     *
     */
    public function store(Request $request)
    {
        $validationRule = [
            'name' => 'required|unique:timeslot,name',
            'studymode' => 'required',
            'campus' => 'required',
            'start_time' => 'required|before:end_time',
            'end_time' => 'required|after:start_time',
            'start_day' => 'required',
            'end_day' => 'required',
            'duration' => 'required',
            'patern' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'studymode.required' => 'Field study mode required',
            'campus.required' => 'Field campus is required',
            'start_time.required' => 'Field start time is required',
            'end_time.required' => 'Field end time is required',
            'start_day.required' => 'Field start day is required',
            'end_day.required' => 'Field end day is required',
            'duration.required' => 'Field duration is required',
            'patern.required' => 'Field patern is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);
        $check_duplicate = TimeSlot::where('study_mode_id', $request->studymode)->where('campus_id', $request->campus)->get();

        if(!$check_duplicate->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Data already existed.'],
            ), 422);
        }
        else{
            $timeslot = new TimeSlot;
            $timeslot->name = $request->name;
            $timeslot->study_mode_id = $request->studymode;
            $timeslot->campus_id = $request->campus;
            $timeslot->start_time = $request->start_time;
            $timeslot->end_time = $request->end_time;
            $timeslot->start_day = $request->start_day;
            $timeslot->end_day = $request->end_day;
            $timeslot->duration = $request->duration;
            $timeslot->patern = $request->patern;
            $timeslot->save();

            $chkWeekends = $request->chkWeekend;
            $tSlot = Timeslot::select('id')->orderBy('id','desc')->first();

            if (isset($chkWeekends) && $chkWeekends!=null){
                foreach ($chkWeekends as $cWeekend){
                    $weekend = new TimeSlotWeekend;
                    $weekend->timeslot_id = $tSlot->id;
                    $weekend->weekend_id = $cWeekend;
                    $weekend->save();
                }
            }

            if(!is_null($request->recess)){
                $recess = $request->recess;
                $arrRecess = explode("|",$recess);

                for($r=0;$r<count($arrRecess);$r++){
                    $temp = explode("~",$arrRecess[$r]);
                    $_recess = new TimeSlotRecess;
                    $_recess->timeslot_id = $tSlot->id;
                    $_recess->day_id = $temp[0];
                    $_recess->start_time = $temp[1];
                    $_recess->end_time = $temp[2];
                    $_recess->save();
                }
            }
        }

        auditTrail('Create','Timetable Management','Time Slot',$timeslot->id,$timeslot->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully add time slot']);
        return response()->json(array('success' => true));
    }

    /**
     * Update the specified resource in storage.
     *
     */
    public function update(Request $request, $id)
    {
        $validationRule = [
            'name' => 'required',
            'studymode' => 'required',
            'campus' => 'required',
            'start_time' => 'required|before:end_time',
            'end_time' => 'required|after:start_time',
            'start_day' => 'required',
            'end_day' => 'required',
            'duration' => 'required',
            'patern' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'studymode.required' => 'Field study mode required',
            'campus.required' => 'Field campus is required',
            'start_time.required' => 'Field start time is required',
            'end_time.required' => 'Field end time is required',
            'start_day.required' => 'Field start day is required',
            'end_day.required' => 'Field end day is required',
            'duration.required' => 'Field duration is required',
            'patern.required' => 'Field patern is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $timeslot = TimeSlot::find(decrypt($id));
        $timeslot->name = $request->name;
        $timeslot->study_mode_id = $request->studymode;
        $timeslot->campus_id = $request->campus;
        $timeslot->start_time = $request->start_time;
        $timeslot->end_time = $request->end_time;
        $timeslot->start_day = $request->start_day;
        $timeslot->end_day = $request->end_day;
        $timeslot->duration = $request->duration;
        $timeslot->patern = $request->patern;
        $timeslot->save();

        $chkWeekends = $request->chkWeekend;
        $weekends = TimeSlotWeekend::where('timeslot_id','=',decrypt($id));
        $weekends->delete();

        if (isset($chkWeekends) && $chkWeekends!=null){
            foreach ($chkWeekends as $cWeekend){
                $weekend = new TimeSlotWeekend;
                $weekend->timeslot_id = decrypt($id);
                $weekend->weekend_id = $cWeekend;
                $weekend->save();
            }
        }

        $oldrecess = TimeSlotRecess::where('timeslot_id','=',decrypt($id));
        $oldrecess->delete();

        if($request->recess!=null){
            $recess = $request->recess;
            $arrRecess = explode("|",$recess);

            for($r=0;$r<count($arrRecess);$r++){
                $temp = explode("~",$arrRecess[$r]);
                $_recess = new TimeSlotRecess;
                $_recess->timeslot_id = decrypt($id);
                $_recess->day_id = $temp[0];
                $_recess->start_time = $temp[1];
                $_recess->end_time = $temp[2];
                $_recess->save();
            }
        }

        auditTrail('Edit','Timetable Management','Time Slot',$timeslot->id,$timeslot->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update time slot']);
        return response()->json(array('success' => true));
    }

    public function generate(Request $request){
        $timeslot = TimeSlot::find(decrypt($request->id));
        $duration = $timeslot->duration;
        $start = Carbon::createFromFormat('H:i:s',$timeslot->start_time);
        $start1 = $start->format('H:i:s');
        $temp1 = Carbon::createFromFormat('H:i:s',$timeslot->start_time);
        $end1 = Carbon::createFromFormat('H:i:s',$timeslot->end_time);
        $end = $end1->format('H:i:s');
        $akhir = $temp1->addMinutes($duration);

        while($start1!=$end){
            $slot = new Slot;
            $slot->time_slot_id = decrypt($request->id);
            $slot->start_time = $start;
            $slot->end_time = $akhir;
            $slot->save();
            $start->addMinutes($duration);
            $akhir = $temp1->addMinutes($duration);
            $start1 = $start->format('H:i:s');
        }

        auditTrail('Generate','Timetable Management','Time Slot',$timeslot->id,$timeslot->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully generate time slot']);
        return response()->json(array('success' => true));
    }

    public function drop(Request $request){
        $timeslot = TimeSlot::find(decrypt($request->id));
        auditTrail('Drop','Timetable Management','Time Slot',$timeslot->id,$timeslot->name,Auth::user()->users_id);

        $slot = Slot::where('time_slot_id',decrypt($request->id));
        $slot->delete();
        session(['successStatus' => 'Successfully drop time slot']);
        return response()->json(array('success' => true));
    }
    //
}
