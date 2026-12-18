<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\StudyMode;
use App\Models;
use Auth;

class StudyModeController extends Controller
{
    //
    public function view(Request $request)
    {
        $studymodes = StudyMode::all();
        $model = Models::where('sub_components','studymode')->first();
        if ($request->isMethod('POST')) {
            $studymodes = StudyMode::when($request->studymodecode, function ($query) use ($request) {
                return $query->where('study_mode_code', $request->studymodecode);
            })->when($request->studymodename, function ($query) use ($request) {
                return $query->where('study_mode_name', $request->studymodename);
            })->when($request->status, function ($query) use ($request) {
                return $query->where('isActive', $request->status);
            })->get();
            $formData['studymodecode'] = $request->studymodecode;
            $formData['studymodename'] = $request->studymodename;
            $formData['status'] = $request->status;

            return view('studymode.viewstudymode',compact('studymodes','model','formData'));
        }
        return view('studymode.viewstudymode', compact('studymodes','model'));
    }

    public function create()
    {
        $studymodes = StudyMode::all();
        $model = 'studymode';
        return view('studymode.createstudymode',compact('studymodes','model'));
    }

    public function store(Request $request)
    {
        $validationRule = [
            'studymodecode'=>'required|unique:study_modes,study_mode_code',
            'studymodename'=>'required',
        ];

        $validationMessage = [
            'studymodecode.required' => 'Field study mode code is required',
            'studymodename.required' => 'Field study mode name is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = StudyMode::where("study_mode_code", "LIKE", "%".$request->studymodecode."%")
        ->where("study_mode_name", $request->studymodename)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Study mode already existed.'],
            ), 422);
        }
        else{
            $studyplan = new StudyMode;
            $studyplan->study_mode_code = $request->studymodecode;
            $studyplan->study_mode_name = $request->studymodename;
            $studyplan->save();
        }

        auditTrail('Create','Pre-settings','Study Plan',$studyplan->id,$studyplan->name.' ('.$studyplan->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully add study mode']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $studymode = StudyMode::find(decrypt($id));
        $model = 'studymode';
        return view('studymode.editstudymode',compact('studymode','model'));
    }

    public function update($id,Request $request)
    {

        $validationRule = [
            'studymodecode'=> 'required|unique:study_modes,study_mode_code,'.decrypt($id),
            'studymodename'=>'required',
        ];

        $validationMessage = [
            'studymodecode.required' => 'Field study mode code is required',
            'studymodename.required' => 'Field study mode name is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $studymode = StudyMode::find(decrypt($id));
        $studymode->study_mode_code = $request->studymodecode;
        $studymode->study_mode_name = $request->studymodename;
        $studymode->save();

        auditTrail('Edit','Pre-settings','Study Plan',$studymode->id,$studymode->name.' ('.$studymode->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update study mode']);
        return response()->json(array('success' => true));
    }

    public function updateStatus(Request $request)
    {
        $studymode = StudyMode::find(decrypt($request->id));

        $studymode->isActive = $request->status;

        try {
            $studymode->save();

            auditTrail('Edit status','Pre-settings','Study Plan',$studymode->id,$studymode->name.' ('.$studymode->code.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status study mode']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    public function delete(Request $request)
    {
        $studymode = StudyMode::find(decrypt($request->id));
        try {
            auditTrail('Delete','Pre-settings','Study Plan',$studymode->id,$studymode->name.' ('.$studymode->code.')',Auth::user()->users_id);

            $studymode->delete();
            session(['successStatus' => 'Successfully remove study mode']);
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
