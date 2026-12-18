<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\AcademicSessionGroup;
use App\Models;
use Auth;

class AcademicSessionGroupController extends Controller
{
    public function index()
    {
        $academicsessiongroups = AcademicSessionGroup::all();
        $model = Models::where('sub_components','academicsessiongroup')->first();
        return view('academicsessiongroup.viewAcademicSessionGroup', compact('academicsessiongroups','model'));
    }

    public function create()
    {
        $model = 'academicsessiongroup';
        return view('academicsessiongroup.createAcademicSessionGroup', compact('model'));
    }

    public function store(Request $request)
    {
        $validationRule = [
            'name' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $check_duplicate = AcademicSessionGroup::where('academic_session_group_name', 'LIKE', '%'.$request->name.'%')->get();

        if(!$check_duplicate->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Data already existed.'],
            ), 422);
        }
        else{
            $academicsessiongroup = new AcademicSessionGroup;
            $academicsessiongroup->academic_session_group_name = $request->name;
            $academicsessiongroup->academic_session_group_desc = $request->description;
            $academicsessiongroup->save();
        }

        auditTrail('Create','Academic Calendar','Academic Session Group',$academicsessiongroup->id,$academicsessiongroup->academic_session_group_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create group']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $academicsessiongroup = AcademicSessionGroup::find(decrypt($id));
        $model = 'academicsessiongroup';
        return view('academicsessiongroup.editAcademicSessionGroup', compact('academicsessiongroup','model'));
    }

    public function update(Request $request, $id)
    {
        $validationRule = [
            'name' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $academicsessiongroup = AcademicSessionGroup::find(decrypt($id));
        $academicsessiongroup->academic_session_group_name = $request->name;
        $academicsessiongroup->academic_session_group_desc = $request->description;
        $academicsessiongroup->save();

        auditTrail('Edit','Academic Calendar','Academic Session Group',$academicsessiongroup->id,$academicsessiongroup->academic_session_group_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update group']);
        return response()->json(array('success' => true));
    }

    public function updateStatus(Request $request)
    {
        $academicsessiongroup = AcademicSessionGroup::find(decrypt($request->id));

        $academicsessiongroup->isActive = $request->status;

        try {
            $academicsessiongroup->save();

            auditTrail('Edit status','Academic Calendar','Academic Session Group',$academicsessiongroup->id,$academicsessiongroup->academic_session_group_name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status group']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $academicsessiongroup = AcademicSessionGroup::find(decrypt($request->id));
            auditTrail('Delete','Academic Calendar','Academic Session Group',$academicsessiongroup->id,$academicsessiongroup->academic_session_group_name,Auth::user()->users_id);

            $academicsessiongroup->delete();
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
}
