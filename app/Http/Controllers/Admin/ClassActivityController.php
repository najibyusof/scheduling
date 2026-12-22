<?php

namespace App\Http\Controllers\Admin;

use App\Model\ClassActivity;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Controller;
use Auth;

class ClassActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $classactivity = ClassActivity::all();
        $model = 'classactivity';
        return view('classactivity.viewClassActivity',compact('classactivity','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = 'classactivity';
        return view('classactivity.createClassActivity', compact('model'));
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
            'code' => 'required|unique:class_activities,code',
            'name' => 'required|unique:class_activities,name',
            'description' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'name.unique' => 'Name already exist',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = ClassActivity::where("name", "LIKE", "%".$request->name."%")
        ->where("code", $request->code)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Class activity already existed.'],
            ), 422);
        }
        else{
            $classactivity = new ClassActivity;
            $classactivity->code = $request->code;
            $classactivity->name = $request->name;
            $classactivity->description = $request->description;
            $classactivity->save();
        }

        auditTrail('Create','Pre-settings','Class Activity',$classactivity->id,$classactivity->name.' ('.$classactivity->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully add class activity']);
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
        $classactivity = ClassActivity::find(decrypt($id));
        $model = 'classactivity';
        return view('classactivity.editClassActivity', compact('classactivity','model'));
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
            'code' => 'required|unique:class_activities,code,'.decrypt($id),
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

        $classactivity = ClassActivity::find(decrypt($id));
        $classactivity->code = $request->code;
        $classactivity->name = $request->name;
        $classactivity->description = $request->description;
        $classactivity->save();

        auditTrail('Edit','Pre-settings','Class Activity',$classactivity->id,$classactivity->name.' ('.$classactivity->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update class activity']);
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
        $classactivity = ClassActivity::find(decrypt($request->id));
        $classactivity->isActive = $request->status;

        try {
            $classactivity->save();

            auditTrail('Edit status','Pre-settings','Class Activity',$classactivity->id,$classactivity->name.' ('.$classactivity->code.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update class activity status']);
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
            $classactivity = ClassActivity::find(decrypt($request->id));
            auditTrail('Delete','Pre-settings','Class Activity',$classactivity->id,$classactivity->name.' ('.$classactivity->code.')',Auth::user()->users_id);

            $classactivity->delete();
            session(['successStatus' => 'Successfully remove class activity']);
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
