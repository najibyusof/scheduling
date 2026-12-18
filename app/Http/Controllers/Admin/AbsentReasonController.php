<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Model\AbsentReason;
use App\Http\Controllers\Controller;
use Validator;

class AbsentReasonController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $absentreasons = AbsentReason::all();
        return view('absentreason.viewAbsentReason',compact('absentreasons'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('absentreason.createAbsentReason');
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
            'name'=> 'required',
            'description'=>'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $absentreasons = new AbsentReason;
        $absentreasons->absent_reason_name = $request->name;
        $absentreasons->absent_reason_description = $request->description;
        $absentreasons->save();

        session(['successStatus' => 'Successfully add absent reason']);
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
        $absentreason = AbsentReason::find(decrypt($id));
        return view('absentreason.editAbsentReason',compact('absentreason'));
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
            'name'=> 'required',
            'description'=>'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $absentreasons = AbsentReason::find(decrypt($id));;
        $absentreasons->absent_reason_name = $request->name;
        $absentreasons->absent_reason_description = $request->description;
        $absentreasons->save();

        session(['successStatus' => 'Successfully update absent reason']);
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
        $absentreasons = AbsentReason::find(decrypt($request->id));

        try {

            $absentreasons->delete();
            session(['successStatus' => 'Successfully remove absent reason']);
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
        $absentreasons = AbsentReason::find(decrypt($request->id));
        $absentreasons->isActive = $request->status;

        try {
                $absentreasons->save();
                session(['successStatus' => 'Successfully update absent reason status']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }
}
