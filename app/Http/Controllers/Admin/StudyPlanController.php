<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
Use App\Model\StudyPlan;
Use App\Model\StudyPlanDetails;
Use App\Model\Program;
Use App\Model\Semester;
Use App\Model\Subject;
Use App\Model\SubjectExamPaper;

class StudyPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $studyplans = StudyPlan::all();
        return view('studyplan.viewstudyplan',compact('studyplans'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $programs = Program::all();
        return view('studyplan.createstudyplan',compact('programs'));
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
            'program'=> 'required',
            'code'=>'required|unique:study_plans,study_plan_code',
            'name'=>'required',
            'description'=>'required',
        ];

        $validationMessage = [
            'program.required' => 'Field program is required',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist!',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $studyplan = new StudyPlan;
        $studyplan->program_id = $request->program;
        $studyplan->study_plan_code = $request->code;
        $studyplan->study_plan_name = $request->name;
        $studyplan->study_plan_description = $request->description;
        $studyplan->save();

        session(['successStatus' => 'Successfully add study plan']);
        return response()->json(array('success' => true));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $programs = Program::all();
        $studyplans = StudyPlan::find(decrypt($id));
        return view('studyplan.editstudyplan',compact('programs','studyplans'));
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
            'program'=> 'required',
            'code'=>'required|unique:study_plans,study_plan_code,'.decrypt($id),
            'name'=>'required',
            'description'=>'required',
        ];

        $validationMessage = [
            'program.required' => 'Field program is required',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist!',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $studyplan = StudyPlan::find(decrypt($id));
        $studyplan->program_id = $request->program;
        $studyplan->study_plan_code = $request->code;
        $studyplan->study_plan_name = $request->name;
        $studyplan->study_plan_description = $request->description;
        $studyplan->save();

        session(['successStatus' => 'Successfully update study plan']);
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
        $studyplan = StudyPlan::find(decrypt($request->id));
        try {
            $studyplan->delete();
            session(['successStatus' => 'Successfully remove study plan']);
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
        $studyplan = StudyPlan::find(decrypt($request->id));
        $studyplan->isActive = $request->status;

        try {
                $studyplan->save();
                session(['successStatus' => 'Successfully update study plan status']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to update status.'],
            ), 422);
        }
    }

    public function SearchSubjectModal($id){
        $studyplans = StudyPlan::find($id);
        $semesters = Semester::all();
        $subjects = Subject::all();

        return \View::make('studyplan.addsubjectmodal',compact('semesters','subjects','studyplans'))->render();

    }

    public function storesubject(Request $request)
    {
        $validationRule = [
            'semester'=> 'required',
            'subject'=>'required|unique:study_plan_details,subject_id,NULL,id,study_plan_id,'.decrypt($request->id),
        ];

        $validationMessage = [
            'semester.required' => 'Field semester is required',
            'subject.required' => 'Field subject is required',
            'subject.unique' => 'Subject already exist!',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $studyplandetails = new StudyPlanDetails;
        $studyplandetails->study_plan_id = decrypt($request->id);
        $studyplandetails->semester_id = $request->semester;
        $studyplandetails->subject_id = $request->subject;
        $studyplandetails->save();
        
        return response()->json(['message' => 'Successfully add subject!']);
    }

    public function viewStudyPlanSubject(Request $request){
        $data = StudyPlanDetails::with('semester','subject')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('study_plan_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = StudyPlanDetails::count();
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
        $studyplandetails = StudyPlanDetails::find($id);
        $spid = $studyplandetails->study_plan_id;
        $studyplandetails->delete();
        session(['successStatus' => 'Successfully remove subject']);

        return redirect('/admin/studyplan/edit/'.encrypt($spid))->with('successStatus', 'Successfully remove subject');
    }

    public function getprogramstudyplan(Request $request) {
        $data = StudyPlan::select('study_plan_name','id','study_plan_code')->where('program_id',$request->id)->get();
        return response()->json($data);
    }

    public function getstudyplansubject(Request $request){
        $data = StudyPlanDetails::with('subject')->where('study_plan_id',$request->id)->get();
        return response()->json($data);
    }

    public function getprogramsubject(Request $request){
        $studyPlan = StudyPlan::where('program_id','=',$request->id)->select('id')->get();
        $exampaper = SubjectExamPaper::where('isActive','=','Y')->select('subject_id')->get();
        $data = StudyPlanDetails::with('subject')->whereIn('study_plan_id',$studyPlan)->whereIn('subject_id',$exampaper)->get();
        return response()->json($data);
    }
}
