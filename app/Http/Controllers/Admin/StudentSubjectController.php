<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\StudentSubject;
use App\Model\Program;
use App\Model\AcademicSession;

class StudentSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $studentsubjects = StudentSubject::all();
        return view('studentsubject.viewstudentsubject',compact('studentsubjects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $programs = Program::all();
        return view('studentsubject.createstudentsubject',compact('programs'));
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
            'name'=>'required',
            'studentID'=>'required',
            'program'=> 'required',
            'subject'=>'required',
        ];

        $validationMessage = [
            'program.required' => 'Field program is required',
            'name.required' => 'Field student name is required',
            'studentID.required' => 'Field student id is required',
            'subject.required' => 'Field subject is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $studyplan = new StudentSubject;
        $studyplan->program_id = $request->program;
        $studyplan->student_name = $request->name;
        $studyplan->student_id = $request->studentID;
        $studyplan->subject_id = $request->subject;
        $studyplan->save();

        session(['successStatus' => 'Successfully add student']);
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function searchEditClassGroupModal($id){
        $groups = Group::all();
        $lecturers = Educator::all();
        $teachings = TeachingLearning::all();
        $academicsessions = AcademicSession::all();
        $ssg = SubjectStudentGroup::find($id);

        return \View::make('subject.editgroupmodal',compact('groups','lecturers','teachings','ssg','academicsessions'))->render();

    }
}
