<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Model\LecturerConfig;
use App\Model\LecturerConfigActivity;
use App\Model\LecturerSpecificRoom;
use App\Model\LecturerTrack;
use App\Model\LecturerTrackConfig;
use App\Model\Campus;
use App\User;
use App\Model\Subject;
use App\Model\ClassActivity;
use App\Model\LecturerBlockSlot;
use App\Model\SubjectLecturer;
use App\Model\TimetableDetail;
use App\Model\CalendarDay;
use App\Model\UserRole;
use App\Model\Zone;
use App\Model\ZoneCampus;
use Validator;
use Carbon\Carbon;
use App\Models;
use Auth;

class LecturerConfigController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $model = Models::where('sub_components','lecturerconfig')->first();
        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();

        if(Auth::user()->rolesession->id == 1 && Auth::user()->rolesession->id == 2){
            $campus = Campus::all();
        } else {
            $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
        }

        if($userrole->department_id){
            $faculty = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $faculty = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }

        return view('lecturerconfig.viewLecturerConfig',compact('model','faculty','campus','userrole'));
    }

    public function listLecturerConfig(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $db = LecturerConfig::with('lecturer')->when($request->name, function ($query) use ($request) {
                return $query->whereHas('lecturer', function ($que) use ($request) {
                    return $que->where('name', 'LIKE', "%" . $request->name . "%");
                });
            })->when($request->id, function ($query) use ($request) {
                return $query->whereHas('lecturer', function ($que) use ($request) {
                    return $que->where('username', $request->id);
                });
            })->when($request->faculty, function($query) use ($request){
                return $query->whereHas('lecturer', function ($que) use ($request) {
                    return $que->whereHas('userrole', function ($que) use ($request) {
                        return $que->whereHas('department', function ($que) use ($request) {
                            return $que->where('id', $request->faculty);
                        });
                    });
                });
            })->when($request->campus, function ($query) use ($request) {
                return $query->whereHas('lecturer', function ($que) use ($request) {
                    return $que->whereHas('userrole', function ($que) use ($request) {
                        return $que->whereHas('campus', function ($que) use ($request) {
                            return $que->where('id', $request->campus);
                        });
                    });
                });
            })->when($request->dailyhour, function ($query) use ($request) {
                return $query->where('max_hour_day', $request->dailyhour);
            })->when($request->weeklyhour, function ($query) use ($request) {
                return $query->where('max_hour_week', $request->weeklyhour);
            })->when($request->status, function ($query) use ($request) {
                return $query->where('backtoback', $request->status);
            })->when($searchValue, function ($query) use ($searchValue) {
                return $query->whereHas('lecturer', function ($que) use ($searchValue) {
                    return $que->where('name', 'LIKE', "%" . $searchValue . "%");
                });
            })->join('users','lecturer_configs.lecturer_id','users.users_id')
            ->select('lecturer_configs_id','max_hour_day','max_hour_week','backtoback','users.name','users.username');

        $total = $db->count();
        $data = $db->offset($request->start)->limit($request->length)->orderby($columnName,$columnSortOrder)->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $activities = ClassActivity::all();
        $ids = DB::table('model_has_roles')->where('role_id',5)->select('model_id')->get();
        $userID = [];
        foreach ($ids as $id){
            $userID[] = $id->model_id;
        }
        $lecturerconfigs = LecturerConfig::select('lecturer_id');
        $educators = User::whereIn('users_id',$userID)->whereNotIn('users_id', $lecturerconfigs)->where('isActive','=','Y')->orderBy('name','ASC')->get();
        $model = 'lecturerconfig';
        return view('lecturerconfig.createLecturerConfig', compact('activities','educators','model'));
    }

    public function getTrack(Request $request)
    {
        $tracks = [];
        $cmpsfclty = [];
        if($request->id != '-1') {
            $lecturer = UserRole::where('users_id',$request->id)->where('role_id',5)->first();
            $cmpsfclty['campus'] = optional($lecturer->campus)->name;
            $cmpsfclty['faculty'] = optional($lecturer->department)->name;
            if($lecturer) {
                // if($lecturer->department_id) {
                //     $tracks = LecturerTrack::where('lecturer_track_faculty_id',$lecturer->department_id)->where('lecturer_track_grade',$lecturer->user->grade)->get();
                // } else {
                //     if($lecturer->campus_id) {
                //         $facultys = ZoneCampus::where('campus_id',$lecturer->campus_id)->pluck('zone_id');
                //         $tracks = LecturerTrack::whereIn('lecturer_track_faculty_id',$facultys)->where('lecturer_track_grade',$lecturer->user->grade)->get();
                //     }
                // }
                $tracks = LecturerTrack::where('lecturer_track_grade',$lecturer->user->grade)->get();
            }
        }
        return response()->json(array('success' => true, 'datas' => $tracks, 'cmpsfclty' => $cmpsfclty));
    }

    public function store(Request $request)
    {
        $validationRule = [
            'lecturer' => 'required',
            'dailyhour' => 'required',
            'weeklyhour' => 'required',
        ];

        $validationMessage = [
            'lecturer.required' => 'Field lecturer is required',
            'dailyhour.required' => 'Field daily teaching hour limit is required',
            'weeklyhour.required' => 'Field weekly teaching hour limit is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $days = explode(",",$request->days);
        $stimes = explode(",",$request->stimes);
        $etimes = explode(",",$request->etimes);
        $alldays = explode(",",$request->alldays);

        $duplicateChecker = LecturerConfig::where("lecturer_id", $request->lecturer)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Lecturer configuration already existed.'],
            ), 422);
        }
        else{
            $config = new LecturerConfig;
            $config->lecturer_configs_id = generateId('LC','lecturer_configs','lecturer_configs_id');
            $config->lecturer_id = $request->lecturer;
            $config->max_hour_day = $request->dailyhour;
            $config->max_hour_week = $request->weeklyhour;
            $config->backtoback = $request->chkbacktoback? 'Y':'N';
            $config->save();
        }

        $tracks = explode(',',$request->lecturertracks);
        for ($a=0;$a<count($tracks);$a++){
            if($tracks[$a] != '') {
                $trackconfig = new LecturerTrackConfig();
                $trackconfig->config_id = $config->lecturer_configs_id;
                $trackconfig->track_id = $tracks[$a];
            }
        }

        for($i=0; $i<count($days); $i++){
            if($days[$i]!="" && $stimes[$i]!="" && $etimes[$i]!="" && $alldays[$i]!=""){
                $blockslot = new LecturerBlockSlot;
                $blockslot->lecturer_block_slots_id = generateId('LB','lecturer_block_slots','lecturer_block_slots_id');
                $blockslot->lecturer_configs_id = $config->lecturer_configs_id;

                if($days[$i]=="MONDAY"){$blockslot->day_id = 1;}
                elseif($days[$i]=="TUESDAY"){$blockslot->day_id = 2;}
                elseif($days[$i]=="WEDNESDAY"){$blockslot->day_id = 3;}
                elseif($days[$i]=="THURSDAY"){$blockslot->day_id = 4;}
                elseif($days[$i]=="FRIDAY"){$blockslot->day_id = 5;}
                elseif($days[$i]=="SATURDAY"){$blockslot->day_id = 6;}
                elseif($days[$i]=="SUNDAY"){$blockslot->day_id = 7;}

                if($stimes[$i]!='-'){$blockslot->start_time=$stimes[$i];}
                else{$blockslot->start_time=null;}

                if($etimes[$i]!='-'){$blockslot->end_time=$etimes[$i];}
                else{$blockslot->end_time=null;}

                if($alldays[$i]=="YES"){$blockslot->allday="Y";}
                else{$blockslot->allday="N";}
                $blockslot->save();
            }
        }

        $classActivities = $request->classactivity;
        if(!empty($classActivities)){

            foreach ($classActivities as $classActivity){
                $activity = new LecturerConfigActivity;
                $activity->lecturer_configs_id = $config->lecturer_configs_id;
                $activity->class_activity_id = $classActivity;
                $activity->save();
            }
        }
        auditTrail('Create','Timetable Management','Lecturer Configuration',$config->lecturer_configs_id, $config->max_hour_day,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create lecturer config']);
        return response()->json(array('success' => true));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $lecturerconfigs = LecturerConfig::find(decrypt($id));
        $activities = ClassActivity::all();
        $educators = User::where('users_id','=',$lecturerconfigs->lecturer_id)->get();
        $blockslots = LecturerBlockSlot::where('lecturer_configs_id','=',decrypt($id))->get();
        $lectureractivities = LecturerConfigActivity::where('lecturer_configs_id','=',decrypt($id))->get();
        $datas = $this->getLecturerCalendar($lecturerconfigs->lecturer_id);

        $lecturerrole = UserRole::where('users_id',$lecturerconfigs->lecturer_id)->where('role_id',5)->first();
        $cmpsfclty['campus'] = optional($lecturerrole->campus)->name;
        $cmpsfclty['faculty'] = optional($lecturerrole->department)->name;
        if($lecturerrole) {
            // if($lecturerrole->department_id) {
            //     $tracks = LecturerTrack::where('lecturer_track_faculty_id',$lecturerrole->department_id)->where('lecturer_track_grade',$lecturerrole->user->grade)->get();
            // }
            // if($lecturerrole->campus_id) {
            //     $facultys = ZoneCampus::where('campus_id',$lecturerrole->campus_id)->pluck('zone_id');
            //     $tracks = LecturerTrack::whereIn('lecturer_track_faculty_id',$facultys)->where('lecturer_track_grade',$lecturerrole->user->grade)->get();
            // }
            $tracks = LecturerTrack::where('lecturer_track_grade',$lecturerrole->user->grade)->get();
        }
        $configtracks = LecturerTrackConfig::where('config_id',$lecturerconfigs->lecturer_configs_id)->get()->pluck('track_id')->toArray();
        $model = 'lecturerconfig';
        return view('lecturerconfig.editLecturerConfig', compact('lecturerconfigs','blockslots','activities','educators','lectureractivities','datas','cmpsfclty','tracks','configtracks','model'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validationRule = [
            'lecturer' => 'required',
            'dailyhour' => 'required',
            'weeklyhour' => 'required',
        ];

        $validationMessage = [
            'lecturer.required' => 'Field lecturer is required',
            'dailyhour.required' => 'Field daily teaching hour limit is required',
            'weeklyhour.required' => 'Field weekly teaching hour limit is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $config = LecturerConfig::find(decrypt($id));
        $config->max_hour_day = $request->dailyhour;
        $config->max_hour_week = $request->weeklyhour;
        $config->backtoback = $request->chkbacktoback? 'Y':'N';
        $config->save();

        $oldtrackconfig = LecturerTrackConfig::where('config_id',$config->lecturer_configs_id);
        $oldtrackconfig->delete();
        $tracks = $request->lecturertracks;
        if ($tracks!=null){
            for ($a=0;$a<count($tracks);$a++){
                if($tracks[$a] != '') {
                    $trackconfig = new LecturerTrackConfig();
                    $trackconfig->config_id = $config->lecturer_configs_id;
                    $trackconfig->track_id = $tracks[$a];
                    $trackconfig->save();
                }
            }
        }

        $classActivities = $request->classactivity;
        if(!empty($classActivities)){

            $temp = LecturerConfigActivity::where('lecturer_configs_id','=',decrypt($id));
            $temp->delete();

            foreach ($classActivities as $classActivity){
                $activity = new LecturerConfigActivity;
                $activity->lecturer_configs_id = $config->lecturer_configs_id;
                $activity->class_activity_id = $classActivity;
                $activity->save();
            }
        }

        auditTrail('Edit','Timetable Management','Lecturer Configuration',$config->lecturer_configs_id, $config->max_hour_day,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update lecturer config']);
        return response()->json(array('success' => true));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $blockslots = LecturerBlockSlot::where('lecturer_configs_id','=',decrypt($request->id));
        $blockslots->delete();
        $lectureractivities = LecturerConfigActivity::where('lecturer_configs_id','=',decrypt($request->id));
        $lectureractivities->delete();
        $config = LecturerConfig::find(decrypt($request->id));
        auditTrail('Delete','Timetable Management','Lecturer Configuration',$config->lecturer_configs_id, $config->max_hour_day,Auth::user()->users_id);
        $config->delete();
        session(['successStatus' => 'Successfully remove lecturer config']);
        return response()->json(array('success' => true));
    }

    public function searchRoomModal($id){
        $lecturerconfigs = LecturerConfig::find($id);
        $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();

        return \View::make('lecturerconfig.addSpecificRoomModal',compact('campus','lecturerconfigs'))->render();

    }

    public function storeRoom(Request $request){
        $validationRule = [
            'room'=> 'required',
            'reason'=>'required',
        ];

        $validationMessage = [
            'room.required' => 'Field room is required',
            'reason.required' => 'Field reason is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $room = new LecturerSpecificRoom;
        $room->lecturer_configs_id = decrypt($request->id);
        $room->room_id = $request->room;
        $room->reason = $request->reason;
        $room->save();

        return response()->json(['message' => 'Successfully add room!']);
    }

    public function viewRoom(Request $request){
        $data = LecturerSpecificRoom::with('config','room')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('lecturer_configs_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = LecturerSpecificRoom::count();
            $filtered = $data->count();

            $data = $data->when($request->input('length'), function ($query) use ($request) {
                return $query->limit($request->get('length'));
            })->
            when($request->input('start'), function ($query) use ($request) {
                return $query->offset($request->get('start'));
            })->get();

            return response()->json([
                'data' => $data ,
                'recordsTotal' =>  $total,
                'recordsFiltered' => $filtered ,
                'draw' => $request->draw
            ]);
        }

        $datas = $data->get();

        if($request->has('ajax') && $request->input('ajax') == true)
            return response()->json($datas);

        return $datas;
    }

    public function deleteRoom($id){
        $room = LecturerSpecificRoom::find($id);
        $spid = $room->lecturer_configs_id;
        $room->delete();

        session(['successStatus' => 'Successfully remove room']);

        return redirect('/admin/lecturerconfig/edit/'.encrypt($spid))->with('successStatus', 'Successfully remove room');
    }

    public function searchBlockSlotModal($id){
        $lc = LecturerConfig::find($id);
        $cdays = CalendarDay::all();

        return \View::make('lecturerconfig.addBlockSlotModal',compact('lc','cdays'))->render();

    }
    public function addBlockSlotModal(){
        $cdays = CalendarDay::all();

        return \View::make('lecturerconfig.addBlockSlotModal2',compact('cdays'))->render();

    }

    public function storeBlockSlot(Request $request){
        $param = ('-');
        $validationRule = [
            't_day'=> 'required',
            't_start_time' => 'required_unless:alldayhidden,Y',
            't_end_time' => 'required_unless:alldayhidden,Y',
        ];

        $validationMessage = [
            't_day.required' => 'Field subject is required',
            't_start_time.required_unless' => 'Field start time is required',
            't_end_time.required_unless' => 'Field end time is required'
        ];

        $this->validate($request, $validationRule, $validationMessage);
        if($request->t_start_time=='-'){
            $sTime=null;
        }else{
            $sTime = Carbon::createFromFormat('H:i',$request->t_start_time);
        }
        if($request->t_end_time=='-'){
            $eTime=null;
        }else{
            $eTime = Carbon::createFromFormat('H:i',$request->t_end_time);
        }
        $val = LecturerBlockSlot::where('day_id',$request->t_day)->where('start_time',$sTime)->where('end_time',$eTime)->where('allday',$request->allday)->get();

        if (!$val->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Block slot already exist.'],
            ), 422);
        } else {
            $blockslot = new LecturerBlockSlot;
            $blockslot->lecturer_block_slots_id = generateId('LB','lecturer_block_slots','lecturer_block_slots_id');
            $blockslot->lecturer_configs_id = decrypt($request->id);
            $blockslot->day_id = $request->t_day;
            $blockslot->start_time = $request->t_start_time!='-'? $request->t_start_time: null;
            $blockslot->end_time = $request->t_end_time!='-'? $request->t_end_time: null;
            $blockslot->allday = $request->allday? 'Y':'N';
            $blockslot->save();
        }

        return response()->json(['message' => 'Successfully add block slot!']);
    }

    public function viewBlockSlot(Request $request){
        $data = LecturerBlockSlot::with('tday')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('lecturer_configs_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = LecturerBlockSlot::count();
            $filtered = $data->count();

            $data = $data->when($request->input('length'), function ($query) use ($request) {
                return $query->limit($request->get('length'));
            })->
            when($request->input('start'), function ($query) use ($request) {
                return $query->offset($request->get('start'));
            })->get();

            return response()->json([
                'data' => $data ,
                'recordsTotal' =>  $total,
                'recordsFiltered' => $filtered ,
                'draw' => $request->draw
            ]);
        }

        $datas = $data->get();

        if($request->has('ajax') && $request->input('ajax') == true)
            return response()->json($datas);

        return $datas;
    }

    public function deleteBlockSlot($id){
        $lbs = LecturerBlockSlot::find($id);
        $spid = $lbs->lecturer_configs_id;
        $lbs->delete();

        session(['successStatus' => 'Successfully remove block slot']);

        return redirect('/admin/lecturerconfig/edit/'.encrypt($spid))->with('successStatus', 'Successfully remove block slot');

    }

    public function editBlockSlot($id){
        $lbs = LecturerBlockSlot::find($id);
        $cdays = CalendarDay::all();

        return \View::make('lecturerconfig.editBlockSlotModal',compact('lbs','cdays'))->render();

    }

    public function updateBlockSlot(Request $request){
        $param = ('-');
        $validationRule = [
            't_day'=> 'required',
            't_start_time' => 'required_unless:alldayhidden,Y',
            't_end_time' => 'required_unless:alldayhidden,Y',
        ];

        $validationMessage = [
            't_day.required' => 'Field subject is required',
            't_start_time.required_unless' => 'Field start time is required',
            't_end_time.required_unless' => 'Field end time is required'
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $blockslot = LecturerBlockSlot::find(decrypt($request->id));
        $blockslot->day_id = $request->t_day;
        $blockslot->start_time = $request->t_start_time!='-'? $request->t_start_time: null;
        $blockslot->end_time = $request->t_end_time!='-'? $request->t_end_time: null;
        $blockslot->allday = $request->allday? 'Y':'N';
        $blockslot->save();

        return response()->json(['message' => 'Successfully update block slot!']);
    }

    public function searchSubjectModal($id){
        $lecturerconfigs = LecturerConfig::find($id);
        $subjects = Subject::orderBy('subject_code', 'ASC')->get();
        $activities = ClassActivity::all();

        return \View::make('lecturerconfig.addSubjectModal',compact('lecturerconfigs','subjects','activities'))->render();

    }

    public function storeSubject(Request $request){
        $validationRule = [
            'subject'=> 'required',
            'classactivity'=>'required',
        ];

        $validationMessage = [
            'subject.required' => 'Field subject is required',
            'classactivity.required' => 'Field class activity is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $val = SubjectLecturer::where('lecturer_id',decrypt($request->id))->where('subject_id',$request->subject)->where('class_activity_id',$request->classactivity)->get();


        if (!$val->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Subject already exist.'],
            ), 422);
        } else {
            $subject = new SubjectLecturer;
            $subject->lecturer_id = decrypt($request->id);
            $subject->subject_id = $request->subject;
            $subject->class_activity_id = $request->classactivity;
            $subject->save();

            return response()->json(['message' => 'Successfully add subject!']);
        }
    }

    public function viewSubject(Request $request){
        $data = SubjectLecturer::with('subject','teachinglearning')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('lecturer_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = SubjectLecturer::count();
            $filtered = $data->count();

            $data = $data->when($request->input('length'), function ($query) use ($request) {
                return $query->limit($request->get('length'));
            })->
            when($request->input('start'), function ($query) use ($request) {
                return $query->offset($request->get('start'));
            })->get();

            return response()->json([
                'data' => $data ,
                'recordsTotal' =>  $total,
                'recordsFiltered' => $filtered ,
                'draw' => $request->draw
            ]);
        }

        $datas = $data->get();

        if($request->has('ajax') && $request->input('ajax') == true)
            return response()->json($datas);

        return $datas;
    }

    public function deleteSubject($id){
        $temp = SubjectLecturer::find($id);
        $a = LecturerConfig::where('lecturer_id','=',$temp->lecturer_id)->first();

        $subject = SubjectLecturer::find($id);
        $subject->delete();

        session(['successStatus' => 'Successfully remove subject ']);

        if (!$a){
            return redirect('/admin/lecturerconfig/view')->with('successStatus', 'Successfully remove subject');
        } else {
            return redirect('/admin/lecturerconfig/edit/'.encrypt($a->lecturer_configs_id))->with('successStatus', 'Successfully remove subject');
        }

    }

    public function getLecturerCalendar($id){
        $details = TimetableDetail::where('lecturer_id','=',$id)->orderBy('subject_id','ASC')->orderBy('group_id','ASC')->orderBy('day_id','ASC')->orderBy('slot_date','ASC')->orderBy('slot_id','ASC')->get();

        $subject = '';
        $group = '';
        $start_time = '';
        $end_time = '';
        $room = '';
        $lecturer = '';
        $activity = '';
        $crdate = '';
        $datas=[];

        $i = 1;
        foreach ($details as $detail){
            //$lstart = $start;
            $store = 0;
            if ($subject==''){
                $subject = strtoupper($detail->subject->subject_code);
                $group = $detail->group->group_name;
                $start_time = $detail->slot->start_time;
                $end_time = $detail->slot->end_time;
                $room = $detail->room->name;
                $activity = $detail->classactivity->name;
                $crdate = $detail->slot_date;
            } else {
                if ($subject != strtoupper($detail->subject->subject_code) || $group != $detail->group->group_name || $room != $detail->room->name || $activity != $detail->classactivity->name || $crdate != $detail->slot_date){
                    $store=1;
                } else {
                    $end_time = $detail->slot->end_time;
                }
            }

            if ($store==1){
                if ($activity=='KULIAH'){
                    $bgcolor = '#2E86C1';
                } else {
                    $bgcolor = '#D68910';
                }

                $datas[]=[
                    'id' => $i,
                    'title' => $subject,
                    'start' => $crdate.' '.$start_time,
                    'end' => $crdate.' '.$end_time,
                    'backgroundColor' => $bgcolor,
                    'description' => '<div>'.$activity.'<br/>'.$group.'<br/>'.$room.'</div>'
                ];

                $subject = strtoupper($detail->subject->subject_code);
                $group = $detail->group->group_name;
                $start_time = $detail->slot->start_time;
                $end_time = $detail->slot->end_time;
                $room = $detail->room->name;
                $activity = $detail->classactivity->name;
                $crdate = $detail->slot_date;
                $i += 1;
            }
        }

        if ($activity=='KULIAH'){
            $bgcolor = '#2E86C1';
        } else {
            $bgcolor = '#D68910';
        }

        $datas[]=[
            'id' => $i,
            'title' => $subject,
            'start' => $crdate.' '.$start_time,
            'end' => $crdate.' '.$end_time,
            'backgroundColor' => $bgcolor,
            'desc' => '<div>'.$activity.'<br/>'.$lecturer.'<br/>'.$group.'<br/>'.$room.'</div>'
        ];

        return $datas;
    }
}
