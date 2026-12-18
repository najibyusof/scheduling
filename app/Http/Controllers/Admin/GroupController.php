<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use App\Model\Group;
use App\Model\GroupProgram;
use App\Model\Subject;
use App\Model\Program;
use App\Model\StudyMode;
use App\Model\Campus;
use App\Model\StudentGroupStatus;
use App\Model\Zone;
use App\Model\UserRole;
use App\Models;
use Auth;

class GroupController extends Controller
{
    public function view(Request $request)
    {
        $programs = Program::all();
        $model = 'group';
        $roles = UserRole::all();
        $role = Role::all();
        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campuses = Campus::orderBy('code')->get();
        } else {
            $campuses = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
        }
        if($userrole->department_id){
            $facultys = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $facultys = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
        $subjects = Subject::all();

        return view('group.viewGroup',compact('programs','facultys','campuses','subjects','model','roles','role','userrole'));
    }

    public function listGroup(Request $request)
    {
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $groups = Group::with('subject','campus','faculty','studymode');
        } else {
            $curruserrole = UserRole::where('users_id', Auth::user()->users_id)->where('role_id', Auth::user()->rolesession->id)->where('campus_id', Auth::user()->campussession->id)->first();
            if($curruserrole->department_id) {
                $groups = Group::with('subject','campus','faculty','studymode')->where('campus_id', Auth::user()->campussession->id)->where('faculty_id',$curruserrole->department_id);
            } else {
                $groups = Group::with('subject','campus','faculty','studymode')->where('campus_id', Auth::user()->campussession->id);
            }
        }

        // Datatables Search
        $groups->when($searchValue, function($query) use ($searchValue){
            return $query->whereHas('subject', function ($que) use ($searchValue) {
                return $que->where('subject_name', 'LIKE', "%" . $searchValue . "%")->orWhere('subject_code', 'LIKE', "%" . $searchValue . "%");
            })->orWhereHas('campus', function ($que) use ($searchValue) {
                return $que->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
            })->orWhereHas('faculty', function ($que) use ($searchValue) {
                return $que->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
            })->orWhere('group_name', 'LIKE', "%" . $searchValue . "%")->orWhere('group_description', 'LIKE', "%" . $searchValue . "%");
        });

        // Manual Search
        $groups->when($request->campus, function($query) use ($request){
            return $query->where('campus_id', $request->campus);
        })->when($request->faculty, function($query) use ($request){
            return $query->where('faculty_id', $request->faculty);
        })->when($request->name, function ($query) use ($request) {
            return $query->where('group_name','LIKE', '%'.$request->name.'%');
        })->when($request->description, function ($query) use ($request) {
            return $query->where('group_description','LIKE', '%'.$request->description.'%');
        })->when($request->status, function ($query) use ($request) {
            return $query->where('isActive', $request->status);
        })->when($request->subject, function ($query) use ($request) {
            return $query->whereHas('subject', function ($que) use ($request) {
                return $que->where('subject_code', 'LIKE', "%" . $request->subject . "%")->orWhere('subject_name', 'LIKE', "%" . $request->subject . "%");
        })->get();
        });

        // Ordering
        $columns = array(
            0 =>'subject_code',
            1 =>'group_name',
            2 =>'code',
            3=> 'code',
            4=> 'study_mode_name',
            5=> 'capacity',
            6=> 'isActive',
        );
        $columnsIndex = $request->input('order.0.column');
        $column = $columns[$columnsIndex];
        $groups->when($columnsIndex == 0, function($query) use ($column,$columnSortOrder){
            return $query->whereHas('subject', function ($que) use ($column,$columnSortOrder) {
                return $que->orderBy($column,$columnSortOrder);
            });
        })->when($columnsIndex == 2, function($query) use ($column,$columnSortOrder){
            return $query->whereHas('campus', function ($que) use ($column,$columnSortOrder) {
                return $que->orderBy($column,$columnSortOrder);
            });
        })->when($columnsIndex == 3, function($query) use ($column,$columnSortOrder){
            return $query->whereHas('faculty', function ($que) use ($column,$columnSortOrder) {
                return $que->orderBy($column,$columnSortOrder);
            });
        })->when($columnsIndex == 4, function ($query) use ($column,$columnSortOrder) {
            return $query->whereHas('studymode', function ($que) use ($column,$columnSortOrder) {
                return $que->orderBy($column,$columnSortOrder);
            });
        })->when($columnsIndex == 1 || $columnsIndex == 5 || $columnsIndex == 6 , function ($query) use ($column,$columnSortOrder) {
            return $query->orderBy($column,$columnSortOrder);
        });


