<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Department;
use App\Model\Campus;
use Validator;
use Carbon\Carbon;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $departments = Department::all();

        if ($request->isMethod('POST')) {
            $departments = Department::when($request->campusname, function ($query) use ($request) {
                return $query->whereHas('campus', function ($que) use ($request) {
                    return $que->where('name', 'LIKE', "%" . $request->campusname . "%");
                });
            })->when($request->departmentcode, function ($query) use ($request) {
                return $query->where('code', $request->departmentcode);
            })->when($request->departmentname, function ($query) use ($request) {
                return $query->where('name', $request->departmentname);
            })->when($request->departmentdescription, function ($query) use ($request) {
                return $query->where('description', $request->departmentdescription);
            })->when($request->status, function ($query) use ($request) {
                return $query->where('isActive', $request->status);
            })->get();
            $formData['campusname'] = $request->campusname;
            $formData['departmentcode'] = $request->departmentcode;
            $formData['departmentname'] = $request->departmentname;
            $formData['departmentdescription'] = $request->departmentdescription;
            $formData['status'] = $request->status;

            return view('department.viewDepartment',compact('departments','formData'));
        }
        return view('department.viewDepartment', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $campuses = Campus::all();
        return view('department.createDepartment', compact('campuses'));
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
            'campus' => 'required',
            'code' => 'required|unique:campus,code',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field campus is required',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $department = new Department;
        $department->code = $request->code;
        $department->name = $request->name;
        $department->description = $request->description;
        $department->campus_id = $request->campus;
        $department->save();
        session(['successStatus' => 'Successfully create department']);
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
        $departments = Department::find(decrypt($id));
        $campuses = Campus::all();
        return view('department.editDepartment', compact('departments','campuses'));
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
            'campus' => 'required',
            'code' => 'required|unique:campus,code',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field campus is required',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $department = Department::find(decrypt($id));
        $department->code = $request->code;
        $department->name = $request->name;
        $department->description = $request->description;
        $department->campus_id = $request->campus;
        $department->save();
        session(['successStatus' => 'Successfully update department']);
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
        try {
            $department = Department::find(decrypt($request->id));
            $department->delete();
            session(['successStatus' => 'Successfully remove department']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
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
        $department = Department::find(decrypt($request->id));

        $department->isActive = $request->status;

        try {
            $department->save();
            session(['successStatus' => 'Successfully update status department']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to update.'],
            ), 422);
        }
    }
}
