<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Controller;
use App\Model\Zone;
use App\Model\ZoneCampus;
use App\Model\Campus;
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
        if ($request->isMethod('POST')) {
            $formData['campusname'] = $request->campusname;
            $formData['departmentcode'] = $request->departmentcode;
            $formData['departmentname'] = $request->departmentname;
            $formData['departmentdescription'] = $request->departmentdescription;
            $formData['status'] = $request->status;

            return view('department.viewDepartment', compact('formData'));
        }
        return view('department.viewDepartment');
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
            'campus' => 'required|array|min:1',
            'campus.*' => 'exists:campus,id',
            'code' => 'required|unique:zone,code',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Select at least one campus',
            'campus.array' => 'Invalid campus selection',
            'campus.min' => 'Select at least one campus',
            'campus.*.exists' => 'Selected campus does not exist',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $department = new Zone;
        $department->code = $request->code;
        $department->name = $request->name;
        $department->description = $request->description;
        $department->save();

        $selectedCampusIds = array_values(array_unique(array_map('intval', (array) $request->campus)));
        foreach ($selectedCampusIds as $campusId) {
            $zoneCampus = new ZoneCampus;
            $zoneCampus->zone_id = $department->id;
            $zoneCampus->campus_id = $campusId;
            $zoneCampus->save();
        }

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
        $departments = Zone::with('zonecampus')->find(decrypt($id));
        if (!$departments) {
            abort(404);
        }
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
        $zoneId = decrypt($id);
        $validationRule = [
            'campus' => 'required|array|min:1',
            'campus.*' => 'exists:campus,id',
            'code' => 'required|unique:zone,code,'.$zoneId,
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Select at least one campus',
            'campus.array' => 'Invalid campus selection',
            'campus.min' => 'Select at least one campus',
            'campus.*.exists' => 'Selected campus does not exist',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $department = Zone::find($zoneId);
        if (!$department) {
            abort(404);
        }
        $department->code = $request->code;
        $department->name = $request->name;
        $department->description = $request->description;
        $department->save();

        $selectedCampusIds = array_values(array_unique(array_map('intval', (array) $request->campus)));
        $existingCampusIds = ZoneCampus::where('zone_id', $department->id)
            ->pluck('campus_id')
            ->map(function ($campusId) { return (int) $campusId; })
            ->all();

        ZoneCampus::where('zone_id', $department->id)
            ->whereNotIn('campus_id', $selectedCampusIds)
            ->delete();

        foreach (array_diff($selectedCampusIds, $existingCampusIds) as $campusId) {
            $zoneCampus = new ZoneCampus;
            $zoneCampus->zone_id = $department->id;
            $zoneCampus->campus_id = $campusId;
            $zoneCampus->save();
        }

        session(['successStatus' => 'Successfully update department']);
        return response()->json(array('success' => true));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        try {
            $zoneId = decrypt($request->id);
            ZoneCampus::where('zone_id', $zoneId)->delete();
            $department = Zone::find($zoneId);
            if (!$department) {
                abort(404);
            }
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
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request)
    {
        $department = Zone::find(decrypt($request->id));
        if (!$department) {
            abort(404);
        }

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
