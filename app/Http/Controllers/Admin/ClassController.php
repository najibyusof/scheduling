<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Model\Class_;
use App\Model\Subject;
use App\Model\SubjectLecturer;
use App\User;
use App\Model\LecturerWeek;
use App\Model\ClassLecturer;
use App\Model\TeachingLearning;
use App\Model\AcademicSession;
use App\Model\studyMode;
use App\Model\Suitability;
use App\Model\ClassRoomSuitabilities;
use App\Model\Group;
use App\Model\ClassStudentGroup;
use App\Model\Zone;
use App\Model\ZoneCampus;
use App\Model\Campus;
use App\Model\UserRole;
use App\Model\SubjectActivity;
use App\Model\ClassesConstraints;
use App\Model\TimeSlot;
use App\Model\Slot;
use App\Model\Room;
use App\Model\Building;
use App\Model\Level;
use App\Model\CalendarDay;
use App\Model\TimetableCourse;

use Auth;

class ClassController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(Auth::user()->rolesession->id == 1){
            $campuses = Campus::orderBy('code')->get();
        } else {
            $campuses = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
        }

        $timeslot = Timeslot::where('campus_id',Auth::user()->campussession->id)->first();

        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();

        if($userrole->department_id){
            $facultys = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $facultys = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
        $academicsession = AcademicSession::all();
        $subjects = Subject::all();
        $teachinglearnings = TeachingLearning::all();

        $model = 'class';
        return view('class.viewClass',compact('model','campuses','facultys','academicsession','subjects','teachinglearnings','userrole','timeslot'));
    }

    public function listClass(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $db = Class_::select('id','classes_code','classes_name','academicsession_id','campus_id','faculty_id','subject_id','study_mode_id','teaching_learning_id','isActive')
        ->with(['campus'=>function($query){
            $query->select('id','code','name');
        }])->with(['faculty'=>function($query){
            $query->select('id','code','name');
        },'subject'=>function($query){
            $query->select('id','subject_code','subject_name');
        },'studymode'=>function($query){
            $query->select('id','study_mode_name');
        },'teachinglearning'=>function($query){
            $query->select('id','name');
        },'academicsessions'=>function($query){
            $query->select('id','academic_session_name');
        }])
        //Manual Search
        ->when($request->campus, function ($query) use ($request){
            return $query->where('campus_id', $request->campus);
        })->when($request->faculty, function ($query) use ($request){
            return $query->where('faculty_id', $request->faculty);
        })->when($request->code, function ($query) use ($request){
            return $query->where('classes_code', 'LIKE', '%'.$request->code.'%');
        })->when($request->name, function ($query) use ($request){
            return $query->where('classes_name', 'LIKE', '%'.$request->name.'%');
        })->when($request->subject, function ($query) use ($request) {
            return $query->whereHas('subject', function ($que) use ($request) {
                return $que->where('subject_code', 'LIKE', "%" . $request->subject . "%")->orWhere('subject_name', 'LIKE', "%" .
                $request->subject . "%");
        });
        })->when($request->teachinglearning, function ($query) use ($request){
            return $query->where('teaching_learning_id', $request->teachinglearning);
        })->when($request->academicsession, function ($query) use ($request){
            return $query->where('academicsession_id', $request->academicsession);
        });

        //Datatable Search
        $db->when($searchValue, function($query) use ($searchValue){
            return $query->WhereHas('faculty', function ($que) use ($searchValue) {
                return $que->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
            })
            ->orWhere('classes_code', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('classes_name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('classes_description', 'LIKE', "%" . $searchValue . "%");
        });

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
        $subjects = Subject::where('isActive','Y')->orderBy('subject_code')->get();
        $teachinglearnings = TeachingLearning::where('isActive','Y')->get();
        $academicsessions = AcademicSession::where('isActive','Y')->get();
        $modes = studyMode::where('isActive','Y')->orderBy('study_mode_code','ASC')->get();
        $roomsuitabilities = Suitability::where('isActive','Y')->get();
        $groups = Group::where('isActive','Y')->get();

        switch (Auth::user()->rolesession->id){
            case 1:
                $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                break;
            case 2:
                $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                break;
            default:
                $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
                if($userrole->department_id) {
                    $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                    $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->where('id',$userrole->department_id)->orderBy('code')->get();
                } else {
                    $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                    $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                }
                break;
        }

        $model = 'class';
        return view('class.createClass',compact('subjects','teachinglearnings','academicsessions','modes','roomsuitabilities','campuses','faculties','groups','model'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validationRule = [
            'code' => 'required|unique:classes,classes_code',
            'name' => 'required|unique:classes,classes_name',
            'subject' => 'required',
            'studymode' => 'required',
            'teachinglearning' => 'required',
            'capacity' => 'required',
            'frequency' => 'required',
            'academicsession' => 'required',
            'suitablerooms' => 'required',
            'campus' => 'required',
            'group' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'name.unique' => 'Name already exist',
            'subject.required' => 'Field subject is required',
            'studymode.required' => 'Field study mode is required',
            'teachinglearning.required' => 'Field teaching & learning type is required',
            'capacity.required' => 'Field capacity is required',
            'frequency.required' => 'Field frequency is required',
            'academicsession.required' => 'Field academic session is required',
            'suitablerooms.required' => 'At least one suitable room is required',
            'campus.required' => 'Field campus is required',
            'group.required' => 'At least 1 student group is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = Class_::where('subject_id', $request->subject)
        ->where('academicsession_id', $request->academicsession)
        ->where('faculty_id', $request->faculty)
        ->where('teaching_learning_id', $request->teachinglearning)
        ->where('campus_id', $request->campus)
        ->where('study_mode_id', $request->study_mode)
        ->where('classes_code', $request->code)
        ->where('classes_name', $request->name)
        ->first();

        if($duplicateChecker){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Class already existed.'],
            ), 422);
        }

        $class = new Class_;
        $class->subject_id = $request->subject;
        $class->study_mode_id = $request->studymode;
        $class->classes_code = $request->code;
        $class->classes_name = $request->name;
        $class->classes_description = $request->description?$request->description:'';
        $class->teaching_learning_id = $request->teachinglearning;
        $class->capacity = $request->capacity;
        $class->frequency = $request->frequency;
        $class->academicsession_id = $request->academicsession;
        $class->faculty_id = $request->faculty;
        $class->campus_id = $request->campus;
        $class->save();


        foreach($request->suitablerooms as $room){
            $class_room = new ClassRoomSuitabilities;
            $class_room->classes_id = $class->id;
            $class_room->suitabilities_id = $room;
            $class_room->save();
        }

        foreach($request->group as $group){
            $csg = new ClassStudentGroup();
            $csg->class_id = $class->id;
            $csg->group_id = $group;
            $csg->save();
        }

        $timeslot = TimeSlot::select('id')->where('campus_id',$class->campus_id)->where('study_mode_id',$class->study_mode_id)->first();
        $llc = ClassLecturer::where('classes_id',$class->id)->inRandomOrder()->first();

        for ($a=0;$a<$class->frequency;$a++){
            $cc = new ClassesConstraints;
            $cc->class_id = $class->id;
            $cc->save();
        }

        auditTrail('Create','Timetable Management','Class',$class->id, $class->classes_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create class. Please proceed with assigning lecturer and constraint settings.']);
        return response()->json(array('success' => true,'data' => $class->encrypt_id));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $classes = Class_::find(decrypt($id));
        $subjects = Subject::where('isActive','Y')->orderBy('subject_code')->get();
        $sa = SubjectActivity::select('activity_id')->where('subject_id',$classes->subject_id)->where('study_mode_id',$classes->study_mode_id)->get();
        $teachinglearnings = TeachingLearning::whereIn('id',$sa)->where('isActive','Y')->get();
        $academicsessions = AcademicSession::where('isActive','Y')->get();
        $modes = studyMode::where('isActive','Y')->orderBy('study_mode_code','ASC')->get();
        $roomsuitabilityselected = ClassRoomSuitabilities::where('classes_id', $classes->id)->select('suitabilities_id')->get();
        $roomsuitabilities = Suitability::all();
        $groupselected = ClassStudentGroup::where('class_id',$classes->id)->select('group_id')->get();
        $groups = Group::select('id','group_name','capacity')
        ->when($classes->subject_id, function($query) use ($classes){
            return $query->where('subject_id',$classes->subject_id)->where('isActive','=','Y');
        })->when($classes->campus_id, function($query) use ($classes){
            return $query->where('campus_id',$classes->campus_id);
        })->when($classes->faculty_id, function($query) use ($classes){
            return $query->where('faculty_id',$classes->faculty_id);
        })->get();
        $classconstraints = ClassesConstraints::where('class_id', $classes->id)->orderBy('id','Desc')->get();
        $rooms = Room::all();
        $timeslot = Timeslot::where('campus_id',$classes->campus_id)->where('study_mode_id',$classes->study_mode_id)->select('id')->first();
        $slots = Slot::where('time_slot_id','=', $timeslot->id)->orderBy('id', 'ASC')->get();
        $cdays = CalendarDay::all();

        switch (Auth::user()->rolesession->id){
            case 1:
                $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                break;
            case 2:
                $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                break;
            default:
                $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
                if($userrole->department_id) {
                    $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                    $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->where('id',$userrole->department_id)->orderBy('code')->get();
                } else {
                    $campuses = Campus::select('id','code','name','isActive')->where('isActive','Y')->where('id',Auth::user()->campussession->id)->orderBy('code')->get();
                    $faculties = Zone::select('id','code','name','isActive')->where('isActive','Y')->orderBy('code')->get();
                }
                break;
        }
        $model = 'class';
        return view('class.editClass',compact('classes','subjects','teachinglearnings','academicsessions','modes','class_rooms','roomsuitabilities','roomsuitabilityselected','groupselected','groups','faculties','campuses','model', 'classconstraints', 'rooms', 'slots', 'cdays'));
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
            'code' => 'required',
            'name' => 'required',
            'subject' => 'required',
            'studymode' => 'required',
            'teachinglearning' => 'required',
            'capacity' => 'required',
            'frequency' => 'required',
            'academicsession' => 'required',
            'suitablerooms' => 'required',
            'campus' => 'required',
            'group' => 'required',

        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'name.unique' => 'Name already exist',
            'subject.required' => 'Field subject is required',
            'studymode.required' => 'Field study mode is required',
            'teachinglearning.required' => 'Field teaching & learning type is required',
            'capacity.required' => 'Field capacity is required',
            'frequency.required' => 'Field frequency is required',
            'academicsession.required' => 'Field academic session is required',
            'suitablerooms.required' => 'At least one suitable room is required',
            'campus.required' => 'Field campus is required',
            'group.required' => 'At least 1 student group is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicate = Class_::where('subject_id', $request->subject)
        ->where('academicsession_id', $request->academicsession)
        ->where('faculty_id', $request->faculty)
        ->where('teaching_learning_id', $request->teachinglearning)
        ->where('campus_id', $request->campus)
        ->where('study_mode_id', $request->study_mode)
        ->where('classes_code', $request->code)
        ->where('classes_name', $request->name)
        ->first();

        if($duplicate) {
            if($duplicate->id != decrypt($id)) {
                $validationRule = ['code'=>'unique:classes,classes_code'];
                $validationMessage = ['code.unique'=>'Class code already exists.'];
                $this->validate($request, $validationRule, $validationMessage);
            }
        }
        $class = Class_::find(decrypt($id));;

        $norecreate = false;
        if($class->teaching_learning_id != $request->teachinglearning || $class->frequency != $request->frequency || $class->subject_id != $request->subject || $class->study_mode_id != $request->studymode){
            $norecreate = true;
        }

        $class->subject_id = $request->subject;
        $class->study_mode_id = $request->studymode;
        $class->classes_code = $request->code;
        $class->classes_name = $request->name;
        $class->classes_description = $request->description?$request->description:'';
        $class->teaching_learning_id = $request->teachinglearning;
        $class->capacity = $request->capacity;
        $class->frequency = $request->frequency;
        $class->academicsession_id = $request->academicsession;
        $class->faculty_id = $request->faculty;
        $class->campus_id = $request->campus;
        $class->save();

        ClassRoomSuitabilities::where('classes_id',$class->id)->delete();
        foreach($request->suitablerooms as $room){
            $class_room = new ClassRoomSuitabilities;
            $class_room->classes_id = $class->id;
            $class_room->suitabilities_id = $room;
            $class_room->save();
        }

        ClassStudentGroup::where('class_id',$class->id)->delete();
        foreach($request->group as $group){
            $csg = new ClassStudentGroup();
            $csg->class_id = $class->id;
            $csg->group_id = $group;
            $csg->save();
        }

        $timeslot = TimeSlot::select('id')->where('campus_id',$class->campus_id)->where('study_mode_id',$class->study_mode_id)->first();
        $llc = ClassLecturer::where('classes_id',$class->id)->inRandomOrder()->first();

        if($norecreate){
            ClassesConstraints::where('class_id',$class->id)->delete();
            for ($a=0;$a<$class->frequency;$a++){
                $cc = new ClassesConstraints;
                $cc->class_id = $class->id;
                $cc->save();
            }
        }

        auditTrail('Edit','Timetable Management','Class',$class->id, $class->classes_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update class']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
        try {
            $chkTT = TimetableCourse::where('group_id',decrypt($request->id))->get();
            if(sizeof($chkTT)>0){
                return response()->json(array('success' => false, 'message' => 'Cannot remove this data because this data have been used in timetable generation'));
            }
            $class = Class_::find(decrypt($request->id));
            $cl = ClassLecturer::where('classes_id',decrypt($request->id));
            $cl->delete();
            $cr = ClassRoomSuitabilities::where('classes_id',decrypt($request->id));
            $cr->delete();
            $csg = ClassStudentGroup::where('class_id',decrypt($request->id));
            $csg->delete();
            $cc= ClassesConstraints::where('class_id',decrypt($request->id));
            $cc->delete();
            auditTrail('Delete','Timetable Management','Class',$class->id, $class->classes_name,Auth::user()->users_id);
            $class->delete();
            session(['successStatus' => 'Successfully remove class']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function deletebulk(Request $request){
        $class = $request->id;
        $arrClass = explode(",",$class);

        try{
            for($r=0;$r<count($arrClass);$r++){
                $chkTT = TimetableCourse::where('group_id',$arrClass[$r])->get();
                if(sizeof($chkTT)>0){
                    return response()->json(array('success' => false, 'message' => 'Cannot remove this data because this data have been used in timetable generation'));
                }
                $class = Class_::find($arrClass[$r]);
                $cl = ClassLecturer::where('classes_id',$arrClass[$r]);
                $cl->delete();
                $cr = ClassRoomSuitabilities::where('classes_id',$arrClass[$r]);
                $cr->delete();
                $csg = ClassStudentGroup::where('class_id',$arrClass[$r]);
                $csg->delete();
                $cc= ClassesConstraints::where('class_id',$arrClass[$r]);
                $cc->delete();
                auditTrail('Delete','Timetable Management','Class',$arrClass[$r], $class->classes_name,Auth::user()->users_id);
                $class->delete();
            }

            return response()->json(array(
                'success' => true,
                'message' => 'Successfully remove class'
            ));
        } catch (Exception $e) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error '. $e->getMessage(),
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function listLecturer(Request $request)
    {
        $data = ClassLecturer::with('lecturer','startlecturerweek','endlecturerweek')
            ->when($request->get('id'), function ($query) use ($request) {
                return $query->where('classes_id','=',decrypt($request->get('id')));
            });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = ClassLecturer::count();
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

    public function addLecturer($id)
    {
        $class = Class_::find(decrypt($id));
        $lecturerclass = ClassLecturer::where('classes_id',decrypt($id));
        if (empty($lecturerclass)){
            $subjectlecturers = SubjectLecturer::where('subject_id',$class->subject_id)->where('class_activity_id',$class->teachinglearning->activity->id)->get();
        } else {
            $lc = $lecturerclass->pluck('users_id');
            $subjectlecturers = SubjectLecturer::where('subject_id',$class->subject_id)->where('class_activity_id',$class->teachinglearning->activity->id)->whereNotIn('lecturer_id',$lc)->get();
        }

        $lecturers = [];
        foreach($subjectlecturers as $subjectlecturer) {
            $user = User::select('users_id','name','username')->where('users_id',$subjectlecturer->lecturer_id)->first();
            if($user) {
                if($user->hasRole('Lecturer')){
                    array_push($lecturers,$user);
                }
            }
        }
        $lecturers = collect($lecturers);
        $weeks = LecturerWeek::where('academic_session_id',$class->academicsession_id)->get();

        return \View::make('class.addeditlecturermodal',compact('lecturers','class','weeks'))->render();
    }

    public function editLecturer($id)
    {
        $lecturerclass = ClassLecturer::find($id);
        $class = Class_::find($lecturerclass->classes_id);
        $subjectlecturers = SubjectLecturer::where('subject_id',$class->subject_id)->where('class_activity_id',$class->teachinglearning->activity->id)->get();

        $lecturers = [];
        foreach($subjectlecturers as $subjectlecturer) {
            $user = User::where('users_id',$subjectlecturer->lecturer_id)->first();
            if($user) {
                if($user->hasRole('Lecturer')){
                    array_push($lecturers,$user);
                }
            }
        }
        array_push($lecturers,$lecturerclass->lecturer);

        $lecturers = collect($lecturers);
        $weeks = LecturerWeek::where('academic_session_id',$class->academicsession_id)->get();

        return \View::make('class.addeditlecturermodal',compact('lecturers','class','weeks','lecturerclass'))->render();
    }

    public function storeLecturer(Request $request)
    {
        $classlecturers = ClassLecturer::where('classes_id',decrypt($request->class_id))->get();
        $totalweightage = 0;
        foreach($classlecturers as $classlecturer) {
            $totalweightage += $classlecturer->weightage;
        }
        $maxweightage = (100 - $totalweightage);

        if($request->get('type') == 'edit') {
            $lecturer = ClassLecturer::find(decrypt($request->id));
            $maxweightage = $maxweightage + $lecturer->weightage;
        } else {
            $lecturer = new ClassLecturer();
        }

        $validationRule = [
            'lecturer' => 'required',
            'startweek' => 'required',
            'endweek' => 'required',
            'weightage' => 'required|numeric|min:0|max:'.$maxweightage,
        ];

        $validationMessage = [
            'lecturer.required' => 'Field Lecturer is required',
            'startweek.required' => 'Field Start Week is required',
            'endweek.required' => 'Field End Week is required',
            'weightage.required' => 'Field Weightage is required',
            'weightage.numeric' => 'Field Weightage only accept numeric value',
            'weightage.min' => 'Total Minimum Weightage is 0.0',
            'weightage.max' => 'Total Maximum Weightage for all lecturer is 100%',
        ];

        $this->validate($request, $validationRule, $validationMessage);


        $lecturer->classes_id = decrypt($request->class_id);
        $lecturer->users_id = $request->lecturer;
        $lecturer->start_week = $request->startweek;
        $lecturer->end_week = $request->endweek;
        $lecturer->weightage = $request->weightage;

        try {
            $lecturer->save();
            $chks = TimetableCourse::where('group_id',decrypt($request->class_id))->get();
            if(!empty($chks)){
                foreach($chks as $chk){
                    $tc = TimetableCourse::find($chk->id);
                    $tc->lecturer_id = $request->lecturer;
                    $tc->save();
                }
            }
            session(['successStatus' => 'Successfully save lecture']);
            return response()->json(array(
                'success' => true,
                'message' => 'Successfully save lecture'
            ));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to save.'],
            ), 422);
        }
    }

    public function deleteLecturer(Request $request)
    {
        $lecturer = ClassLecturer::find($request->id);
        $chkTT = TimetableCourse::where('group_id',$lecturer->classes_id)->where('lecturer_id',$lecturer->users_id)->get();
        if (sizeof($chkTT)>0){
            return response()->json(array(
                'success' => false,
                'message' => 'Cannot remove this lecturer because this data has been used in timetable generation '.$lecturer->users_id
            ));
        }
        try {
            $lecturer->delete();
            session(['successStatus' => 'Successfully remove class']);
            return response()->json(array(
                'success' => true,
                'message' => 'Successfully remove lecture'
            ));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function updateStatus(Request $request)
    {
        $class = Class_::find(decrypt($request->id));

        $class->isActive = $request->status;

        try {
                $class->save();
                //session(['successStatus' => 'Successfully update status class']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
        $class->save();
    }

    public function searchAddClassModal($id){
        $subjects = Subject::find($id);
        $lecturers = SubjectLecturer::where('subject_id','=',$subjects->id)->get();
        $teachings = TeachingLearning::all();
        $academicsessions = AcademicSession::all();

        return \View::make('class.addClassModal',compact('subjects','lecturers','teachings','academicsessions'))->render();

    }

    public function searchEditClassModal($id){
        $classess = Class_::find($id);
        $lecturers = SubjectLecturer::where('subject_id','=',$classess->subject_id)->get();
        $teachings = TeachingLearning::all();
        $academicsessions = AcademicSession::all();

        return \View::make('class.editClassModal',compact('classess','lecturers','teachings','academicsessions'))->render();

    }

    public function viewClass(Request $request){
        $data = Class_::with('subject','teachinglearning.activity','academicsessions','lecturer')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('subject_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = Class_::count();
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

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateClassModal(Request $request)
    {
        $validationRule = [
            'code' => 'required|unique:classes,classes_code,'.decrypt($request->id),
            'name' => 'required',
            'description' => 'required',
            'subject' => 'required',
            'teachinglearning' => 'required',
            'capacity' => 'required',
            'frequency' => 'required',
            'academicsession' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'subject.required' => 'Field subject is required',
            'teachinglearning.required' => 'Field teaching & learning type is required',
            'capacity.required' => 'Field capacity is required',
            'frequency.required' => 'Field frequency is required',
            'academicsession.required' => 'Field academic session is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $class = Class_::find(decrypt($request->id));;
        $class->subject_id = $request->subject;
        $class->classes_code = $request->code;
        $class->classes_name = $request->name;
        $class->classes_description = $request->description;
        $class->teaching_learning_id = $request->teachinglearning;
        $class->capacity = $request->capacity;
        $class->frequency = $request->frequency;
        $class->academicsession_id = $request->academicsession;
        $class->save();

        session(['successStatus' => 'Successfully update class']);
        return response()->json(array(
                'success' => true,
                'message' => 'Successfully update class'
            ));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteClassModal($id)
    {
        $class = Class_::find($id);
        try {
            $spid = $class->subject_id;
            $class->delete();
            session(['successStatus' => 'Successfully remove lecturer']);

            return redirect('/admin/subject/edit/'.encrypt($spid))->with('successStatus', 'Successfully remove class');

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function storeGroup(Request $request){
        if ($request->status==1){
            $csg = new ClassStudentGroup();
            $csg->class_id = $request->class;
            $csg->group_id = $request->group;
            $csg->save();
        } else {
            $csg = ClassStudentGroup::where('class_id','=',$request->class)->where('group_id','=',$request->group);
            $csg->delete();
        }

        return response()->json(array(
                'success' => true,
                'message' => 'Successfully update class student group'
            ));
    }

    public function autocreate(){
        $subjects = Subject::where('isActive','Y')->orderBy('subject_code')->get();
        $teachinglearnings = TeachingLearning::where('isActive','Y')->get();
        $academicsessions = AcademicSession::where('isActive','Y')->get();
        $roomsuitabilities = Suitability::where('isActive','Y')->get();
        $modes = studyMode::where('isActive','Y')->get();

        return \View::make('class.addAutoClassModal',compact('subjects','teachinglearnings','modes','academicsessions','roomsuitabilities'))->render();
    }

    public function storeAuto(Request $request){
        $validationRule = [
            'subjectm' => 'required',
            'teachinglearning1' => 'required',
            'academicsession_m' => 'required',
            'studymode' => 'required',
            'suitablerooms' => 'required',
        ];

        $validationMessage = [
            'studymode.required' => 'Field study mode is required',
            'subjectm.required' => 'Field subject is required',
            'teachinglearning1.required' => 'Field teaching & learning type is required',
            'academicsession_m.required' => 'Field academic session is required',
            'suitablerooms.required' => 'Field room suitability is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $ul = UserRole::where('users_id',Auth::user()->users_id)->where('role_id',Auth::user()->rolesession->id)->where('campus_id',Auth::user()->campussession->id)->first();
        if (is_null($ul->department_id)){
            $groups = Group::where('subject_id',$request->subjectm)->where('campus_id',Auth::user()->campussession->id)->where('isActive','Y')->get();
        } else {
            $groups = Group::where('subject_id',$request->subjectm)->where('campus_id',Auth::user()->campussession->id)->where('faculty_id',$ul->department_id)->where('isActive','Y')->get();
        }

        $tb='';
        foreach($groups as $group){
            $freq = SubjectActivity::select('frequency')->where('subject_id',$request->subjectm)->where('study_mode_id',$request->studymode)->where('activity_id',$request->teachinglearning1)->first();
            $class = new Class_;
            $class->subject_id = $request->subjectm;
            $class->study_mode_id = $request->studymode;
            $class->classes_code = $group->group_name;
            $class->classes_name = $group->group_name;
            $class->classes_description = '-';
            $class->teaching_learning_id = $request->teachinglearning1;
            $class->capacity = $group->capacity;
            $class->frequency = $freq->frequency;
            $class->academicsession_id = $request->academicsession_m;
            $class->faculty_id = $group->faculty_id;
            $class->campus_id = $group->campus_id;
            $class->save();

            $activityType = TeachingLearning::where('id',$request->teachinglearning1)->select('class_activity_id')->first();

            // $class_room = new ClassRoomSuitabilities;
            // $class_room->classes_id = $class->id;
            // $class_room->suitabilities_id = $class->teachinglearning->activity->id;
            // $class_room->save();

            foreach($request->suitablerooms as $room){
                $class_room = new ClassRoomSuitabilities;
                $class_room->classes_id = $class->id;
                $class_room->suitabilities_id = $room;
                $class_room->save();
            }

            $csg = new ClassStudentGroup();
            $csg->class_id = $class->id;
            $csg->group_id = $group->id;
            $csg->save();

            // $timeslot = TimeSlot::select('id')->where('campus_id',$class->campus_id)->where('study_mode_id',$class->study_mode_id)->first();
            // $llc = ClassLecturer::where('classes_id',$class->id)->inRandomOrder()->first();
            $lectureCampus = UserRole::where('role_id',5)->where('campus_id',$group->campus_id)->select('users_id');
            if ($group->faculty_id!=null){
                $lectureCampus = $lectureCampus->where('department_id',$group->faculty_id);
            }
            $lectureCampus = $lectureCampus->get();

            for ($a=0;$a<$class->frequency;$a++){
                $cc = new ClassesConstraints;
                $cc->class_id = $class->id;
                $cc->save();
            }

            $week1 = LecturerWeek::where('academic_session_id',$request->academicsession_m)->orderBy('id','ASC')->first();
            $week2 = LecturerWeek::where('academic_session_id',$request->academicsession_m)->orderBy('id','DESC')->first();
            $grp = Group::where('group_name',$group->group_name)->select('id')->get();
            $ct = ClassStudentGroup::whereIn('group_id',$grp->pluck('id'))->select('class_id')->get();

            $classCreated = 0;
            if ($ct->isNotEmpty()){
                $lt = ClassLecturer::whereIn('classes_id',$ct->pluck('class_id'))->get();
                if ($lt->isNotEmpty()){
                    $st = SubjectLecturer::where('subject_id',$request->subjectm)
                    ->where('class_activity_id',$activityType->class_activity_id)
                    ->whereIn('lecturer_id',$lectureCampus->pluck('users_id'))
                    ->whereIn('lecturer_id',$lt->pluck('users_id'))->get();
                    
                    if ($st->isNotEmpty()){
                        $cl = new ClassLecturer;
                        $cl->classes_id = $class->id;
                        $cl->users_id = $st[0]->lecturer_id;
                        $cl->start_week = $week1->id;
                        $cl->end_week = $week2->id;
                        $cl->weightage = 1;
                        $cl->save();
                        $classCreated = 1;
                    }                
                }
            }

            if($classCreated==0){
                $sl = SubjectLecturer::where('subject_id',$request->subjectm)->whereIn('lecturer_id',$lectureCampus->pluck('users_id'))->inRandomOrder()->first();
                if (!is_null($sl)){
                    if ($sl->count()>0 && $week1->count()>0 && $week2->count()>0){
                        if ($sl->count()>1){
                            $tsl = ClassLecturer::where('classes_id',$class->id)->select('users_id')->get();
                            if ($tsl->count()>0){
                                $sl = SubjectLecturer::where('subject_id',$request->subjectm)->where('class_activity_id',$activityType)->whereIn('lecturer_id',$lectureCampus->pluck('users_id'))->whereNotIn('lecturer_id',$tsl)->inRandomOrder()->first();
                                if ($sl->count()==0){
                                    $sl = SubjectLecturer::where('subject_id',$request->subjectm)->whereIn('lecturer_id',$lectureCampus->pluck('users_id'))->where('class_activity_id',$activityType)->inRandomOrder()->first();
                                }
                            }
                        }
                        $cl = new ClassLecturer;
                        $cl->classes_id = $class->id;
                        $cl->users_id = $sl->lecturer_id;
                        $cl->start_week = $week1->id;
                        $cl->end_week = $week2->id;
                        $cl->weightage = 1;
                        $cl->save();
                    }
                }
            }
        }

        return response()->json(array(
            'success' => true,
            'message' => 'Successfully create classes.',
            'group' => sizeof($groups),
            'troubleshoot'=>$tb
        ));
    }

    public function addSpaceModal($id){
        $cc = ClassesConstraints::find($id);
        $classes = Class_::find($cc->class_id);
        $suitability = ClassRoomSuitabilities::where('classes_id',$cc->class_id)->select('suitabilities_id')->get();
        $tree = $this->getSpaceInfo($cc->prefer_room,$suitability,$classes->capacity,$classes->campus_id);

        return view('class.addspacemodal',compact('tree','cc'));
    }

    public function getSpaceInfo($selected,$suitability,$capacity,$campusID){
        $obuildings = Building::where('isActive','=','Y')->where('campus_id',$campusID);
        $olevels = Level::where('isActive','=','Y')->whereIn('building_id',$obuildings->pluck('id'))->get();
        $rooms = Room::join('room_suitabilities','room.id','room_id')->join('building','room.building_id','building.id')->where('room_suitabilities.capacity','>=',$capacity)->whereIn('room_suitabilities.suitability_id',$suitability)->where('room.isActive','=','Y')->whereIn('level_id',$olevels->pluck('id'))->select('room.id', 'room.code', 'room.name', 'room.level_id','room.building_id')->get();        
        $tree = '<ul id="tree1">';
        $arr = explode(',',$selected);
        $buildings = Building::where('isActive','=','Y')->whereIn('id',$rooms->pluck('building_id'))->get();
        $levels = Level::where('isActive','=','Y')->whereIn('id',$rooms->pluck('level_id'))->get();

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

    public function preferroom(Request $request){
        $room = ClassesConstraints::find(decrypt($request->id));
        $room->prefer_room = $request->roomlist;
        $room->save();

        $ttc = ClassesConstraints::where('class_id',$request->classID)->get();
        return response()->json($ttc);
    }

    public function preferStart(Request $request){
        $dc = ClassesConstraints::find($request->id);
        $dc->prefer_start_time = $request->start!='-'? $request->start:null;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function preferEnd(Request $request){
        $dc = ClassesConstraints::find($request->id);
        $dc->prefer_end_time = $request->end!='-'? $request->end:null;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function preferDay(Request $request){
        $dc = ClassesConstraints::find($request->id);
        $dc->prefer_day = $request->sday!=''? $request->sday:null;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function sameday(Request $request){
        $dc = ClassesConstraints::find($request->id);
        $dc->same_day = $request->sameday;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function blockslot(Request $request){
        $dc = ClassesConstraints::find($request->id);
        $dc->block_slot = $request->blockslot;
        $dc->save();

        return response()->json(array('success' => true));
    }

    public function setpriority(Request $request){
        $pri = ClassesConstraints::find($request->id);
        $pri->priority = $request->spriority!='-'? $request->spriority:null;
        $pri->save();

        return response()->json(array('success' => true));
    }
}
