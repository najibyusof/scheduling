<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use App\Model\Program;
use App\Model\ProgramStaging;
use App\Model\Zone;
use App\Model\Group;
use App\Model\UserRole;
use App\Models;
use Illuminate\Validation\Rule;
use Validator;
use Auth;
use Carbon\Carbon;

class ProgramController extends Controller
{
     public function view()
    {
        $model = Models::where('sub_components','program')->first();
        $campusID = Auth::user()->campussession->id;
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', $campusID)->where('role_id',Auth::user()->rolesession->id)->first();
        if($userrole->department_id){
            $facultys = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $facultys = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
    	return view('program.viewProgram',compact('model','facultys','userrole'));
    }

    public function listProgram(Request $request)
    {
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $programs = Program::with('faculty');

        // Datatables Search
        $programs->when($searchValue, function($query) use ($searchValue){
            return $query->WhereHas('faculty', function ($que) use ($searchValue) {
                return $que->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
            })
            ->orWhere('program_code', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('program_description', 'LIKE', "%" . $searchValue . "%");
        });

        // Manual Search
        $programs->when($request->faculty, function ($query) use ($request) {
            return $query->where('faculty_id', $request->faculty);
        })->when($request->code, function ($query) use ($request) {
            return $query->where('program_code','LIKE', '%'.$request->code.'%');
        })->when($request->name, function ($query) use ($request) {
            return $query->where('program_name','LIKE', '%'.$request->name.'%');
        })->when($request->description, function ($query) use ($request) {
            return $query->where('program_description','LIKE', '%'.$request->description.'%');
        })->when($request->status, function ($query) use ($request) {
            return $query->where('isActive', $request->status);
        });

        // Ordering
        $columns = array(
            0 =>'code',
            1 =>'program_code',
            2 =>'program_name',
            3 =>'program_description',
            4=> 'isActive',
        );
        $columnsIndex = $request->input('order.0.column');
        $column = $columns[$columnsIndex];
        $programs->when($columnsIndex == 0, function($query) use ($column,$columnSortOrder){
            return $query->whereHas('faculty', function ($que) use ($column,$columnSortOrder) {
                return $que->orderBy($column,$columnSortOrder);
            });
        })->when($columnsIndex == 1 || $columnsIndex == 2 || $columnsIndex == 3 || $columnsIndex ==  4, function ($query) use ($column,$columnSortOrder) {
            return $query->orderBy($column,$columnSortOrder);
        });


        $total = $programs->count();
        $data = $programs->offset($this->datatableStart($request))->limit($this->datatableLength($request))->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function create()
    {
        $programs = Program::all();
        $faculties = Zone::select('id','code','name')->where('isActive','=','Y')->orderBy('code')->get();
        $model = 'program';
        return view('program.createProgram',compact('programs','faculties','model'));
    }

     public function store(Request $request)
    {
        $validationRule = [
            'faculty' => 'required',
            'code' => 'required|unique:program,program_code',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'faculty.required' => 'Field faculty is required',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = Program::where("faculty_id", $request->faculty)
        ->where("program_name", "LIKE", "%".$request->name."%")
        ->where("program_code", $request->code)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Program already existed.'],
            ), 422);
        }
        else{
            $program = new Program;
            $program->faculty_id = $request->faculty;
            $program->program_code = $request->code;
            $program->program_name = $request->name;
            $program->program_description = $request->description;
            $program->save();
        }

        auditTrail('Create','Pre-settings','Program',$program->id,$program->name.' ('.$program->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully create program']);
        return response()->json(array('success' => true));
    }
     public function edit($id)
    {
    	$program = Program::find(decrypt($id));
        $faculties = Zone::select('id','code','name')->where('isActive','=','Y')->orderBy('code','ASC')->get();
        $model = 'program';
        return view('program.editProgram',compact('program','faculties','model'));
    }

      public function update($id,Request $request)
    {
        $validationRule = [
            'faculty' => 'required',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'faculty.required' => 'Field faculty is required',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);


    	$program = Program::find(decrypt($id));
        $program->faculty_id = $request->faculty;
        $program->program_code = $request->code;
    	$program->program_name = $request->name;
    	$program->program_description = $request->description;
        $program->save();
        // foreach (Group::where('program_id','=',decrypt($id))->get() as $group){
        //     $group->faculty_id = $request->faculty;
        //     $group->save();
        // }

        auditTrail('Edit','Pre-settings','Program',$program->id,$program->name.' ('.$program->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update program']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
    	$program = Program::find(decrypt($request->id));

        try {
            auditTrail('Delete','Pre-settings','Program',$program->id,$program->name.' ('.$program->code.')',Auth::user()->users_id);
            $program->delete();
            session(['successStatus' => 'Successfully remove program']);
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
        $program = Program::find(decrypt($request->id));

        $program->isActive = $request->status;

        try {
                $program->save();

                auditTrail('Edit','Pre-settings','Program',$program->id,$program->name.' ('.$program->code.')',Auth::user()->users_id);
                session(['successStatus' => 'Successfully update status program']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
        $program->save();
    }

    public function getProgram(Request $request){
        $data = Program::where('faculty_id',$request->id)->get();
        return response()->json($data);
    }

    public function synschronizeData(){
        if (!integrationEnabled('integration_data_sync_enabled')){
            return response()->json([
                'datacount' => 0,
                'success' => false,
                'message' => 'Data synchronization is disabled.'
            ], 422);
        }
        try {
            $prog = Program::select('program_code')->get();
            $progstagings = ProgramStaging::whereNotIn('program_code',$prog->pluck('program_code'))->get();
            $process = 0;

            foreach ($progstagings as $progstaging){
                $faculty = Zone::select('id')->where('code',$progstaging->faculty_code)->first();
                if ($faculty!=""){
                    $program = new Program;
                    $program->faculty_id = $faculty->id;
                    $program->program_code = $progstaging->program_code;
                    $program->program_name = $progstaging->program_name;
                    $program->program_description = $progstaging->program_description;
                    $program->isActive = 'Y';
                    $program->created_at = Carbon::now()->toDateTimeString();
                    $program->updated_at = Carbon::now()->toDateTimeString();
                    $program->save();
                    $process++;
                }
            }

            $progs = ProgramStaging::select('program_code')->distinct()->get();
            $programDeactivates = Program::select('id')->whereNotIn('program_code',$progs->pluck('program_code'))->where('isActive','Y')->get();

            foreach($programDeactivates as $programDeactivate){
                $program = Program::find($programDeactivate->id);
                $program->isActive = "N";
                $program->updated_at = Carbon::now()->toDateTimeString();
                $program->save();
            }

            $datacount = $process + $programDeactivates->count();

            if($datacount>0){
                $returnMessage = $process.' new programs created. '.$programDeactivates->count().' existing programs deactivated. ';
            } else {
                $returnMessage = "No new data found to synchronize";
            }

            return response()->json([
                'datacount' => $datacount,
                'success' => true,
                'message' => $returnMessage
            ]);
        } catch (\Exception $ex) {
            return response()->json([
                'datacount' => 0,
                'success' => false,
                'message' => 'Error while synchronizing data.'
            ]);
        }
    }
}
