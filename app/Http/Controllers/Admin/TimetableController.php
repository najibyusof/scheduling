<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Model\Program;
use App\Model\Class_;
use App\Model\ClassActivity;
use App\Model\Subject;
use App\Model\SubjectActivity;
use App\Model\Timetable;
use App\Model\TimetableDetail;
use App\Model\TimetableCourse;
use App\Model\TimetableTemplate;
use App\Model\TimetableAudit;
use App\Model\TimetableConstraintSubjectGroup;
use App\Model\TimeSlot;
use App\Model\Slot;
use App\Model\Campus;
use App\Model\Zone;
use App\Model\ZoneCampus;
use App\Model\Building;
use App\Model\Level;
use App\Model\Room;
use App\Model\RoomSuitability;
use App\Model\Faculty;
use App\Model\CalendarDay;
use App\Model\LecturerConfig;
use App\Model\AcademicSession;
use App\Model\ClassLecturer;
use App\Model\UserRole;
use App\Model\Group;
use App\Model\GroupProgram;
use App\Model\ClassStudentGroup;
use App\Model\ClassRoomSuitabilities;
use App\Model\TimetableSpace;
use App\Model\TimetableProcessStatus;
use App\Model\ClassesConstraints;
use App\Model\Suitability;
use App\Model\LecturerWeek;
use App\Models;
use App\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class TimetableController extends Controller
{
    public function index()
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        //$timetables = Timetable::all();
        //$timetables_detail = TimetableDetail::select('timetables_id')->get();
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
        } else {
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }
        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();

        if($userrole->department_id){
            $facultys = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $facultys = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
        $academicsessions = AcademicSession::all();
        $model = Models::where('sub_components','timetable')->first();
        return view('timetable.viewtimetable', compact('academicsessions', 'campuses', 'facultys', 'model', 'userrole'));
    }

    public function listTimetable(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $db = Timetable::select('timetables_id','name','description','academicsession_id','campus_id','faculty_id', 'publish_status','isdisplay')
        ->with(['campus'=>function($query){
            $query->select('id','code','name');
        }])->with(['faculty'=>function($query){
            $query->select('id','code','name');
        },'academicsession'=>function($query){
            $query->select('id','academic_session_name','isActive');
        }])
        ->when($request->campus, function ($query) use ($request){
            return $query->where('campus_id', $request->campus);
        })->when($request->faculty, function ($query) use ($request){
            return $query->where('faculty_id', $request->faculty);
        })->when($request->academicsession, function ($query) use ($request){
            return $query->where('academicsession_id', $request->academicsession);
        })->when($request->name, function ($query) use ($request){
            return $query->where('name', 'LIKE', '%'.$request->name.'%');
        });

        //Datatable Search
        $db->when($searchValue, function($query) use ($searchValue){
            return $query->WhereHas('faculty', function ($que) use ($searchValue) {
                return $que->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
            })
            ->orWhere('name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('description', 'LIKE', "%" . $searchValue . "%");
        });

        $total = $db->count();
        $data = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->orderby($columnName,$columnSortOrder)->get();
        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function create()
    {
        switch (Auth::user()->rolesession->id){
            case 1:
                $faculties = Zone::where('isActive','Y')->orderBy('code')->get();
                $campus = Campus::where('isActive','Y')->orderBy('code')->get();
            break;
            case 2:
                $faculties = Zone::where('isActive','Y')->orderBy('code')->get();
                $campus = Campus::where('isActive','Y')->orderBy('code')->get();
                break;
            default:
                $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
                if($userrole->department_id){
                    $faculties = Zone::where('isActive','Y')->where('id',$userrole->department_id)->orderBy('code')->get();
                } else {
                    $faculties = Zone::where('isActive','Y')->orderBy('code')->get();
                }
                $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
                break;
        }

        $programs = Program::where('isActive','Y')->get();
        $timeslots = TimeSlot::where('isActive','Y')->get();
        $academicsessions = AcademicSession::where('isActive','Y')->get();
        $subjects = Subject::where('isActive','Y')->get();
        $model = 'timetable';
        return view('timetable.createtimetable',compact('programs','timeslots','faculties','academicsessions','subjects','campus','model'));
    }

    public function store(Request $request)
    {
        ini_set('memory_limit', '256M');

        $validationRule = [
            'name' => 'required|unique:timetables,name',
            'description' => 'required',
            'academicsession' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'name.unique' => 'Timetable name for this Session already exists',
            'description.required' => 'Field description is required',
            'academicsession.required' => 'Field academic session is required',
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

        $campus_id = is_numeric($request->campus)?$request->campus:null;
        $faculty_id = is_numeric($request->faculty)?$request->faculty:null;

        if (!$campus_id) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Field campus is required'],
            ), 422);
        }

        $campus = Campus::find($campus_id);
        $campusName = $campus ? trim($campus->code.' - '.$campus->name) : 'the selected campus';

        $hasTimeslot = TimeSlot::where('isActive','Y')->where('campus_id',$campus_id)->exists();
        if (!$hasTimeslot) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['No active time slot exists for '.$campusName.'. Add a time slot before creating a timetable.'],
            ), 422);
        }

        $hasRooms = Room::where('isActive','Y')->whereHas('building', function($query) use ($campus_id){
            return $query->where('campus_id',$campus_id)->whereHas('zone', function($query) use ($campus_id){
                return $query->whereHas('zonecampus', function($query) use ($campus_id){
                    return $query->where('campus_id',$campus_id);
                });
            });
        })->exists();
        if (!$hasRooms) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['No active room exists for '.$campusName.'. Add rooms before creating a timetable.'],
            ), 422);
        }

        $duplicateChecker = Timetable::where('academicsession_id', $request->academicsession)
        ->where('campus_id', $campus_id)
        ->where('faculty_id', $faculty_id)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Timetable already existed.'],
            ), 422);
        } else {
            $timetable =  new Timetable;
            $timetable->timetables_id = generateId('TT','timetables','timetables_id');
            $timetable->name = $request->name;
            $timetable->description = $request->description;
            $timetable->academicsession_id = $request->academicsession;
            $timetable->start_date = $startDate;
            $timetable->end_date = $endDate;
            $timetable->campus_id = is_numeric($request->campus)?$request->campus:null;
            $timetable->faculty_id = is_numeric($request->faculty)?$request->faculty:null;
            $timetable->slotspace = isset($request->chkSpace)? 1:0;
            $timetable->randomday = isset($request->chkRandomDay)? 1:0;
            $timetable->randomtime = isset($request->chkRandomTime)? 1:0;
            $timetable->randomspace = isset($request->chkRandomSpace)? 1:0;
            $timetable->created_by = Auth::user()->users_id;
            $timetable->save();

            if ($request->faculty){
                $sgs = Class_::where('faculty_id',$request->faculty)->where('campus_id',$request->campus)->where('academicsession_id',$request->academicsession)->get();
                $roomlist = Room::whereHas('building', function($query) use ($request){
                    return $query->where('campus_id',$request->campus)->whereHas('zone', function($query) use ($request){
                        return $query->where('id',$request->faculty)->whereHas('zonecampus', function($query) use ($request){
                            return $query->where('campus_id',$request->campus);
                        });
                    });
                });
            } else {
                $sgs = Class_::where('campus_id',$request->campus)->where('academicsession_id',$request->academicsession)->get();
                $roomlist = Room::whereHas('building', function($query) use ($request){
                    return $query->where('campus_id',$request->campus)->whereHas('zone', function($query) use ($request){
                        return $query->whereHas('zonecampus', function($query) use ($request){
                            return $query->where('campus_id',$request->campus);
                        });
                    });
                });
            }

            $rooms = $roomlist->get();

            foreach($rooms as $room){
                $ts = new TimetableSpace;
                $ts->timetables_id = $timetable->timetables_id;
                $ts->room_id = $room->id;
                $ts->save();
            }

            foreach ($sgs as $sg){
                $timeslot = TimeSlot::select('id')->where('campus_id',$sg->campus_id)->where('study_mode_id',$sg->study_mode_id)->first();
                // dd($timeslot,$sg);
                if($timeslot) {
                    $llc = ClassLecturer::where('classes_id',$sg->id)->inRandomOrder()->first();
                    $ccs = ClassesConstraints::where('class_id',$sg->id)->get();
                    foreach ($ccs as $cc){
                        $tts = new TimetableCourse;
                        $tts->timetable_id = $timetable->timetables_id;
                        $tts->timeslot_id = $timeslot->id;
                        $tts->subject_id = $sg->subject_id;
                        $tts->group_id = $sg->id;
                        $tts->group_capacity = $sg->capacity;
                        $tts->lecturer_id = $llc!=null? $llc->users_id:null;
                        $tts->teaching_learning_id = $sg->teaching_learning_id;
                        $tts->prefer_start_time = $cc->prefer_start_time;
                        $tts->prefer_end_time = $cc->prefer_end_time;
                        $tts->prefer_day = $cc->prefer_day;
                        $tts->prefer_room = $cc->prefer_room;
                        $tts->block_slot = $cc->block_slot;
                        $tts->same_day = $cc->same_day;
                        $tts->priority = $cc->priority;
                        $tts->save();
                    }
                } else {
                    TimetableCourse::where('timetable_id',$timetable->timetables_id)->delete();
                    Timetable::find($timetable->timetables_id)->delete();

                    return response()->json(array(
                        'success' => false,
                        'message' => 'Error',
                        'errors' => ['Time Slot of the certain Study Mode for this Campus does not exists. Check the Class Study Modes for this Campus.'],
                    ), 422);
                }
            }
            auditTrail('Create','Timetable Management','Generate Timetable',$timetable->id,$timetable->remark,Auth::user()->users_id);
            session(['successStatus' => 'Successfully add timetable. Please continue with timetable constraint details.']);
            return response()->json(array('success' => true, 'timetableID' => encrypt($timetable->timetables_id)));
        }

    }

    public function edit($id)
    {        
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
        ini_set('max_execution_time', 1800);
        
        switch (Auth::user()->rolesession->id){
            case 1:
                $faculties = Zone::where('isActive','=','Y')->orderBy('code')->get();
                $campus = Campus::where('isActive','Y')->orderBy('code')->get();
                break;
            case 2:
                $faculties = Zone::where('isActive','=','Y')->orderBy('code')->get();
                $campus = Campus::where('isActive','Y')->orderBy('code')->get();
                break;
            default:
                $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
                if($userrole->department_id){
                    $faculties = Zone::where('isActive','Y')->where('id',$userrole->department_id)->orderBy('code')->get();
                } else {
                    $faculties = Zone::where('isActive','Y')->orderBy('code')->get();
                }
                $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
                break;
        }

        $timetables = Timetable::find(decrypt($id));
        $timeslots = TimeSlot::where('isActive','=','Y')->where('campus_id',$timetables->campus_id)->first();
        if (!$timeslots) {
            $campus = Campus::find($timetables->campus_id);
            $campusName = $campus ? trim($campus->code.' - '.$campus->name) : 'this campus';
            return redirect()->route('timetable.view')->with(
                'errorStatus',
                'Cannot edit this timetable because no active time slot exists for '.$campusName.'. Add a time slot for this campus first.'
            );
        }
        $academicsessions = AcademicSession::where('isActive','=','Y')->get();
        $slots = Slot::where('time_slot_id','=',$timeslots->id)->orderBy('id', 'ASC')->get();
        $cdays = CalendarDay::all();
        $ttcs = TimetableCourse::where('timetable_id','=',$timetables->timetables_id)->get();
        $rooms = Room::where('isActive','Y')->get();
        $slotedCount = TimetableCourse::where('status',1)->where('timetable_id','=',$timetables->timetables_id)->get()->count();
        $spaces = $this->getRoomInfo(decrypt($id),$timetables->campus_id, $timetables->faculty_id, $slotedCount);
        $lecturers = User::whereIn('users_id',$ttcs->pluck('lecturer_id'))->get();

        $timetablecourses = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('classes','timetable_courses.group_id','classes.id')
            ->select('timetable_courses.id','subject.subject_name','subject.subject_code','classes.id as class_id','classes.classes_name','classes.classes_code','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$timetables->timetables_id)->orderBy('id','Desc')->orderBy('timetable_courses.group_id', 'ASC')->get();

        $groups = ClassStudentGroup::select('group_id', 'class_id')->whereIn('class_id', $timetablecourses->pluck('class_id'));
        $student_group = Group::whereIn('id', $groups->pluck('group_id'))->get();
        $groups = $groups->get();

        $model = 'timetable';
        return view('timetable.edittimetable', compact('timeslots','timetables','timetablecourses','slots','cdays','ttcs','rooms','academicsessions','faculties','campus','model', 'student_group','spaces','groups','slotedCount','lecturers'));
    }

    public function update(Request $request, $id)
    {
        $validationRule = [
            'name' => 'required',
            'description' => 'required',
            'academicsession' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'academicsession.required' => 'Field academic session is required',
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

        $timetable =  Timetable::find(decrypt($id));
        $timetable->name = $request->name;
        $timetable->description = $request->description;
        $timetable->academicsession_id = $request->academicsession;
        $timetable->start_date = $startDate;
        $timetable->end_date = $endDate;
        $timetable->campus_id = is_numeric($request->campus)? $request->campus:null;
        $timetable->faculty_id = is_numeric($request->faculty)? $request->faculty:null;
        $timetable->slotspace = isset($request->chkSpace)? 1:0;
        $timetable->randomday = isset($request->chkRandomDay)? 1:0;
        $timetable->randomtime = isset($request->chkRandomTime)? 1:0;
        $timetable->randomspace = isset($request->chkRandomSpace)? 1:0;
        $timetable->save();

        TimetableDetail::where('timetables_id',$timetable->timetables_id)->delete();

        $drop = TimetableCourse::where('timetable_id',$timetable->timetables_id)->get();
        foreach($drop as $course_drop){
            $drop_audits = TimetableAudit::where('timetable_courses_id', $course_drop->id);
            $drop_audits->delete();
            $course_drop->delete();
        }

        if ($request->faculty){
            $sgs = Class_::where('faculty_id',$request->faculty)->where('campus_id',$request->campus)->where('academicsession_id',$request->academicsession)->get();
        } else {
            $sgs = Class_::where('campus_id',$request->campus)->where('academicsession_id',$request->academicsession)->get();
        }

        foreach ($sgs as $sg){
            $timeslot = TimeSlot::select('id')->where('campus_id',$sg->campus_id)->where('study_mode_id',$sg->study_mode_id)->first();
            $llc = ClassLecturer::where('classes_id','=',$sg->id)->inRandomOrder()->first();
            $ccs = ClassesConstraints::where('class_id',$sg->id)->get();
            foreach ($ccs as $cc){
                $tts = new TimetableCourse;
                $tts->timetable_id = $timetable->timetables_id;
                $tts->timeslot_id = $timeslot->id;
                $tts->subject_id = $sg->subject_id;
                $tts->group_id = $sg->id;
                $tts->group_capacity = $sg->capacity;
                $tts->lecturer_id = $llc!=null? $llc->users_id:null;
                $tts->teaching_learning_id = $sg->teaching_learning_id;
                $tts->prefer_start_time = $cc->prefer_start_time;
                $tts->prefer_end_time = $cc->prefer_end_time;
                $tts->prefer_day = $cc->prefer_day;
                $tts->prefer_room = $cc->prefer_room;
                $tts->block_slot = $cc->block_slot;
                $tts->same_day = $cc->same_day;
                $tts->priority = $cc->priority;
                $tts->save();
            }
        }

        $tms = TimetableSpace::where('timetables_id',decrypt($id));
        if (sizeof($tms->get())>0){
            $tms->delete();
        }

        if ($request->lstRooms){
            $rooms = $request->lstRooms;
            for($r=0;$r<sizeof($rooms);$r++){
                $ts = new TimetableSpace;
                $ts->timetables_id = $timetable->timetables_id;
                $ts->room_id = $rooms[$r];
                $ts->save();
            }
        }

        auditTrail('Edit','Timetable Management','Generate Timetable',$timetable->id,$timetable->remark,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update timetable']);
        return response()->json(array('success' => true));
    }

    public function updateGroup(Request $request, $id){
        $classCount = 0;
        $tt = Timetable::find(decrypt($id));
        $ttsCheckClass = TimetableCourse::select('group_id')->where('timetable_id', decrypt($id))->get();
        if ($tt->faculty_id!=null){
            $sgs = Class_::whereNotIn('id',$ttsCheckClass)->where('faculty_id',$tt->faculty_id)->where('campus_id',$tt->campus_id)->where('academicsession_id',$tt->academicsession_id)->get();
        } else {
            $sgs = Class_::whereNotIn('id',$ttsCheckClass)->where('campus_id',$tt->campus_id)->where('academicsession_id',$tt->academicsession_id)->get();
        }

        foreach ($sgs as $sg){
            $timeslot = TimeSlot::select('id')->where('campus_id',$sg->campus_id)->where('study_mode_id',$sg->study_mode_id)->first();
            $llc = ClassLecturer::where('classes_id','=',$sg->id)->inRandomOrder()->first();
            $ccs = ClassesConstraints::where('class_id',$sg->id)->get();
            foreach ($ccs as $cc){
                $tts = new TimetableCourse;
                $tts->timetable_id = decrypt($id);
                $tts->timeslot_id = $timeslot->id;
                $tts->subject_id = $sg->subject_id;
                $tts->group_id = $sg->id;
                $tts->group_capacity = $sg->capacity;
                $tts->lecturer_id = $llc!=null? $llc->users_id:null;
                $tts->teaching_learning_id = $sg->teaching_learning_id;
                $tts->prefer_start_time = $cc->prefer_start_time;
                $tts->prefer_end_time = $cc->prefer_end_time;
                $tts->prefer_day = $cc->prefer_day;
                $tts->prefer_room = $cc->prefer_room;
                $tts->block_slot = $cc->block_slot;
                $tts->same_day = $cc->same_day;
                $tts->priority = $cc->priority;
                $tts->save();
                $classCount ++;
            }
        }

        return response()->json(array('success' => true, 'newClass' => $classCount));
    }

    public function destroy(Request $request)
    {
        $details = TimetableDetail::where('timetables_id',decrypt($request->id));
        $details->delete();

        $temps = TimetableCourse::where('timetable_id',decrypt($request->id))->get();

        foreach ($temps as $temp){
            $audit = TimetableAudit::where('timetable_courses_id',$temp->id);
            $audit->delete();

            $tsg = TimetableConstraintSubjectGroup::where('timetable_courses_id',$temp->id);
            $tsg->delete();
        }

        $ttc = TimetableCourse::where('timetable_id',decrypt($request->id));
        $ttc->delete();

        $tts = TimetableSpace::where('timetables_id',decrypt($request->id));
        $tts->delete();

        $tps = TimetableProcessStatus::where('timetables_id',decrypt($request->id));
        $tps->delete();

        $timetable = Timetable::find(decrypt($request->id));
        auditTrail('Delete','Timetable Management','Generate Timetable',$timetable->id,$timetable->remark,Auth::user()->users_id);
        $timetable->delete();

        session(['successStatus' => 'Successfully remove timetable']);
        return response()->json(array('success' => true));
    }

    public function generate(Request $request){
        if ($request->has('stream')) {
            return response()->stream(function() use ($request) {
                @ini_set('zlib.output_compression', '0');
                $emit = function($payload) {
                    echo json_encode($payload) . "\n";
                    if (ob_get_level() > 0) {
                        @ob_flush();
                    }
                    flush();
                };
                try {
                    $result = $this->runGenerate($request, $emit);
                    $emit(array_merge(array('type' => 'done'), $result));
                } catch (\Throwable $e) {
                    $emit(array(
                        'type' => 'done',
                        'success' => false,
                        'remark' => $e->getMessage(),
                        'errors' => array($e->getMessage()),
                        'summary' => $this->emptyGenerateSummary(),
                    ));
                }
            }, 200, array(
                'Content-Type' => 'application/x-ndjson; charset=UTF-8',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'X-Accel-Buffering' => 'no',
            ));
        }
        return response()->json($this->runGenerate($request));
    }

    private function runGenerate(Request $request, $onProgress = null){
        $retry = filter_var($request->input('retry', false), FILTER_VALIDATE_BOOLEAN);
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 21600);
        $timetable = Timetable::find(decrypt($request->id));
        $startDate = $timetable->start_date;
        $endDate = $timetable->end_date;
        $day_id = 0;
        $slot_id = '';
        $room_id = '';
        $found = false;
        $reason = '';
        $a=0;
        $reason = '';
        $pst = '';
        $pet = '';
        $slotRequire = '';
        $dayCount = 0;
        $countDay = 0;
        $hourCountWeek = null;
        $hourCountDay = null;
        $btb = 'N';
        $backtobacknotsamezone = 0;
        $backtobacknotclasssamezone = 0;
        $dataProcess = 0;
        $classID = '';
        $paternID = 2;
        $weekavailable = 1;

        $rl = TimetableSpace::where('timetables_id',decrypt($request->id));
        $roomIds = $rl->pluck('room_id')->all();
        $allowedRoomIds = Room::whereIn('id',$roomIds)->pluck('id')->all();

        TimetableProcessStatus::where('timetables_id',$timetable->timetables_id)->delete();
        $totalCourses = TimetableCourse::where('timetable_id','=',$timetable->timetables_id)->count();
        if ($totalCourses == 0) {
            flushTimetableAudits();
            return array(
                'success'=>false,
                'remark'=> 'Generation failed: this timetable has no classes. Add classes before generating.',
                'summary'=> $this->buildGenerateSummary($timetable->timetables_id, $totalCourses, 0),
            );
        }
        $tProcess = TimetableCourse::where('timetable_id','=',$timetable->timetables_id)->where('status','=',0)->get();
        if (sizeof($tProcess)==0){
            flushTimetableAudits();
            $scheduledAlready = TimetableCourse::where('timetable_id','=',$timetable->timetables_id)->where('status','=',1)->count();
            if ($scheduledAlready == 0) {
                return array(
                    'success'=>false,
                    'remark'=> $this->buildGenerateFailureRemark($timetable->timetables_id, $totalCourses),
                    'summary'=> $this->buildGenerateSummary($timetable->timetables_id, $totalCourses, 0),
                );
            }
            session(['successStatus' => 'Successfully generate timetable']);
            return array(
                'success'=>true,
                'remark'=> 'Successfully generate timetable',
                'summary'=> $this->buildGenerateSummary(
                    $timetable->timetables_id,
                    $totalCourses,
                    0,
                    $scheduledAlready == $totalCourses
                ),
            );
        }

        if (!$retry && TimetableDetail::where('timetables_id',$timetable->timetables_id)->exists()){
            TimetableDetail::where('timetables_id',$timetable->timetables_id)->delete();
            TimetableCourse::where('timetable_id',$timetable->timetables_id)
                ->update(['status'=>0, 'reason'=>null]);
            $tProcess = TimetableCourse::where('timetable_id','=',$timetable->timetables_id)->where('status','=',0)->get();
        }

        $alreadyScheduledCount = max(0, $totalCourses - sizeof($tProcess));

        $tps = new TimetableProcessStatus;
        $tps->timetables_id = $timetable->timetables_id;
        $tps->total_data = sizeof($tProcess);
        $tps->total_process = 0;
        $tps->status_process = 1;
        $tps->start_time = Carbon::now()->toDateTimeString();
        $tps->created_at = Carbon::now()->toDateTimeString();
        $tps->updated_at = Carbon::now()->toDateTimeString();
        $tps->save();

        if (is_callable($onProgress)) {
            $onProgress(array(
                'type' => 'progress',
                'total_process' => 0,
                'total_data' => sizeof($tProcess),
            ));
        }

        $ps = TimetableProcessStatus::where('timetables_id',$timetable->timetables_id)->select('id')->first();
        $courseRanks = TimetableCourse::where('timetable_id',$timetable->timetables_id)->orderBy('id')->pluck('id')->flip();

        try{
            for ($p=1;$p<21;$p++) {
                $classes = TimetableCourse::where('timetable_id','=',$timetable->timetables_id)->where('status','=',0)->where('priority','=',$p)
                    ->orderByRaw('CASE WHEN prefer_start_time IS NOT NULL AND prefer_end_time IS NOT NULL THEN 0 WHEN prefer_day IS NOT NULL THEN 1 ELSE 2 END')
                    ->orderBy('id')
                    ->get();

                foreach ($classes as $class) {
                    $dataProcess++;
                    $paterns = SubjectActivity::select('patern_id')->where('subject_id',$class->subject_id)->where('activity_id',$class->teaching_learning_id)->first();
                    $paternID = $paterns->patern_id;
                    $classID = $class->id;
                    // Use the course's stable position in the timetable plus a fixed offset so
                    // repeated generations rotate days, slots and rooms in the same order.
                    $rotationSeed = intval($courseRanks[$class->id]) + 3565;

                    $ttps = TimetableProcessStatus::find($ps->id);
                    $ttps->total_process = $dataProcess;
                    $ttps->current_data_process = $classID;
                    $ttps->updated_at = Carbon::now()->toDateTimeString();
                    $ttps->save();

                    if (is_callable($onProgress)) {
                        $onProgress(array(
                            'type' => 'progress',
                            'total_process' => $dataProcess,
                            'total_data' => $ttps->total_data,
                        ));
                    }

                    //$clashProgram = 0;
                    // $listgroup = Group::whereHas('classgroup', function($query)use($class){
                    //     return $query->where('class_id',$class->group_id);
                    // });

                    //$listprogram = GroupProgram::whereIn('group_id',$listgroup->pluck('id'));

                    $timeslots = $this->getTimeslotCached($class->timeslot_id);
                    $reason = '';
                    $tl = $class->teachinglearning;
                    $slotRequire = $this->resolveSlotRequire($tl, $timeslots);
                    $activityId = $tl->class_activity_id;
                    $days = $this->getDaysCached($timeslots, $timetable->randomday==1);

                    if ($class->prefer_day!=null){
                        $arrDay = array_map('intval',explode(',',$class->prefer_day));
                        $days = $days->filter(function($d) use ($arrDay){
                            return in_array(intval($d->id),$arrDay);
                        })->values();
                        if ($timetable->randomday){
                            $days = $days->shuffle();
                        }
                    }
                    if (!$timetable->randomday){
                        $days = $this->rotateCollection($days, $rotationSeed);
                    }
                    $classSuit = $this->getClassSuitabilities($class->group_id);
                    $baseRooms = $this->getBaseRooms($class, $classSuit, $allowedRoomIds);
                    $baseSlots = $this->getSlotsCached($timeslots->id);
                    $found = false;
                    $lecturer = $class->lecturer_id;
                    $lmh = LecturerConfig::where('lecturer_id','=',$lecturer)->first();
                    $hourCountWeek = !$lmh? null:$lmh->max_hour_week;
                    $btb = !$lmh? 'N':$lmh->backtoback;
                    if (isExceedLectureHour($class->id,$lecturer,$day_id,$timeslots->duration,$slotRequire,'max_hour_week',$hourCountWeek,$startDate,$endDate)==false) {
                        $dayCount = $days->count();
                        $countDay = 0;
                        foreach ($days as $day){
                            $day_id = $day->id;
                            $hourCountDay = !$lmh? null:$lmh->max_hour_day;
                            if (isExceedLectureHour($class->id,$lecturer,$day_id,$timeslots->duration,$slotRequire,'max_hour_day',$hourCountDay,$startDate,$endDate)==false) {
                                if (isWeekend($class->id,$day_id,$timeslots->id)==false){
                                    if (sameDayExist($class->id,$day_id,$class->subject_id,$class->group_id,$class->teachinglearning->class_activity_id,$startDate,$endDate,$paternID)==false || $class->same_day=='Y'){
                                        $slots = $baseSlots;
                                        if ($class->prefer_start_time!= null && $class->prefer_end_time != null){
                                            $psts = Carbon::createFromFormat('H:i:s',$class->prefer_start_time);
                                            $pst = $psts->format('H:i:s');
                                            $pets = Carbon::createFromFormat('H:i:s',$class->prefer_end_time);
                                            $pet = $pets->format('H:i:s');
                                            $slots = $baseSlots->filter(function($s) use ($pst,$pet){
                                                return $s->start_time >= $pst && $s->start_time <= $pet && $s->end_time >= $pst && $s->end_time <= $pet;
                                            })->values();
                                        }
                                        $slots = $this->filterValidStartSlots($slots,$timeslots->id,$slotRequire);
                                        if ($timetable->randomtime){
                                            $slots = $slots->shuffle();
                                        } else {
                                            $slots = $this->rotateCollection($slots, $rotationSeed * 3);
                                        }

                                        foreach ($slots as $slot){
                                            $weekavailable = 1;
                                            $slot_id = $slot->id;
                                            if (recessTime($class->id,$day_id,$slot->start_time,$slot->end_time,$timeslots->id,$slotRequire,$slot_id,$class->subject_id)==false || $class->block_slot=='Y'){
                                                if(isbacktoback($class->id,$lecturer,$day_id,$slot_id,$btb,$slotRequire)==false){
                                                    if (isLecturerBlockSlot($class->id,$lecturer,$day_id,$slot_id,$slotRequire)==false || $class->block_slot=='Y'){
                                                        if(checkStudentGroup($class->id,$day_id,$slot_id,$class->group_id,$slotRequire,$startDate,$endDate,$paternID,$timetable->academicsession_id,$weekavailable)==false){
                                                            $rooms = $baseRooms;
                                                            if ($timetable->randomspace){
                                                                $rooms = $rooms->shuffle();
                                                            } else {
                                                                $rooms = $this->rotateCollection($rooms, $rotationSeed * 5);
                                                            }

                                                            if (count($rooms)==0){
                                                                $reason = 'No room for this class capacity or suitability type';
                                                                break 2;
                                                            }
                                                            
                                                            foreach ($rooms as $room){
                                                                $war = $weekavailable;
                                                                $room_id = $room->room_id;
                                                                if (classExist($class->id,$day_id,$slot_id,$room_id,$slotRequire,$startDate,$endDate,$paternID,$timetable->academicsession_id,$war,$class->group_id)==false && lecturerExist($class->id,$day_id,$slot_id,$lecturer,$slotRequire,$startDate,$endDate,$paternID,$timetable->academicsession_id,$war)==false && groupExist($class->id,$day_id,$slot_id,$class->group_id,$slotRequire,$startDate,$endDate,$paternID,$timetable->academicsession_id,$war)==false){
                                                                    if (isbacktobacklecturernotsamezone($class->id,$lecturer,$day_id,$slot_id,$room->building_id,$startDate,$endDate)==false){
                                                                        if (isbacktobackstudentgroupnotsamezone($class->id,$class->group_id,$day_id,$slot_id,$room->building_id,$startDate,$endDate)==false){
                                                                            $found = true;
                                                                            $weekavailable = $war;
                                                                            break 3;
                                                                        } else {
                                                                            $backtobacknotclasssamezone += 1;
                                                                        }
                                                                    } else {
                                                                        $backtobacknotsamezone += 1;
                                                                    }
                                                                }
                                                            }

                                                            if ($class->prefer_room!= null && $found == false && $reason=='' && intval($backtobacknotsamezone)==0){
                                                                $reason = 'No preferred room';
                                                                break;
                                                            }
                                                        } else {
                                                            if ($dayCount==$countDay && $reason=='' && intval($backtobacknotsamezone)==0 && $found == false && $reason==''){
                                                                $reason = 'Class conflict with other course';
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }

                                        if ($class->prefer_start_time!= null && $class->prefer_end_time != null && $found == false && $reason=='' && intval($backtobacknotsamezone)==0){
                                            $reason = 'No preferred time';
                                            break;
                                        }
                                    }
                                }
                            } else {
                                $countDay += 1;
                            }
                        }
                        if ($dayCount==$countDay && $reason=='' && intval($backtobacknotsamezone)==0){
                            $reason = 'Lecturer exceed maximum daily teaching hour';
                        }
                    } else {
                        $reason = 'Lecturer exceed maximum weekly teaching hour';
                    }

                    if ($class->prefer_day!=null && intval($backtobacknotsamezone)==0 && $found==false && $reason==''){
                        $reason = 'No preferred day';
                    }

                    if ($class->same_day=='N' && intval($backtobacknotsamezone)==0 && $found==false && $reason==''){
                        $reason = 'No slot for different day';
                    }

                    if (intval($backtobacknotsamezone)>0 && $found==false && $reason==''){
                        $reason = 'Class Back to Back conflict for lecturer';
                    } else {
                        if (intval($backtobacknotclasssamezone)>0 && $found==false && $reason==''){
                            $reason = 'Class Back to Back conflict for student group';
                        }
                    }


                    if ($found==false){
                        $uclass = TimetableCourse::find($class->id);
                        $uclass->status = 0;
                        $uclass->reason = $reason==''? 'No Slot Found':$reason;
                        $uclass->save();
                    } else {
                        switch($paternID){
                            case 1:
                                break;
                            case 2:
                                //$this->slotPaternWeekly($slotRequire,$startDate,$endDate,$day_id,$class,$slot_id,$room_id,$lecturer);
                                $this->slotWeeklyByLectureWeek($slotRequire,$class,$timetable->academicsession_id,$day_id,$slot_id,$room_id,$lecturer);
                                break;
                            case 3:
                                $this->slotPaternFortnightly($slotRequire,$class,$timetable->academicsession_id,$day_id,$slot_id,$room_id,$lecturer,$weekavailable);
                                break;
                            case 4:
                                break;
                        }

                        $uclass = TimetableCourse::find($class->id);
                        $uclass->status = 1;
                        $uclass->reason = null;
                        $uclass->save();
                    }
                    $a += 1;
                }
            }
        } catch (\Exception $e){
            flushTimetableAudits();
            $ttps = TimetableProcessStatus::find($tps->id);
            $ttps->total_process = $dataProcess;
            $ttps->current_data_process = $classID;
            $ttps->status_process = 3;
            $ttps->end_time = Carbon::now()->toDateTimeString();
            $ttps->updated_at = Carbon::now()->toDateTimeString();
            $ttps->remarks = 'Error while generating timetable';
            $ttps->save();

            session(['successStatus' => 'Error while generating timetable']);
            return array(
                'success'=>false,
                'remark'=> $e->getMessage(),
                'summary'=> $this->buildGenerateSummary($timetable->timetables_id, $totalCourses, $dataProcess, false, $alreadyScheduledCount),
            );
        }

        flushTimetableAudits();
        $scheduledCourses = TimetableCourse::where('timetable_id','=',$timetable->timetables_id)->where('status','=',1)->count();
        $ttps = TimetableProcessStatus::find($tps->id);
        $ttps->total_process = $dataProcess;
        $ttps->current_data_process = $classID;
        $summary = $this->buildGenerateSummary($timetable->timetables_id, $totalCourses, $dataProcess, false, $alreadyScheduledCount);
        if ($scheduledCourses == 0 && $dataProcess > 0) {
            $failureRemark = $this->buildGenerateFailureRemark($timetable->timetables_id, $totalCourses);
            $ttps->status_process = 3;
            $ttps->end_time = Carbon::now()->toDateTimeString();
            $ttps->updated_at = Carbon::now()->toDateTimeString();
            $ttps->remarks = $failureRemark;
            $ttps->save();
            return array('success'=>false, 'remark'=>$failureRemark, 'summary'=>$summary);
        }
        $ttps->status_process = 2;
        $ttps->end_time = Carbon::now()->toDateTimeString();
        $ttps->updated_at = Carbon::now()->toDateTimeString();
        $ttps->save();

        session(['successStatus' => 'Successfully generate timetable']);
        return array('success'=>true, 'remark'=> 'Successfully generate timetable', 'summary'=>$summary);
    }

    private function emptyGenerateSummary(){
        return array(
            'total'=>0,
            'processed'=>0,
            'successful'=>0,
            'unsuccessful'=>0,
            'already_scheduled'=>false,
            'reasons'=>array(),
            'unscheduled'=>array(),
        );
    }

    private function buildGenerateSummary($timetableId, $totalCourses, $processed, $alreadyScheduled = false, $alreadyScheduledCount = 0){
        $scheduled = TimetableCourse::where('timetable_id','=',$timetableId)->where('status','=',1)->count();
        $successful = $alreadyScheduled ? $scheduled : max(0, $scheduled - $alreadyScheduledCount);
        $reasons = TimetableCourse::where('timetable_id','=',$timetableId)
            ->where('status','=',0)
            ->whereNotNull('reason')
            ->select('reason', DB::raw('count(*) as total'))
            ->groupBy('reason')
            ->orderByDesc('total')
            ->orderBy('reason')
            ->get()
            ->map(function($reasonRow){
                return array('reason'=>$reasonRow->reason, 'count'=>(int) $reasonRow->total);
            })
            ->all();
        $unscheduled = TimetableCourse::where('timetable_courses.timetable_id','=',$timetableId)
            ->where('timetable_courses.status','=',0)
            ->leftJoin('subject','timetable_courses.subject_id','=','subject.id')
            ->leftJoin('classes','timetable_courses.group_id','=','classes.id')
            ->select('timetable_courses.id','timetable_courses.reason','subject.subject_code','subject.subject_name','classes.classes_name','classes.classes_code')
            ->orderBy('timetable_courses.id')
            ->get()
            ->map(function($row){
                $subjectLabel = $row->subject_code ? $row->subject_code : $row->subject_name;
                $classLabel = $row->classes_name ? $row->classes_name : $row->classes_code;
                $parts = array();
                if ($subjectLabel) {
                    $parts[] = $subjectLabel;
                }
                if ($classLabel) {
                    $parts[] = $classLabel;
                }
                $name = count($parts) > 0 ? implode(' - ', $parts) : 'Class #'.$row->id;
                return array('name'=>$name, 'reason'=>$row->reason);
            })
            ->all();
        $unscheduledGroups = array();
        foreach ($unscheduled as $item) {
            $label = $item['reason'] ? $item['reason'] : 'No reason recorded';
            if (!isset($unscheduledGroups[$label])) {
                $unscheduledGroups[$label] = array('reason'=>$label, 'count'=>0, 'names'=>array());
            }
            $unscheduledGroups[$label]['count']++;
            $unscheduledGroups[$label]['names'][] = $item['name'];
        }
        $unscheduled = array_values($unscheduledGroups);
        return array(
            'total'=>(int) $totalCourses,
            'processed'=>(int) $processed,
            'successful'=>(int) $successful,
            'unsuccessful'=>max(0, (int) $totalCourses - (int) $scheduled),
            'already_scheduled'=>(bool) $alreadyScheduled,
            'reasons'=>$reasons,
            'unscheduled'=>$unscheduled,
        );
    }

    private function buildGenerateFailureRemark($timetableId, $totalCourses){
        $reasons = TimetableCourse::where('timetable_id','=',$timetableId)
            ->where('status','=',0)
            ->select('reason', DB::raw('count(*) as total'))
            ->groupBy('reason')
            ->orderByDesc('total')
            ->get();
        $parts = array();
        foreach ($reasons as $reasonRow) {
            $label = $reasonRow->reason ? $reasonRow->reason : 'No Slot Found';
            $parts[] = $label.' ('.$reasonRow->total.')';
        }
        $remark = 'Generation failed: 0 of '.$totalCourses.' classes were scheduled.';
        if (count($parts) > 0) {
            $remark .= ' Reasons: '.implode('; ', $parts);
        }
        return $remark;
    }

    private function getLecturerWeeks($academicsession){
        static $cache = array();
        if (!array_key_exists($academicsession,$cache)){
            $cache[$academicsession] = LecturerWeek::where('academic_session_id',$academicsession)->select('lecturer_week_start_date','lecturer_week_end_date')->get();
        }
        return $cache[$academicsession];
    }

    private function insertTimetableDetails($rows){
        foreach (array_chunk($rows, 500) as $chunk){
            DB::table('timetable_details')->insert($chunk);
        }
    }

    private function resolveSlotRequire($teachingLearning, $timeslots){
        // Book the number of slots that matches the activity duration.
        // Fall back to slot_require when the duration is empty or not usable.
        $fallback = max(1, intval($teachingLearning->slot_require));
        $duration = intval($teachingLearning->slot_duration);
        if ($duration <= 0 || !$timeslots) {
            return $fallback;
        }
        $slotMinutes = $this->getSlotMinutes($timeslots);
        if ($slotMinutes <= 0) {
            return $fallback;
        }
        return max(1, (int) ceil($duration / $slotMinutes));
    }

    private function getSlotMinutes($timeslots){
        static $cache = array();
        $key = $timeslots->id;
        if (!array_key_exists($key,$cache)) {
            $minutes = 0;
            $slot = $this->getSlotsCached($key)->first();
            if ($slot && $slot->start_time && $slot->end_time) {
                $start = Carbon::createFromFormat('H:i:s', $slot->start_time);
                $end = Carbon::createFromFormat('H:i:s', $slot->end_time);
                $minutes = intval($end->diffInMinutes($start));
            }
            if ($minutes <= 0) {
                $minutes = intval($timeslots->duration);
            }
            $cache[$key] = $minutes > 0 ? $minutes : 0;
        }
        return $cache[$key];
    }

    private function getSlotIdsByTimeslot($timeslotId){
        static $cache = array();
        if (!array_key_exists($timeslotId,$cache)){
            $cache[$timeslotId] = $this->getSlotsCached($timeslotId)->pluck('id')->map(function($id){
                return intval($id);
            })->all();
        }
        return $cache[$timeslotId];
    }

    private function slotRangeFitsTimeslot($timeslotId,$startSlotId,$slotRequire){
        $req = max(1,intval($slotRequire));
        $slotIds = $this->getSlotIdsByTimeslot($timeslotId);
        for ($a=0;$a<$req;$a++){
            if (!in_array(intval($startSlotId) + $a,$slotIds,true)){
                return false;
            }
        }
        return true;
    }

    private function filterValidStartSlots($slots,$timeslotId,$slotRequire){
        return $slots->filter(function($s) use ($timeslotId,$slotRequire){
            return $this->slotRangeFitsTimeslot($timeslotId,$s->id,$slotRequire);
        })->values();
    }

    private function buildDetailRows($class,$slotRequire,$day_id,$slot_id,$room_id,$lecturer,$processDate,$activityId,$userId,$now){
        $rows = array();
        $req = max(1,intval($slotRequire));
        if (!$this->slotRangeFitsTimeslot($class->timeslot_id,$slot_id,$req)){
            throw new \RuntimeException('Slot range '.intval($slot_id).' to '.(intval($slot_id) + $req - 1).' does not fit in time slot group '.intval($class->timeslot_id).'.');
        }
        for ($a=0;$a<$req;$a++){
            $rows[] = array(
                'timetable_courses_id'=>$class->id,
                'slot_date'=>$processDate->format('Y-m-d'),
                'timetables_id'=>$class->timetable_id,
                'subject_id'=>$class->subject_id,
                'group_id'=>$class->group_id,
                'day_id'=>$day_id,
                'slot_id'=>$slot_id + $a,
                'room_id'=>$room_id,
                'lecturer_id'=>$lecturer,
                'class_activity_id'=>$activityId,
                'created_by'=>$userId,
                'updated_by'=>$userId,
                'created_at'=>$now,
                'updated_at'=>$now
            );
        }
        return $rows;
    }

    public function slotPaternFortnightly($slotRequire,$class,$academicsession,$day_id,$slot_id,$room_id,$lecturer,$weekavailable){
        $lws = $this->getLecturerWeeks($academicsession);
        $activityId = $class->teachinglearning->class_activity_id;
        $userId = Auth::user()->users_id;
        $now = Carbon::now()->toDateTimeString();
        $rows = array();
        $c=0;
        foreach ($lws as $lw){
            $c++;
            $writeWeek = ($weekavailable==1)? ($c % 2 == 1) : ($c % 2 == 0);
            if (!$writeWeek){
                continue;
            }
            $processDate = new Carbon($lw->lecturer_week_start_date);
            $edate = new Carbon($lw->lecturer_week_end_date);
            while ($processDate->lte($edate)){
                if (intval($processDate->dayOfWeek)==intval($day_id)){
                    $rows = array_merge($rows, $this->buildDetailRows($class,$slotRequire,$day_id,$slot_id,$room_id,$lecturer,$processDate,$activityId,$userId,$now));
                }
                $processDate->addDay();
            }
        }
        if (count($rows)>0){
            $this->insertTimetableDetails($rows);
        }
    }

    public function slotWeeklyByLectureWeek($slotRequire,$class,$academicsession,$day_id,$slot_id,$room_id,$lecturer){
        $lws = $this->getLecturerWeeks($academicsession);
        $activityId = $class->teachinglearning->class_activity_id;
        $userId = Auth::user()->users_id;
        $now = Carbon::now()->toDateTimeString();
        $rows = array();
        foreach ($lws as $lw){
            $processDate = new Carbon($lw->lecturer_week_start_date);
            $edate = new Carbon($lw->lecturer_week_end_date);
            while ($processDate->lte($edate)){
                if (intval($processDate->dayOfWeek)==intval($day_id)){
                    $rows = array_merge($rows, $this->buildDetailRows($class,$slotRequire,$day_id,$slot_id,$room_id,$lecturer,$processDate,$activityId,$userId,$now));
                }
                $processDate->addDay();
            }
        }
        if (count($rows)>0){
            $this->insertTimetableDetails($rows);
        }
    }

    private function getTimeslotCached($id){
        static $cache = array();
        if (!array_key_exists($id,$cache)){
            $cache[$id] = Timeslot::find($id);
        }
        return $cache[$id];
    }

    private function getDaysCached($timeslots,$random){
        static $cache = array();
        $key = $timeslots->id;
        if (!array_key_exists($key,$cache)){
            $cache[$key] = CalendarDay::whereBetween('id',array($timeslots->start_day, $timeslots->end_day))->get();
        }
        return $random? $cache[$key]->shuffle() : $cache[$key];
    }

    private function getSlotsCached($timeslotId){
        static $cache = array();
        if (!array_key_exists($timeslotId,$cache)){
            $cache[$timeslotId] = Slot::where('time_slot_id','=',$timeslotId)->get();
        }
        return $cache[$timeslotId];
    }

    private function getClassSuitabilities($groupId){
        static $cache = array();
        if (!array_key_exists($groupId,$cache)){
            $cache[$groupId] = ClassRoomSuitabilities::where('classes_id',$groupId)->pluck('suitabilities_id')->all();
        }
        return $cache[$groupId];
    }

    private function rotateCollection($items,$offset){
        $count = $items->count();
        if ($count <= 1){
            return $items;
        }
        $offset = intval($offset) % $count;
        if ($offset == 0){
            return $items;
        }
        return $items->slice($offset)->concat($items->slice(0,$offset))->values();
    }

    private function getBaseRooms($class,$classSuit,$allowedRoomIds){
        static $cache = array();
        $key = $class->group_id.'|'.$class->group_capacity.'|'.$class->prefer_room;
        if (!array_key_exists($key,$cache)){
            $query = RoomSuitability::join('room','room_id','room.id')->where('room.isActive','=','Y')->where('capacity','>=',$class->group_capacity)->whereIn('suitability_id',$classSuit)->whereIn('room_id',$allowedRoomIds);
            if ($class->prefer_room!=null){
                $query->whereIn('room_id',explode(',',$class->prefer_room));
            }
            $cache[$key] = $query->get();
        }
        return $cache[$key];
    }

    public function slotPaternWeekly($slotRequire,$startDate,$endDate,$day_id,$class,$slot_id,$room_id,$lecturer){
        if (!$this->slotRangeFitsTimeslot($class->timeslot_id,$slot_id,$slotRequire)){
            throw new \RuntimeException('Slot range '.intval($slot_id).' to '.(intval($slot_id) + max(1,intval($slotRequire)) - 1).' does not fit in time slot group '.intval($class->timeslot_id).'.');
        }
        if ($slotRequire==1){
            $sdate = new Carbon($startDate);
            $edate = new Carbon($endDate);
            $processDate = $sdate;
            $finish = false;
            $b = 0;
            $dd = 0;
            while ($finish==false){
                $b += 1;
                $dd = date('w', strtotime($processDate));
                if (intval($dd)==intval($day_id)){
                    $tt = new TimetableDetail;
                    $tt->timetable_courses_id = $class->id;
                    $tt->slot_date = $processDate;
                    $tt->timetables_id = $class->timetable_id;
                    $tt->subject_id = $class->subject_id;
                    $tt->group_id = $class->group_id;
                    $tt->day_id = $day_id;
                    $tt->slot_id = $slot_id;
                    $tt->room_id = $room_id;
                    $tt->lecturer_id = $lecturer;
                    $tt->class_activity_id = $class->teachinglearning->class_activity_id;
                    $tt->created_by = Auth::user()->users_id;
                    $tt->updated_by = Auth::user()->users_id;
                    $tt->save();
                }
                $processDate = $sdate->addDays(1);
                if ($processDate->greaterThan($edate)){
                    $finish = true;
                }
            }
        } else {
            $pslot = $slot_id;
            for ($a=0;$a<$slotRequire;$a++){
                $pslot = $slot_id + $a;
                $sdate = new Carbon($startDate);
                $edate = new Carbon($endDate);
                $processDate = $sdate;
                $finish = false;
                $b = 0;
                $dd = 0;
                while ($finish==false){
                    $b += 1;
                    $dd = date('w', strtotime($processDate));
                    if (intval($dd)==intval($day_id)){
                        $tt = new TimetableDetail;
                        $tt->timetable_courses_id = $class->id;
                        $tt->slot_date = $processDate;
                        $tt->timetables_id = $class->timetable_id;
                        $tt->subject_id = $class->subject_id;
                        $tt->group_id = $class->group_id;
                        $tt->day_id = $day_id;
                        $tt->slot_id = $pslot;
                        $tt->room_id = $room_id;
                        $tt->lecturer_id = $lecturer;
                        $tt->class_activity_id = $class->teachinglearning->class_activity_id;
                        $tt->created_by = Auth::user()->users_id;
                        $tt->updated_by = Auth::user()->users_id;
                        $tt->save();
                    }
                    $processDate = $sdate->addDays(1);
                    if ($processDate->greaterThan($edate)){
                        $finish = true;
                    }
                }
            }
        }
    }


    public function storeSubject(Request $request){
        if ($request->status==1){
            //$sgs = SubjectStudentGroup::where('subject_id','=',$request->subject)->get();
            $sgs = Class_::where('subject_id','=',$request->subject)->get();

            foreach ($sgs as $sg){
                for ($a=0;$a<$sg->frequency;$a++){
                    $tts = new TimetableCourse;
                    $tts->timetable_id = $request->timetables;
                    $tts->subject_id = $request->subject;
                    $tts->group_id = $sg->id;
                    $tts->group_capacity = $sg->capacity;
                    $tts->lecturer_id = $sg->lecturer_id;
                    $tts->teaching_learning_id = $sg->teaching_learning_id;
                    $tts->save();
                }
            }
        } else {
            $tts = TimetableCourse::where('subject_id','=',$request->subject)->where('timetable_id','=',$request->timetables)->get();
            foreach ($tts as $tt){
                $ssgs = TimetableConstraintSubjectGroup::where('timetable_courses_id','=',$tt->id);
                $ssgs->delete();

                $audit = TimetableAudit::where('timetable_courses_id','=',$tt->id);
                $audit->delete();

                TimetableDetail::where('timetable_courses_id','=',$tt->id)->delete();
            }

            $ttc = TimetableCourse::where('subject_id','=',$request->subject)->where('timetable_id','=',$request->timetables);
            $ttc->delete();
        }

        $data = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('group','timetable_courses.group_id','group.id')
            ->join('users','timetable_courses.lecturer_id','users.users_id')
            ->select('timetable_courses.id','subject.subject_name','subject.subject_code','group.group_name','users.name as lecturerName','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$request->timetables)->orderBy('id','Desc')->get();

        return response()->json($data);
    }

    public function getTimetableCourse(Request $request){
        $ttc = TimetableCourse::where('timetable_id','=',$request->id)->get();
        return response()->json($ttc);
    }

    public function deleteCourse(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $dc = TimetableCourse::find($request->id);

        TimetableAudit::where('timetable_courses_id',$request->id)->delete();
        TimetableConstraintSubjectGroup::where('timetable_courses_id',$request->id)->delete();
        TimetableDetail::where('timetable_courses_id',$request->id)->delete();

        $ttID = $dc->timetable_id;
        $dc->delete();
        
        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('classes','timetable_courses.group_id','classes.id')
            ->select('timetable_courses.id','subject.subject_name','subject.subject_code','classes.classes_name','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$dc->timetable_id)->orderBy('id','Desc')->get();
        return response()->json($ttc);
    }

    public function preferStart(Request $request){
        $dc = TimetableCourse::find($request->id);
        $dc->prefer_start_time = $request->start!='-'? $request->start:null;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function preferEnd(Request $request){
        $dc = TimetableCourse::find($request->id);
        $dc->prefer_end_time = $request->end!='-'? $request->end:null;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function preferDay(Request $request){
        $dc = TimetableCourse::find($request->id);
        $dc->prefer_day = $request->sday!=''? $request->sday:null;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function unslotCourse(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
        ini_set('max_execution_time', 1800);
        
        TimetableDetail::where('timetable_courses_id',$request->id)->delete();

        $dc = TimetableCourse::find($request->id);
        $dc->status = 0;
        $dc->save();
        

        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('classes','timetable_courses.group_id','classes.id')
            ->select('timetable_courses.id','subject.subject_name','subject.subject_code','classes.classes_name','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$dc->timetable_id)->orderBy('id','Desc')->get();
        $ttd = TimetableDetail::where('timetables_id', $dc->timetable_id)->get();
        $student_groups = ClassStudentGroup::with('groups')->select('group_id', 'class_id')->whereIn('class_id', $ttd->pluck('group_id'))->get();
        return response()->json(['data'=>$ttc, 'student_groups'=>$student_groups]);
    }

    public function sameday(Request $request){
        $dc = TimetableCourse::find($request->id);
        $dc->same_day = $request->sameday;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function blockslot(Request $request){
        $dc = TimetableCourse::find($request->id);
        $dc->block_slot = $request->blockslot;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function viewschedular($id){
        $tt = Timetable::find(decrypt($id));
        if (!$tt) {
            abort(404);
        }
        $slots = Slot::where('time_slot_id','=',$tt->timeslot_id)->orderBy('id', 'ASC')->get();
        $details = TimetableDetail::where('timetables_id','=',$tt->timetables_id)->get();
        return view ('timetable.viewschedularbyid',compact('slots','details'));
    }

    public function viewfullcalendar1(Request $request){
        $details = TimetableDetail::where('timetables_id','=',$request->id)->orderBy('subject_id','ASC')->orderBy('group_id','ASC')->orderBy('day_id','ASC')->orderBy('slot_date','ASC')->orderBy('slot_id','ASC')->get();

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
                $group = $detail->group->classes_name;
                $start_time = $detail->slot->start_time;
                $end_time = $detail->slot->end_time;
                $room = $detail->room->name;
                $lecturer = $detail->lecturer->name;
                $activity = $detail->classactivity->name;
                $crdate = $detail->slot_date;
            } else {
                if ($subject != strtoupper($detail->subject->subject_code) || $group != $detail->group->classes_name || $lecturer != $detail->lecturer->name || $room != $detail->room->name || $activity != $detail->classactivity->name || $crdate != $detail->slot_date){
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
                    'description' => '<div>'.$activity.'<br/>'.$lecturer.'<br/>'.$group.'<br/>'.$room.'</div>'
                ];

                $subject = strtoupper($detail->subject->subject_code);
                $group = $detail->group->classes_name;
                $start_time = $detail->slot->start_time;
                $end_time = $detail->slot->end_time;
                $room = $detail->room->name;
                $lecturer = $detail->lecturer->name;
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

        return response()->json([
            'event' => $datas
        ]);
    }

    public function dropSchedular(Request $request){
        $drop = TimetableDetail::where('timetables_id','=',decrypt($request->id));
        $drop->delete();

        $tt = TimetableCourse::where('timetable_id','=',decrypt($request->id))->update(['status'=>0, 'reason'=>null]);
        $tts = TimetableCourse::where('timetable_id','=',decrypt($request->id))->get();

        foreach ($tts as $tt){
            $dropaudit = TimetableAudit::where('timetable_courses_id','=',$tt->id);
            $dropaudit->delete();

            $dropcombineaudit = TimetableConstraintSubjectGroup::where('timetable_courses_id','=',$tt->id);
            $dropcombineaudit->delete();
        }

        // $ts = TimetableSpace::where('timetables_id',decrypt($request->id));
        // $ts->delete();

        session(['successStatus' => 'Successfully drop schedular']);
        return response()->json(array('success' => true));
    }

    public function getRoomInfo($timetableID,$campusID,$zoneID,$sloted){
        $tss = TimetableSpace::where('timetables_id',$timetableID)->select('room_id')->get();
        $obuildings = Building::where('isActive','=','Y')->where('campus_id',$campusID);
        // if ($zoneID){
        //     $obuildings = $obuildings->where('zone_id',$zoneID);
        // }
        $levels = Level::where('isActive','=','Y')->whereIn('building_id',$obuildings->pluck('id'))->get();
        $rooms = Room::where('isActive','=','Y')->whereIn('level_id',$levels->pluck('id'))->select('id', 'code', 'name', 'level_id')->get();
        $tree = '<ul id="tree1">';
        $buildings = $obuildings->get();

        foreach ($buildings as $building) {
            $tree .= '<li id="'.$building->code.'"><a href="#">'.$building->code.'-'.$building->name.'</a>';
            if (count($building->level)){
                if ($sloted==0){
                    $tree .= '<button type="button" style="margin-left:5px;" onclick="fncGetAll(\''.$building->code.'\')">Select All</button>';
                    $tree .= '<button type="button" style="margin-left:5px;" onclick="fncRemoveAll(\''.$building->code.'\')">Unselect All</button><ul>';
                } else {
                    $tree .= '<ul>';
                }

                foreach ($levels as $level) {
                    if ($level->building_id==$building->id){
                        $tree .= '<li id="'.$building->code.'-'.$level->code.'"><a href="#">'.$level->code.'-'.$level->name.'</a>';
                        if (count($level->room)){
                            if ($sloted==0){
                                $tree .= '<button type="button" style="margin-left:5px;" onclick="fncGetAll(\''.$building->code.'-'.$level->code.'\')">Select All</button>';
                                $tree .= '<button type="button" style="margin-left:5px;" onclick="fncRemoveAll(\''.$building->code.'-'.$level->code.'\')">Unselect All</button><ul>';
                            } else {
                                $tree .= '<ul>';
                            }
                            foreach ($rooms as $room) {
                                if ($room->level_id==$level->id){
                                    $chk = '';
                                    foreach($tss as $ts){
                                        if($room->id==$ts->room_id){
                                            $chk = 'checked';
                                        }
                                    }

                                    if ($sloted==0){
                                        $disabled = '';
                                    } else {
                                        $disabled = 'disabled';
                                    }

                                    $tree .= '<li id="'.$building->code.'-'.$level->code.'-'.$room->id.'"><input name="lstSpace" class="lstSpace" type="checkbox" style="margin-right: 10px; cursor: pointer;" value="'.$room->id.'" data-id="'.$room->id.'" '.$chk.' '.$disabled.' /><label style="margin-right: 10px">'.$room->code.'-'.$room->name.'</label></li>';
                                }
                            }
                            $tree .= '</ul>';
                        }
                        $tree .= '</li>';
                    }
                }
                $tree .= '</ul>';
            }
            $tree .= '</li>';
        }
        $tree .= '</ul>';

        return $tree;
    }

    public function getSpaceInfo($timetableID,$selected,$suitability,$capacity){
        $tss = TimetableSpace::where('timetables_id',$timetableID)->select('room_id')->get();
        $rooms = Room::join('room_suitabilities','room.id','room_id')->where('room_suitabilities.capacity','>=',$capacity)->whereIn('room_suitabilities.suitability_id',$suitability)->where('room.isActive','=','Y')->whereIn('room.id',$tss)->select('room.id', 'room.code', 'room.name', 'room.level_id','room.building_id')->distinct()->get();
        $levels = Level::where('isActive','=','Y')->whereIn('id',$rooms->pluck('level_id'))->get();
        $buildings = Building::where('isActive','=','Y')->whereIn('id',$rooms->pluck('building_id'))->get();
        $tree = '<ul id="tree1">';
        $arr = explode(',',$selected);

        foreach ($buildings as $building) {
                $tree .= '<li><a href="#">'.$building->code.'-'.$building->name.'</a>';
                if (count($building->level)){
                    $tree .= '<ul>';
                    foreach ($levels as $level) {
                        if ($level->building_id==$building->id){
                            $tree .= '<li><a href="#">'.$level->code.'-'.$level->name.'</a>';
                            if (count($level->room)){
                                $tree .= '<ul>';
                                foreach ($rooms as $room) {
                                    if ($room->level_id==$level->id){
                                        $chk = '';
                                        for ($a=0;$a<sizeof($arr);$a++){
                                            if($room->id==$arr[$a]){
                                                $chk = 'checked';
                                            }
                                        }
                                        $tree .= '<li><input name="lstRoom" type="checkbox" style="margin-right: 10px; cursor: pointer;" value="'.$room->id.'" '.$chk.' />'.$room->code.'-'.$room->name.'</li>';
                                    }
                                }
                                $tree .= '</ul>';
                            }
                            $tree .= '</li>';
                        }
                    }
                    $tree .= '</ul>';
                }
                $tree .= '</li>';
        }
        $tree .= '</ul>';


        return $tree;
    }

    public function addSpaceModal($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $ttc = TimetableCourse::find($id);
        $timetables = Timetable::find($ttc->timetable_id);
        $suitability = ClassRoomSuitabilities::where('classes_id',$ttc->group_id)->select('suitabilities_id')->get();
        $tree = $this->getSpaceInfo($ttc->timetable_id,$ttc->prefer_room,$suitability,$ttc->group_capacity);

        return view('timetable.addspacemodal',compact('tree','ttc'));
    }

    public function preferroom(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $room = TimetableCourse::find(decrypt($request->id));
        $room->prefer_room = $request->roomlist!=''? $request->roomlist:null;
        $room->save();
        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('classes','timetable_courses.group_id','classes.id')
            ->select('timetable_courses.id', 'classes.id as class_id', 'subject.subject_name','subject.subject_code','classes.classes_name','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$room->timetable_id)->orderBy('id','Desc')->get();
        $ttd = TimetableDetail::where('timetables_id', $room->timetable_id)->get();
        $student_groups = ClassStudentGroup::with('groups')->select('group_id', 'class_id')->whereIn('class_id', $ttd->pluck('group_id'))->get();
        return response()->json(['data'=>$ttc, 'student_groups'=>$student_groups]);
    }

    public function setpriority(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $pri = TimetableCourse::find($request->id);
        $pri->priority = $request->spriority!='-'? $request->spriority:null;
        $pri->save();

        return response()->json(array('success' => true));
    }

    public function syncSubject(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $td = TimetableCourse::find($request->id);
        $sync = TimetableCourse::where('timetable_id','=',$td->timetable_id)->where('subject_id','=',$td->subject_id)->where('teaching_learning_id','=',$td->teaching_learning_id)->update(['prefer_day'=>$td->prefer_day, 'prefer_start_time'=>$td->prefer_start_time,'prefer_end_time'=>$td->prefer_end_time,'prefer_room'=>$td->prefer_room,'combine_subject'=>$td->combine_subject, 'block_slot'=>$td->block_slot, 'same_day'=>$td->same_day, 'priority'=>$td->priority]);

        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('classes','timetable_courses.group_id','classes.id')
            ->select('timetable_courses.id','subject.subject_name','subject.subject_code','classes.id as class_id','classes.classes_name','classes.classes_code','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$td->timetable_id)->orderBy('id','Desc')->get();
        $ttd = TimetableDetail::where('timetables_id', $td->timetable_id)->get();
        $student_groups = ClassStudentGroup::with('groups')->select('group_id', 'class_id')->whereIn('class_id', $ttd->pluck('group_id'))->get();
        return response()->json(['data'=>$ttc, 'student_groups'=>$student_groups]);
    }

    public function syncGroup(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $td = TimetableCourse::find($request->id);
        $sync = TimetableCourse::where('timetable_id','=',$td->timetable_id)->where('subject_id','=',$td->subject_id)->where('group_id','=',$td->group_id)->where('teaching_learning_id','=',$td->teaching_learning_id)->update(['prefer_day'=>$td->prefer_day, 'prefer_start_time'=>$td->prefer_start_time,'prefer_end_time'=>$td->prefer_end_time,'prefer_room'=>$td->prefer_room,'combine_subject'=>$td->combine_subject, 'block_slot'=>$td->block_slot, 'same_day'=>$td->same_day, 'priority'=>$td->priority]);

        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('classes','timetable_courses.group_id','classes.id')
            ->select('timetable_courses.id','subject.subject_name','subject.subject_code','classes.id as class_id','classes.classes_name','classes.classes_code','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$td->timetable_id)->orderBy('id','Desc')->get();
        $ttd = TimetableDetail::where('timetables_id', $td->timetable_id)->get();
        $student_groups = ClassStudentGroup::with('groups')->select('group_id', 'class_id')->whereIn('class_id', $ttd->pluck('group_id'))->get();
        return response()->json(['data'=>$ttc, 'student_groups'=>$student_groups]);
    }

    public function searchCombineSubject($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $ttc = TimetableCourse::find($id);
        $programs = Program::where('isActive','=','Y')->get();
        $faculties = Faculty::where('isActive','=','Y')->get();
        $subjects = DB::table('subject')->join('subject_student_groups','subject.id','subject_student_groups.subject_id')->join('faculty','subject.faculty_id','faculty.id')->join('group','subject_student_groups.group_id','group.id')->where('subject.isActive','=','Y')->where('subject.id','!=',$ttc->subject_id)->select('subject_code','subject_name','group_name','faculty_name','subject_student_groups.id','subject.faculty_id')->get();

        return view('timetable.addcombinesubject',compact('ttc','programs','faculties','subjects'));
    }

    public function addCombineSubject(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $subjects = $request->cgroup;
        $tmp = '';
        foreach ($subjects as $subject){
            if ($tmp==''){
                $tmp = $subject;
            }else{
                $tmp .= ','.$subject;
            }
        }

        $tt = TimetableCourse::find(decrypt($request->id));
        $tt->combine_subject = $tmp;
        $tt->save();

        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('group','timetable_courses.group_id','group.id')
            ->select('timetable_courses.id','subject.subject_name','group.group_name','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$tt->timetable_id)->orderBy('id','Desc')->get();
        return response()->json($ttc);
    }

    public function removeCombineSubject(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $td = TimetableCourse::find($request->id);
        $arr = explode(',',$td->combine_subject);
        $tmp = '';
        for ($a=0;$a<sizeof($arr);$a++){
            if($arr[$a]!=$request->group){
                if($tmp==''){
                    $tmp = $arr[$a];
                }else{
                    $tmp .= ','.$arr[$a];
                }
            }
        }

        $td->combine_subject = $tmp==''? null:$tmp;
        $td->save();

        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('group','timetable_courses.group_id','group.id')
            ->select('timetable_courses.id','subject.subject_name','group.group_name','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$td->timetable_id)->orderBy('id','Desc')->get();
        return response()->json($ttc);
    }

    public function addTemplateModal($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $ttc = TimetableCourse::find($id);
        $slots = Slot::where('time_slot_id','=',$ttc->timeslot_id)->orderBy('id', 'ASC')->get();
        $cdays = CalendarDay::all();
        $suitability = ClassRoomSuitabilities::where('classes_id',$ttc->group_id)->select('suitabilities_id')->get();
        $tree = $this->getSpaceInfo($ttc->timetable_id,null,$suitability,$ttc->group_capacity);
        return view('timetable.addtemplatemodal',compact('tree','ttc','slots','cdays'));
    }

    public function storeTemplate(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $ttc = TimetableCourse::find($request->id);
        $template = new TimetableTemplate;
        $template->timetable_courses_id = $request->id;
        $template->prefer_start_time = $request->t_start_time==''? null:$request->t_start_time;
        $template->prefer_end_time = $request->t_end_time==''? null:$request->t_end_time;
        $template->day_id = $request->t_day==''? null:$request->t_day;
        $template->room_id = $request->room==''? null:$request->room;
        $template->save();

        $ttc = DB::table('timetable_courses')
            ->join('subject','timetable_courses.subject_id','=','subject.id')
            ->join('teaching_learnings','timetable_courses.teaching_learning_id','teaching_learnings.id')
            ->join('group','timetable_courses.group_id','group.id')
            ->select('timetable_courses.id','subject.subject_name','group.group_name','timetable_courses.lecturer_id','teaching_learnings.name','group_capacity','timetable_courses.subject_id','prefer_start_time','prefer_end_time','prefer_day','status','block_slot','same_day','reason','prefer_room','combine_subject','priority')
            ->where('timetable_courses.timetable_id','=',$ttc->timetable_id)->orderBy('id','Desc')->get();
        return response()->json($ttc);
    }

    public function duplicate(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $tt = Timetable::find(decrypt($request->id));
        $ttcs = TimetableCourse::where('timetable_id',$tt->timetables_id)->get();

        $timetable =  new Timetable;
        $timetable->timetables_id = generateId('TT','timetables','timetables_id');
        $timetable->name = $tt->name.'_COPY';
        $timetable->description = $tt->description;
        $timetable->start_date = $tt->start_date;
        $timetable->end_date = $tt->end_date;
        $timetable->campus_id = $tt->campus_id;
        $timetable->faculty_id = $tt->faculty_id;
        $timetable->created_by = $tt->created_by;
        $timetable->academicsession_id = $tt->academicsession_id;

        //$timetable->timeslot_id = $tt->timeslot_id;
        // $timetable->timetabletype = $tt->timetabletype;
        // $timetable->program_id = $tt->program_id;
        // $timetable->study_plan_id = $tt->study_plan_id;
        $timetable->save();

        foreach ($ttcs as $ttc){
            $tts = new TimetableCourse;
            $tts->timetable_id = $timetable->timetables_id;
            $tts->subject_id = $ttc->subject_id;
            $tts->timeslot_id = $ttc->timeslot_id;
            $tts->group_id = $ttc->group_id;
            $tts->group_capacity = $ttc->group_capacity;
            $tts->lecturer_id = $ttc->lecturer_id;
            $tts->teaching_learning_id = $ttc->teaching_learning_id;
            $tts->prefer_template = $ttc->prefer_template;
            $tts->prefer_start_time = $ttc->prefer_start_time;
            $tts->prefer_end_time = $ttc->prefer_end_time;
            $tts->prefer_day = $ttc->prefer_day;
            $tts->prefer_room = $ttc->prefer_room;
            $tts->combine_subject = $ttc->combine_subject;
            $tts->block_slot = $ttc->block_slot;
            $tts->same_day = $ttc->same_day;
            $tts->status = 0;
            $tts->priority = $ttc->priority;
            $tts->save();
        }

        session(['successStatus' => 'Successfully duplicate timetable']);
        return response()->json(array('success' => true));
    }

    public function viewResult($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $tdays = CalendarDay::all();
        $tts = Timetable::where('timetables_id',decrypt($id))->select('academicsession_id')->first();
        $academicsessionId = optional($tts)->academicsession_id;
        $weekQuery = LecturerWeek::where('academic_session_id',$academicsessionId);
        $startdate = (clone $weekQuery)->where('lecturer_week_name','Week 1')->select('lecturer_week_start_date')->first();
        $enddate = (clone $weekQuery)->where('lecturer_week_name','Week 2')->select('lecturer_week_end_date')->first();
        if (!$startdate) {
            $startdate = (clone $weekQuery)->whereNotNull('lecturer_week_start_date')->orderBy('lecturer_week_start_date','ASC')->select('lecturer_week_start_date')->first();
        }
        if (!$enddate) {
            $enddate = (clone $weekQuery)->whereNotNull('lecturer_week_end_date')->orderBy('lecturer_week_end_date','DESC')->select('lecturer_week_end_date')->first();
        }
        $sdate = $startdate ? new Carbon($startdate->lecturer_week_start_date) : null;
        $edate = $enddate ? new Carbon($enddate->lecturer_week_end_date) : null;
        if (!$sdate || !$edate) {
            $academicsession = AcademicSession::find($academicsessionId);
            if ($academicsession) {
                if (!$sdate && $academicsession->start_date) {
                    $sdate = new Carbon($academicsession->start_date);
                }
                if (!$edate && $academicsession->end_date) {
                    $edate = new Carbon($academicsession->end_date);
                }
            }
        }
        $slotDetails = TimetableDetail::where('timetables_id',decrypt($id))->distinct()->pluck('slot_id')->all();
        list($slots,$slotIdMap) = canonicalTimetableSlots($slotDetails);
        $datas = TimetableDetail::select('timetable_courses_id','day_id','slot_id','subject_id','lecturer_id','room_id','group_id','class_activity_id')->distinct()
                    ->where('timetables_id',decrypt($id))
                    ->when($sdate && $edate,function($query)use($sdate,$edate){
                        return $query->whereBetween('slot_date',array($sdate,$edate));
                    })
                    ->orderby('day_id','ASC')
                    ->orderby('timetable_courses_id','ASC')
                    ->orderby('slot_id','ASC')->get();
        $datas = $datas->map(function($row) use ($slotIdMap){
            $row->slot_id = $slotIdMap[$row->slot_id] ?? $row->slot_id;
            return $row;
        })->sortBy(function($row){
            return sprintf('%05d-%010d-%010d',$row->day_id,$row->timetable_courses_id,$row->slot_id);
        })->values();

        $groups = ClassStudentGroup::with('groups')->whereIn('class_id',$datas->pluck('group_id'))->get();
        $rooms = Room::select('id','code','name')->whereIn('id',$datas->pluck('room_id'))->get();
        $subjects = Subject::select('id','subject_code','subject_name')->whereIn('id',$datas->pluck('subject_id'))->get();
        $classes = Class_::select('id','classes_name','classes_code')->whereIn('id',$datas->pluck('group_id'))->get();
        $activities = ClassActivity::select('id','code','name')->whereIn('id',$datas->pluck('class_activity_id'))->get();
        $lecturers = User::select('users_id','name')->whereIn('users_id',$datas->pluck('lecturer_id'))->get();
        $records[] = $this->sortProperData($datas);
        return view('timetable.viewtimetableresult',compact('tdays','slots','groups','rooms','subjects','classes','activities','lecturers','records'));
    }

    public function sortProperData($datas){        
        $records=[];
        $dayID = '';
        $courseID = '';
        $slotID = '';
        $lecturerID = '';
        $activityID = '';
        $roomID = '';
        $groupID = '';
        $subjectID = '';
        $endslot = '';
        $store = 0;
        foreach ($datas as $data){
            if ($dayID==''){
                $dayID = $data->day_id;
                $courseID = $data->timetable_courses_id;
                $slotID = $data->slot_id;
                $lecturerID = $data->lecturer_id;
                $activityID = $data->class_activity_id;
                $roomID = $data->room_id;
                $groupID = $data->group_id;
                $subjectID = $data->subject_id;
                $endslot = $data->slot_id;
            } else {
                if ($dayID != $data->day_id || $courseID != $data->timetable_courses_id || $lecturerID != $data->lecturer_id || $activityID != $data->class_activity_id || $roomID != $data->room_id || $groupID != $data->group_id || $subjectID != $data->subject_id || intval($data->slot_id) != (intval($endslot) + 1)){
                    $store = 1;
                } else {
                    $endslot = $data->slot_id;
                }
            }

            if ($store==1){
                $records[]=[
                    'day_id' => $dayID,
                    'timetable_courses_id' => $courseID,
                    'slot_id' => $slotID,
                    'endslot' => $endslot,
                    'lecturer_id' => $lecturerID,
                    'class_activity_id' => $activityID,
                    'room_id' => $roomID,
                    'group_id' => $groupID,
                    'subject_id' => $subjectID
                ];

                $dayID = $data->day_id;
                $courseID = $data->timetable_courses_id;
                $slotID = $data->slot_id;
                $lecturerID = $data->lecturer_id;
                $activityID = $data->class_activity_id;
                $roomID = $data->room_id;
                $groupID = $data->group_id;
                $subjectID = $data->subject_id;
                $endslot = $data->slot_id;
                $store = 0;
            }
        }

        $records[]=[
            'day_id' => $dayID,
            'timetable_courses_id' => $courseID,
            'slot_id' => $slotID,
            'endslot' => $endslot,
            'lecturer_id' => $lecturerID,
            'class_activity_id' => $activityID,
            'room_id' => $roomID,
            'group_id' => $groupID,
            'subject_id' => $subjectID
        ];

        return $records;
    }

    public function viewfullcalendar($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        //$timetables = Timetable::find(decrypt($id));
        $details = TimetableDetail::where('timetables_id','=',decrypt($id))
        ->join('subject','subject_id','subject.id')
        ->join('classes','group_id','classes.id')
        ->join('slots','slot_id','slots.id')
        ->join('room','room_id','room.id')
        ->join('class_activities','class_activity_id','class_activities.id')
        ->select('subject.subject_code', 'group_id', 'classes.classes_name', 'classes.id as class_id','slots.start_time','slots.end_time','room.name as roomName', 'timetable_details.lecturer_id','class_activities.name as activityName','timetable_details.slot_date')
        ->orderBy('timetable_details.subject_id','ASC')
        ->orderBy('timetable_details.group_id','ASC')
        ->orderBy('timetable_details.day_id','ASC')
        ->orderBy('timetable_details.slot_date','ASC')
        ->orderBy('timetable_details.slot_id','ASC')
        ->orderBy('slots.start_time','ASC')->get();
        $subject = '';
        $group = '';
        $class = '';
        $groups = '';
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
            $student_group = ClassStudentGroup::select('group_id')->where('class_id', $detail->group_id)->get();
            $groups = Group::select('group_name')->whereIn('id', $student_group->pluck('group_id'))->orderBy('group_name', 'ASC')->get();
            if ($subject==''){
                $subject = strtoupper($detail->subject_code);
                $class = $detail->classes_name;
                $start_time = $detail->start_time;
                $end_time = $detail->end_time;
                $room = $detail->roomName;
                $lecturerID = $detail->lecturer_id;
                if ($detail->lecturer_id!=null){
                    $lc = User::where('users_id',$detail->lecturer_id)->first();
                    $lecturer = $lc->name;
                } else {
                    $lecturer = 'Not Assigned';
                }
                $activity = $detail->activityName;
                $crdate = $detail->slot_date;
            } else {
                if ($subject != strtoupper($detail->subject_code) || $lecturerID != $detail->lecturer_id || $class != $detail->classes_name || $room != $detail->roomName || $activity != $detail->activityName || $crdate != $detail->slot_date){
                    $store=1;
                } else {
                    $end_time = $detail->end_time;
                }
            }

            if ($store==1){
                if ($activity=='KULIAH'){
                    $bgcolor = '#2E86C1';
                } else {
                    $bgcolor = '#D68910';
                }

                $descriptions = '<div>'.$activity.'<br/>'.$lecturer.'<br/>'.$class.'<br/>(';
                $descriptions .= $groups->pluck('group_name')->implode(',');
                $descriptions.=')<br/>'.$room.'</div>';
                $datas[]=[
                    'id' => $i,
                    'title' => $subject,
                    'start' => $crdate.' '.$start_time,
                    'end' => $crdate.' '.$end_time,
                    'backgroundColor' => $bgcolor,
                    'description' => $descriptions
                ];

                $subject = strtoupper($detail->subject_code);
                $class = $detail->classes_name;
                $start_time = $detail->start_time;
                $end_time = $detail->end_time;
                $room = $detail->roomName;
                $lecturerID = $detail->lecturer_id;
                if ($detail->lecturer_id!=null){
                    $lc = User::where('users_id',$detail->lecturer_id)->first();
                    $lecturer = $lc->name;
                } else {
                    $lecturer = 'NOT ASSIGNED';
                }
                $activity = $detail->activityName;
                $crdate = $detail->slot_date;
                $i += 1;
            }
        }

        if ($activity=='KULIAH'){
            $bgcolor = '#2E86C1';
        } else {
            $bgcolor = '#D68910';
        }

        $descriptions = '<div>'.$activity.'<br/>'.$lecturer.'<br/>'.$class.'<br/>(';
        if(!empty($groups)){
            $descriptions .= $groups->pluck('group_name')->implode(',');
        }
        $descriptions.=')<br/>'.$room.'</div>';

        $datas[]=[
            'id' => $i,
            'title' => $subject,
            'start' => $crdate.' '.$start_time,
            'end' => $crdate.' '.$end_time,
            'backgroundColor' => $bgcolor,
            'desc' => $descriptions
        ];
        return view('timetable.viewschedularfullcalendarbyid',compact('datas'));
    }

    public function publishTimetable($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $publish = Timetable::find(decrypt($id));
        $publish->publish_status = 'Y';
        $publish->save();
        auditTrail('Publish','Timetable Management','Timetable',$publish->timetables_id,$publish->name,Auth::user()->users_id);
        $timetables = Timetable::all();
        $academicsessions = AcademicSession::all();
        $campuses = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();
        $facultys = Zone::orderBy('code','ASC')->get();
        $model = Models::where('sub_components','timetable')->first();
        $timetables_detail = TimetableDetail::select('timetables_id')->get();
        session(['successStatus' => 'Successfully publish timetable']);
        return view('timetable.viewtimetable',compact('timetables','academicsessions','model', 'campuses', 'facultys', 'timetables_detail','userrole'));
    }

    public function unpublishTimetable($id){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $publish = Timetable::find(decrypt($id));
        $displayWasOn = $publish->isdisplay === 'Y';
        $publish->publish_status = 'N';
        $publish->isdisplay = 'N';
        $publish->save();
        auditTrail('Unpublish','Timetable Management','Timetable',$publish->timetables_id,$publish->name,Auth::user()->users_id);
        if ($displayWasOn) {
            auditTrail('Disable iClass Display','Timetable Management','Timetable',$publish->timetables_id,$publish->name,Auth::user()->users_id);
        }
        $timetables = Timetable::all();
        $academicsessions = AcademicSession::all();
        $campuses = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();
        $facultys = Zone::orderBy('code','ASC')->get();
        $model = Models::where('sub_components','timetable')->first();
        $timetables_detail = TimetableDetail::select('timetables_id')->get();
        session(['successStatus' => 'Successfully unpublish timetable']);
        return view('timetable.viewtimetable',compact('timetables','academicsessions','model', 'campuses', 'facultys', 'timetables_detail','userrole'));
    }

    public function updateSpace(Request $request){
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $id = $request->id;
        $status = $request->status;

        if ($status=="Y"){
            $ts = new TimetableSpace;
            $ts->timetables_id = $request->timetableID;
            $ts->room_id = $request->id;
            $ts->save();
        } else {
            $ts = TimetableSpace::where('timetables_id', $request->timetableID)->where('room_id',$request->id);
            $ts->delete();
        }
        return response()->json(array('success' => true));
    }

    public function updateDisplayStatus(Request $request)
    {
        set_time_limit(0);
        ini_set('memory_limit', '2048M');
		ini_set('max_execution_time', 1800);
        $Display = Timetable::find(decrypt($request->id));
        $previousStatus = $Display->isdisplay;

        $Display->isdisplay = $request->status;

        try {
                $Display->save();
                if ($previousStatus !== $Display->isdisplay) {
                    $action = $Display->isdisplay == 'Y' ? 'Enable iClass Display' : 'Disable iClass Display';
                    auditTrail($action,'Timetable Management','Timetable',$Display->timetables_id,$Display->name,Auth::user()->users_id);
                }
                //session(['successStatus' => 'Successfully update status class']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
        $Display->save();
    }
}
