<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\TeachingLearning;
use App\Model\ClassActivity;
use App\Models;
use Auth;

class TeachingLearningController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $teachinglearning = TeachingLearning::all();
        $model = Models::where('sub_components','teachinglearning')->first();
        return view('teachinglearning.viewTeachingLearning', compact('teachinglearning','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $classactivity = ClassActivity::all();
        $model = 'teachinglearning';
        return view('teachinglearning.createTeachingLearning', compact('classactivity','model'));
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
            'classactivity' => 'required',
            'name' => 'required',
            'description' => 'required',
            'slotrequire' => 'required',
            'duration' => 'required',
        ];

        $validationMessage = [
            'classactivity.required' => 'Field class activity is required',
            'slotrequire.required' => 'Field slot require is required',
            'duration.required' => 'Field slot duration is required',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $stored_teachinglearning = TeachingLearning::where('class_activity_id', $request->classactivity)->where('name', 'LIKE', '%'.$request->name.'%')->where('slot_require', $request->slotrequire)->where('slot_duration', $request->duration)->get();

        if (!$stored_teachinglearning->isEmpty()) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Data already existed.'],
            ), 422);
        }
        else {
            $teachinglearning = new TeachingLearning;
            $teachinglearning->name = $request->name;
            $teachinglearning->description = $request->description;
            $teachinglearning->class_activity_id = $request->classactivity;
            $teachinglearning->slot_require = $request->slotrequire;
            $teachinglearning->slot_duration = $request->duration;
            $teachinglearning->save();

            auditTrail('Create','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully add teaching & learning']);
            return response()->json(array('success' => true));
        }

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
        $teachinglearning = TeachingLearning::find(decrypt($id));
        $classactivity = ClassActivity::all();
        $model = 'teachinglearning';
        return view('teachinglearning.editTeachingLearning', compact('classactivity','teachinglearning','model'));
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
            'classactivity' => 'required',
            'name' => 'required',
            'description' => 'required',
            'slotrequire' => 'required',
            'duration' => 'required',
        ];

        $validationMessage = [
            'classactivity.required' => 'Field class activity is required',
            'slotrequire.required' => 'Field slot require is required',
            'duration.required' => 'Field slot duration is required',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $teachinglearning = TeachingLearning::find(decrypt($id));

        $teachinglearning->name = $request->name;
        $teachinglearning->description = $request->description;
        $teachinglearning->class_activity_id = $request->classactivity;
        $teachinglearning->slot_require = $request->slotrequire;
        $teachinglearning->slot_duration = $request->duration;
        $teachinglearning->save();

        auditTrail('Edit','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update teaching & learning']);
        return response()->json(array('success' => true));
    }

    /**
     * Update the status resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request)
    {
        $teachinglearning = TeachingLearning::find(decrypt($request->id));
        $teachinglearning->isActive = $request->status;

        try {
            $teachinglearning->save();

            auditTrail('Edit status','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update teaching & learning status']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        try {
            $teachinglearning = TeachingLearning::find(decrypt($request->id));
            auditTrail('Delete','Pre-settings','Teaching & Learning',$teachinglearning->id,$teachinglearning->name,Auth::user()->users_id);

            $teachinglearning->delete();
            session(['successStatus' => 'Successfully remove teaching & learning']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }
}