        $total = $groups->count();
        $data = $groups->offset($request->start)->limit($request->length)->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function create()
    {
        $groups = Group::all();
        $programs = Program::select('id','program_code','program_name','program_description')->where('isActive','=','Y')->orderBy('program_code')->get();
        $modes = StudyMode::select('id','study_mode_code','study_mode_name')->where('isActive','=','Y')->orderBy('study_mode_code')->get();
        $groupstatuses = StudentGroupStatus::all();
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::all();
            $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        } else {
            $campuses = Campus::where('id', Auth::user()->campussession->id)->get();
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('role_id', Auth::user()->rolesession->id)->where('campus_id', Auth::user()->campussession->id)->first();
            if($userrole->department_id){
                $faculties = Zone::select('id','code','name')->where('id', $userrole->department_id)->where('isActive','Y')->orderBy('code')->get();
            } else {
                $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
            }
        }
        $courses = Subject::orderBy('subject_code')->get();
        $model = 'group';
        return view('group.createGroup',compact('groups','programs','modes','groupstatuses','faculties', 'campuses', 'courses','model'));
    }

    public function store(Request $request)
    {
        $validationRule = [
            'campus'=>'required',
            'course'=>'required',
            'studymode'=>'required',
            'name'=>'required|string|max:20',
            'capacity'=>'required',
            'groupstatus'=>'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field campus is required',
            'course.required' => 'Field course is required',
            'studymode.required' => 'Field study mode is required',
            'name.required' => 'Field group code is required',
            'capacity.required' => 'Field capacity is required',
            'groupstatus.required' => 'Field student group status is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);
        $duplicate = Group::where('campus_id',$request->campus)->where('faculty_id',$request->faculty)->where('subject_id',$request->course)->where('group_name',$request->name)->first();
        if ($duplicate) {
            $validationRule = ['name'=>'unique:group,group_name'];
            $validationMessage = ['name.unique'=>'Group code for this Course already exists for this Campus'];
            $this->validate($request, $validationRule, $validationMessage);
        } else {
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id', Auth::user()->rolesession->id)->first();
            $group = new Group;
            $group->subject_id = $request->course;
            $group->study_mode_id = $request->studymode;
            $group->group_name = $request->name;
            $group->group_status_id = $request->groupstatus;
            $group->capacity = $request->capacity;
            $group->group_description = $request->description;
            $group->campus_id = $request->campus;
            $group->role_id = Auth::user()->rolesession->id;
            $group->user_campus_id = Auth::user()->campussession->id;
            $group->user_faculty_id = $userrole?$userrole->department_id:null;
            if($request->faculty) {
                $group->faculty_id = $request->faculty;
            } else {
                if(Auth::user()->rolesession->id == 4 || Auth::user()->rolesession->id == 7) {
                    $group->faculty_id = $userrole?$userrole->department_id:null;
                }
            }
            $group->save();

            if ($request->has('lstProgram')){
                $programs = $request->lstProgram;
                foreach($programs as $program){
                    $gprogram = New GroupProgram;
                    $gprogram->group_id = $group->id;
                    $gprogram->program_id = $program;
                    $gprogram->save();
                }
            }
        }

        auditTrail('Create','Pre-settings','Student Groups',$group->id,$group->group_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create group']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $group = Group::find(decrypt($id));
        $subjects = Subject::orderBy('subject_code')->get();
        $modes = StudyMode::all();
        $groupstatuses = StudentGroupStatus::all();
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::all();
            $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        } else {
            $campuses = Campus::where('id', Auth::user()->campussession->id)->get();
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('role_id', Auth::user()->rolesession->id)->where('campus_id', Auth::user()->campussession->id)->first();
            if(optional($userrole)->department_id){
                $faculties = Zone::select('id','code','name')->where('id', $userrole->department_id)->where('isActive','Y')->orderBy('code')->get();
            } else {
                $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
            }
        }

        $gp = GroupProgram::where('group_id',$group->id)->where('isActive','Y');
        $programs = Program::whereNotIn('id',$gp->pluck('program_id'))->orderBy('program_code')->get();
        $gprograms = $gp->get();
        $allprograms = Program::select('id','program_code','program_name')->orderBy('program_code')->get();
        $model = 'group';
        return view('group.editGroup',compact('group','subjects','modes','groupstatuses','faculties','programs','gprograms','allprograms','campuses','model'));
    }

    public function update($id,Request $request)
    {
        $validationRule = [
            'campus'=>'required',
            'course'=>'required|string|max:20',
            'studymode'=>'required',
            'name'=>'required',
            'capacity'=>'required',
            'groupstatus'=>'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field campus is required',
            'course.required' => 'Field course is required',
            'studymode.required' => 'Field study mode is required',
            'name.required' => 'Field name is required',
            'capacity.required' => 'Field capacity is required',
            'groupstatus.required' => 'Field student group status is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);


        $duplicate = Group::where('campus_id',$request->campus)->where('faculty_id',$request->faculty)->where('subject_id',$request->course)->where('group_name','LIKE',$request->name)->first();

        if($duplicate) {
            if($duplicate->id != decrypt($id)) {
                $validationRule = ['name'=>'unique:group,group_name'];
                $validationMessage = ['name.unique'=>'Group code for this Course already exists for this Campus'];
                $this->validate($request, $validationRule, $validationMessage);
            }
        }

        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id', Auth::user()->rolesession->id)->first();

        $group = Group::find(decrypt($id));
        $group->subject_id = $request->course;
        $group->study_mode_id = $request->studymode;
        $group->group_name = $request->name;
        $group->group_status_id = $request->groupstatus;
        $group->capacity = $request->capacity;
        $group->group_description = $request->description;
        $group->campus_id = $request->campus;
        $group->role_id = Auth::user()->rolesession->id;
        $group->user_campus_id = Auth::user()->campussession->id;
        if($request->faculty) {
            $group->faculty_id = $request->faculty;
        } else {
            if(Auth::user()->rolesession->id == 4 || Auth::user()->rolesession->id == 7) {
                $group->faculty_id = $userrole?$userrole->department_id:null;
            }
        }
        $group->save();

        if ($request->has('lstProgram')){
            $tmp = GroupProgram::where('group_id',decrypt($id));
            $tmp->delete();

            $programs = $request->lstProgram;
            foreach($programs as $program){
                $gprogram = New GroupProgram;
                $gprogram->group_id = $group->id;
                $gprogram->program_id = $program;
                $gprogram->save();
            }
        }

        auditTrail('Edit','Pre-settings','Student Groups',$group->id,$group->group_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update group']);
        return response()->json(array('success' => true));
    }


    public function delete(Request $request)
    {
        $group = Group::find(decrypt($request->id));

        try {
            GroupProgram::where('group_id',$group->id)->delete();
            auditTrail('Delete','Pre-settings','Student Groups',$group->id,$group->group_name,Auth::user()->users_id);

            $group->delete();
            session(['successStatus' => 'Successfully remove group']);
            return response()->json(array('success' => true));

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
        $group = Group::find(decrypt($request->id));
        $group->isActive = $request->status;

        try {
            $group->save();
            auditTrail('Edit status','Pre-settings','Student Groups',$group->id,$group->group_name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update group status']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    public function getsubjectgroup(Request $request){
        $ul = UserRole::where('users_id',Auth::user()->users_id)->where('role_id',Auth::user()->rolesession->id)->where('campus_id',Auth::user()->campussession->id)->first();
        if (is_null($ul->department_id)){
            $data = Group::select('id','group_name','capacity')->where('isActive','Y')->where('subject_id',$request->subject)->where('user_campus_id',Auth::user()->campussession->id)->get();
        } else {
            $data = Group::select('id','group_name','capacity')->where('subject_id',$request->subject)->where('user_campus_id',Auth::user()->campussession->id)->where('user_faculty_id',$ul->department_id)->get();
        }
        return response()->json($data);
    }
}
