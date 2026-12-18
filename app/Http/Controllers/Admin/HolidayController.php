<?php

namespace App\Http\Controllers\Admin;
use App\Model\Holiday;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models;
use Auth;

class HolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $holidays = Holiday::all();
        $model = Models::where('sub_components','holiday')->first();
        return view('holiday.viewHoliday',compact('holidays','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = 'holiday';
        return view('holiday.createHoliday', compact('model'));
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
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $check_duplicate = Holiday::where('holiday_name', 'LIKE', '%'.$request->name.'%')->get();

        if(!$check_duplicate->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Data already existed.'],
            ), 422);
        }
        else{
            $holiday = new Holiday;
            $holiday->holiday_name = $request->name;
            $holiday->holiday_description = $request->description;
            $holiday->save();
        }

        auditTrail('Create','Academic Calendar','Holiday',$holiday->id,$holiday->holiday_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully add holiday']);
        return response()->json(array('success' => true));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Holiday  $holiday
     * @return \Illuminate\Http\Response
     */
    public function show(Holiday $holiday)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Holiday  $holiday
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $holiday = Holiday::find(decrypt($id));
        $model = 'holiday';
        return view('holiday.editHoliday',compact('holiday', 'model'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Holiday  $holiday
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validationRule = [
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $holiday = Holiday::find(decrypt($id));
        $holiday->holiday_name = $request->name;
        $holiday->holiday_description = $request->description;
        $holiday->save();

        auditTrail('Edit','Academic Calendar','Holiday',$holiday->id,$holiday->holiday_name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update holiday']);
        return response()->json(array('success' => true));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Holiday  $holiday
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $holiday = Holiday::find(decrypt($request->id));

        try {
            auditTrail('Delete','Academic Calendar','Holiday',$holiday->id,$holiday->holiday_name,Auth::user()->users_id);

            $holiday->delete();
            session(['successStatus' => 'Successfully remove holiday']);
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
        $holiday = Holiday::find(decrypt($request->id));
        $holiday->isActive = $request->status;

        try {
            $holiday->save();

            auditTrail('Edit status','Academic Calendar','Holiday',$holiday->id,$holiday->holiday_name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update holiday status']);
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
