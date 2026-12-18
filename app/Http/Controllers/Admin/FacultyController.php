<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Faculty;
use Validator;

class FacultyController extends Controller
{
    public function view()
    {
    	$faculties = Faculty::orderBy('faculty_code', 'ASC')->get();
    	return view('faculty.viewFaculty',compact('faculties'));
    }

    public function create()
    {
    	$faculties = Faculty::orderBy('faculty_code', 'ASC')->get();
    	return view('faculty.createFaculty',compact('faculties'));
    }

     public function store(Request $request)
    {
        $validationRule = [
            'code' => 'required',
            'name' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'name.required' => 'Field name is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);
        $faculty = new Faculty;
        $faculty->faculty_code = $request->code;
        $faculty->faculty_name = $request->name;
        $faculty->save();
        session(['successStatus' => 'Successfully add faculty']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
    	$faculty = Faculty::find(decrypt($id));
        return view('faculty.editFaculty',compact('faculty'));
    }

      public function update($id,Request $request)
    {
        $validationRule = [
            'code' => 'required',          
            'name' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'name.required' => 'Field name is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

    	$faculty = Faculty::find(decrypt($id));
        $faculty->faculty_code = $request->code;
    	$faculty->faculty_name = $request->name;
        $faculty->save();
        session(['successStatus' => 'Successfully update faculty']);
        return response()->json(array('success' => true));
    }
    public function delete(Request $request)
    {
    	$faculty = Faculty::find(decrypt($request->id));
    	
        try {

            $faculty->delete();
            session(['successStatus' => 'Successfully remove faculty']);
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
        $faculty = Faculty::find(decrypt($request->id));
        $faculty->isActive = $request->status;

        try {
                $faculty->save();
                session(['successStatus' => 'Successfully update status faculty']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to update.'],
            ), 422);
        }
        $faculty->save();
    }
}
