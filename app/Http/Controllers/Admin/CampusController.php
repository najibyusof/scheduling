<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Campus;
use App\Model\State;
use App\Models;
use Validator;
use Auth;
use Carbon\Carbon;

class CampusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campuses = Campus::orderBy('code')->get();
        } else {
            $campuses = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
        }
        $model = Models::where('sub_components','campus')->first();
        return view('campus.viewCampus', compact('campuses','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $states = State::all();
        $model = 'campus';
        return view('campus.createCampus', compact('states','model'));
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
            'code' => 'required|unique:campus,code',
            'name' => 'required',
            'description' => 'required',
            'state' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'state.required' => 'Field state is required',

        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = Campus::where("state_id", $request->state)
        ->where("code", $request->code)
        ->where("name", "LIKE", "%".$request->name."%")
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Campus already existed.'],
            ), 422);
        }
        else{
            $campus = new Campus;
            $campus->state_id = $request->state;
            $campus->code = $request->code;
            $campus->name = $request->name;
            $campus->description = $request->description;
            try{
                $campus->save();
            }catch (\Exception $e){
                \Log::error($e);
                return response()->json([
                    'message'=> 'Cannot save data. Please contact your system administrator'],500);
            }
        }

        auditTrail('Create','Space Management','Campus',$campus->id,$campus->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create campus']);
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
        $campuses = Campus::find(decrypt($id));
        $states = State::all();
        $model = 'campus';
        return view('campus.editCampus', compact('campuses','states','model'));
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
            'code' => 'required|unique:campus,code,'.decrypt($id),
            'name' => 'required',
            'description' => 'required',
            'state' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'state.required' => 'Field state is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $campus = Campus::find(decrypt($id));
        $campus->state_id = $request->state;
        $campus->code = $request->code;
        $campus->name = $request->name;
        $campus->description = $request->description;

        try{
            $campus->save();
        } catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message'=> 'Cannot save data. Please make sure all the required data are filled'],500);
        }

        auditTrail('Edit','Space Management','Campus',$campus->id,$campus->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update campus']);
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
        $campus = Campus::find(decrypt($request->id));

        $campus->isActive = $request->status;

        try {
            $campus->save();
            auditTrail('Edit Status','Space Management','Campus',$campus->id,$campus->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update status campus']);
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
            $campus = Campus::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Campus',$campus->id,$campus->name,Auth::user()->users_id);
            $campus->delete();
            session(['successStatus' => 'Successfully remove campus']);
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
