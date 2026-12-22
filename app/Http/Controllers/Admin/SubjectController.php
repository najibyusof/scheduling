<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Subject;
use App\Model\SubjectActivity;
use App\Model\SubjectLecturer;
use App\Model\SubjectStudentGroup;
use App\Model\SubjectStaging;
use App\Model\SubjectTeachingLearning;
use App\Model\TeachingLearning;
use App\Model\TimetableDetail;
use App\Model\Zone;
use App\Model\Group;
use App\Model\Educator;
use App\Model\Class_;
use App\Model\ClassActivity;
use App\Model\CalendarDay;
use App\Model\Slot;
use App\Model\Timetable;
use App\Model\SubjectExamPaper;
use App\Model\AcademicSession;
use App\Model\SubjectAcademicSession;
use App\Model\StudyPlan;
use App\Model\StudyPlanDetails;
use App\Model\studyMode;
use App\Model\Patern;
use App\User;
use App\Models;
use App\Model\UserRole;
use App\Helpers;
use Validator;
use PDF;
use GuzzleHttp\Client;
use Auth;
use Carbon\Carbon;

class SubjectController extends Controller
{
    public function view()
    {
    	$model = Models::where('sub_components','subject')->first();
        return view('subject.viewSubject',compact('model'));
    }

    public function listSubject(Request $request)
    {
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        // Datatables Search
        $subjects = Subject::when($searchValue, function($query) use ($searchValue){
            return $query->orWhere('subject_name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('subject_code', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('subject_description', 'LIKE', "%" . $searchValue . "%");
        });

        // Manual Search
        $subjects->when($request->code, function ($query) use ($request) {
            return $query->where('subject_code','LIKE', '%'.$request->code.'%');
        })->when($request->name, function ($query) use ($request) {
            return $query->where('subject_name','LIKE', '%'.$request->name.'%');
        })->when($request->description, function ($query) use ($request) {
            return $query->where('subject_description','LIKE', '%'.$request->description.'%');
        })->when($request->status, function ($query) use ($request) {
            return $query->where('isActive', $request->status);
        });

        // Ordering
        $columns = array(
            0 =>'subject_code',
            1 =>'subject_name',
            2 =>'subject_description',
            3=> 'isActive',
        );
        $columnsIndex = $request->input('order.0.column');
        $column = $columns[$columnsIndex];
        $subjects->when($columnsIndex == 0 || $columnsIndex == 1 || $columnsIndex == 2 || $columnsIndex ==  3, function ($query) use ($column,$columnSortOrder) {
            return $query->orderBy($column,$columnSortOrder);
        });

        $total = $subjects->count();
        $data = $subjects->offset($this->datatableStart($request))->limit($this->datatableLength($request))->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function create()
    {
        $faculties = Zone::select('id','code','name')->where('isActive','=','Y')->orderBy('code')->get();
        $modes = studyMode::select('id','study_mode_code','study_mode_name')->where('isActive','=','Y')->get();
        $activity = TeachingLearning::select('id','name')->where('isActive','=','Y')->orderBy('name','asc')->get();
        $paterns = Patern::select('id','name')->where('isActive','=','Y')->get();
        $model = 'subject';
        return view('subject.createSubject', compact('faculties','modes','activity','paterns','model'));
    }

     public function store(Request $request)
    {
        $validationRule = [
            'code' => 'required|unique:subject,subject_code',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);
        $activity = $request->lstActivity;
        $arrActivity = explode("|",$activity);

        if(!is_null($activity)){
            for($r=0;$r<count($arrActivity);$r++){
                if ($r>0){
                    if ($arrActivity[$r]==$arrActivity[$r-1]){
                        return response()->json(array(
                            'success' => false,
                            'message' => 'Error',
                            'errors' => ['Please make sure no duplicate data for teaching and learning activity.'],
                        ), 422);
                    }
                }
            }
        }
        else{
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['activity is empty'],
            ), 422);
        }

        $duplicateChecker = Subject::where("faculty_id", $request->faculty)
        ->where("subject_name", "LIKE", "%".$request->name."%")
        ->where("subject_code", $request->code)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Subject already existed.'],
            ), 422);
        }
        else{
        	$subject = new Subject;
            $subject->faculty_id = $request->faculty;
            $subject->subject_code = $request->code;
        	$subject->subject_name = $request->name;
        	$subject->subject_description = $request->description;
            $subject->over_recess_hour = $request->has('overrecess')? 'Y':'N';
            $subject->morning_slot_only = $request->has('slotmorning')? 'Y':'N';
            $subject->afternoon_slot_only = $request->has('slotafternoon')? 'Y':'N';
            $subject->save();

            for($r=0;$r<count($arrActivity);$r++){
                $temp = explode("~",$arrActivity[$r]);
                $act = new SubjectActivity;
                $act->subject_id = $subject->id;
                $act->patern_id = $temp[0];
                $act->study_mode_id = $temp[1];
                $act->activity_id = $temp[2];
                $act->frequency = $temp[3];
                $act->save();
            }
        }

        session(['successStatus' => 'Successfully create subject']);
        return response()->json(array('success' => true));

    }

    public function edit($id)
    {
        $faculties = Zone::select('id','code','name')->where('isActive','=','Y')->orderBy('code')->get();
        $subject = Subject::find(decrypt($id));
        $sactivities = SubjectActivity::where('subject_id',$subject->id)->get();
        $modes = studyMode::select('id','study_mode_code','study_mode_name')->where('isActive','=','Y')->get();
        $activity = TeachingLearning::select('id','name')->where('isActive','=','Y')->orderBy('name','asc')->get();
        $paterns = Patern::select('id','name')->where('isActive','=','Y')->get();
        $model = 'subject';
        return view('subject.editSubject',compact('subject','faculties','sactivities','modes','activity','paterns','model'));
    }

    public function update($id,Request $request)
    {
        $validationRule = [
            'code' => 'required|unique:subject,subject_code,'.decrypt($id),
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        if(!is_null($request->lstActivity)){
            $activity = $request->lstActivity;
            $arrActivity = explode("|",$activity);
            for($r=0;$r<count($arrActivity);$r++){
                if ($r>0){
                    if ($arrActivity[$r]==$arrActivity[$r-1]){
                        return response()->json(array(
                            'success' => false,
                            'message' => 'Error',
                            'errors' => ['Please make sure no duplicate data for teaching and learning activity.'],
                        ), 422);
                    }
                }
            }
        }

    	$subject = Subject::find(decrypt($id));
        $subject->faculty_id = $request->faculty;
        $subject->subject_code = $request->code;
        $subject->subject_name = $request->name;
        $subject->subject_description = $request->description;
        $subject->over_recess_hour = $request->has('overrecess')? 'Y':'N';
        $subject->morning_slot_only = $request->has('slotmorning')? 'Y':'N';
        $subject->afternoon_slot_only = $request->has('slotafternoon')? 'Y':'N';
        $subject->save();

        $temp = SubjectActivity::where('subject_id',decrypt($id));
        $temp->delete();

        if(!is_null($request->lstActivity)){
            $arrActivity = explode("|",$request->lstActivity);
            for($r=0;$r<count($arrActivity);$r++){
                $temp = explode("~",$arrActivity[$r]);
                $act = new SubjectActivity;
                $act->subject_id = $subject->id;
                $act->patern_id = $temp[0];
                $act->study_mode_id = $temp[1];
                $act->activity_id = $temp[2];
                $act->frequency = $temp[3];
                $act->save();
            }
        }

        session(['successStatus' => 'Successfully update subject']);
        return response()->json(array('success' => true));

    }

    public function delete(Request $request)
    {
    	$subject = Subject::find(decrypt($request->id));
        try {

            $subject->delete();
            session(['successStatus' => 'Successfully remove subject']);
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
        $subject = Subject::find(decrypt($request->id));

        $subject->isActive = $request->status;

        try {
                $subject->save();
                session(['successStatus' => 'Successfully update status subject']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
        $subject->save();
    }

    public function searchLecturerModal($id){
        $listlecturer = UserRole::where('role_id',5)->pluck('users_id');
        $lecturers = User::where('current_campus','=',Auth::user()->campussession->id)->whereIn('users_id',$listlecturer)->where('isActive','=','Y')->orderby('name','ASC')->get();
        $subjects = Subject::find($id);
        $activities = ClassActivity::where('isActive','=','Y')->get();

        return \View::make('subject.addlecturermodal',compact('subjects','lecturers','activities'))->render();

    }

    public function storeLecturer(Request $request)
    {
        $validationRule = [
            'lecturer'=> 'required',
            'activity'=>'required',
        ];

        $validationMessage = [
            'lecturer.required' => 'Field lecturer is required',
            'activity.required' => 'Field activity is required',
        ];
        $this->validate($request, $validationRule, $validationMessage);
        $lecturers = $request->lecturer;
        $activities = $request->activity;
        foreach($lecturers as $lecturer){
            foreach($activities as $activity){
                $val = SubjectLecturer::where('subject_id', decrypt($request->id))->where('lecturer_id', $lecturer)->where('class_activity_id', $activity)->get();
                if($val->isEmpty()){
                    $storelecturer = new SubjectLecturer;
                    $storelecturer->subject_id = decrypt($request->id);
                    $storelecturer->lecturer_id = $lecturer;
                    $storelecturer->class_activity_id = $activity;
                    $storelecturer->save();
                }
            }
        }

        return response()->json(['message' => 'Successfully add lecturer!']);
    }

    public function viewSubjectLecturer(Request $request){
        $data = SubjectLecturer::with('lecturer.user','teachinglearning','lecturer.campus','lecturer.department')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('subject_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = SubjectLecturer::count();
            $filtered = $data->count();

            $data = $data->limit($this->datatableLength($request))->offset($this->datatableStart($request))->get();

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

    public function deleteLecturer(Request $request){
        $deleteId = explode(',', $request->subjectLecturer);
        foreach($deleteId as $id){
            $lecturer = SubjectLecturer::find($id);
            $spid = $lecturer->subject_id;
            $lecturer->delete();

        }
        return session(['successStatus' => 'Successfully remove lecturer']);

        // return redirect('/admin/subject/edit/'.encrypt($spid))->with('successStatus', 'Successfully remove lecturer');
    }

    public function getfacultysubject(Request $request){
        // $data = Subject::select('subject_name','id','subject_code')->where('faculty_id',$request->id)->get();
        $data = Subject::select('subject_name','id','subject_code')->get();
        return response()->json($data);
    }

    public function getprogramsubject(Request $request){
        $studyPlan = StudyPlan::where('program_id','=',$request->id)->select('id')->get();
        $data = StudyPlanDetails::with('subject')->whereIn('study_plan_id',$studyPlan)->get();
        return response()->json($data);
    }

    public function getsubjectlecturer(){

    }

    public function getsubjectactivity(Request $request){
        $class = Class_::select('teaching_learning_id')->groupBy('teaching_learning_id')->where('subject_id', $request->subject)->where('study_mode_id', $request->studymode)->where('academicsession_id', $request->academic)->where('campus_id',Auth::user()->campussession->id)->get()->pluck('teaching_learning_id');
        $sa = SubjectActivity::select('activity_id')->groupBy('activity_id')->where('subject_id',$request->subject)->where('study_mode_id',$request->studymode)->whereNotIn('activity_id',$class)->get()->pluck('activity_id');
        // $sa = SubjectActivity::select('activity_id')->groupBy('activity_id')->where('subject_id',$request->subject)->where('study_mode_id',$request->studymode)->get()->pluck('activity_id');
        $data = TeachingLearning::select('id','name')->whereIn('id',$sa)->where('isActive','Y')->get();
        return response()->json($data);
    }

    public function getfrequency(Request $request){
        $data = SubjectActivity::select('frequency')->where('subject_id',$request->subject)->where('study_mode_id',$request->studymode)->where('activity_id',$request->activity)->get();
        return response()->json($data);
    }

    public function checkLecturer(Request $request) {
        $data = false;
        $subject = Subject::find($request->subject);
        if(count($subject->subjectlecturer)!=0){
            $data = true;
        }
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
            $sub = Subject::select('subject_code')->get();
            $substagings = SubjectStaging::whereNotIn('subject_code',$sub->pluck('subject_code'))->get();
            $process = 0;

            foreach ($substagings as $substaging){
                if ($substaging->faculty_code!=null){
                    $fac = Zone::select('id')->where('code',$substaging->faculty_code)->first();
                    $faculty = $fac==""? null:$fac->id;
                } else {
                    $faculty = null;
                }
                
                $subject = new Subject;
                $subject->faculty_id = $faculty;
                $subject->subject_code = $substaging->subject_code;
                $subject->subject_name = $substaging->subject_name;
                $subject->subject_description = $substaging->subject_description;
                $subject->over_recess_hour = 'N';
                $subject->morning_slot_only = 'N';
                $subject->afternoon_slot_only = 'N';
                $subject->isActive = 'Y';
                $subject->created_at = Carbon::now()->toDateTimeString();
                $subject->updated_at = Carbon::now()->toDateTimeString();
                $subject->save();
                $process++;
            }

            $subs = SubjectStaging::select('subject_code')->distinct()->get();
            $subjectDeactivates = Subject::select('id')->whereNotIn('subject_code',$subs->pluck('subject_code'))->where('isActive','Y')->get();

            foreach($subjectDeactivates as $subjectDeactivate){
                $subject = Subject::find($subjectDeactivate->id);
                $subject->isActive = "N";
                $subject->updated_at = Carbon::now()->toDateTimeString();
                $subject->save();
            }

            $datacount = $process + $subjectDeactivates->count();

            if($datacount>0){
                $returnMessage = $process.' new courses created. '.$subjectDeactivates->count().' existing courses deactivated. ';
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
