<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Level;
use App\Model\Building;
use App\Model\Zone;
use App\Model\Campus;
use Validator;
use Carbon\Carbon;
use Auth;

class LevelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $level = Level::whereHas('building',function ($query) {;
            $query->whereHas('campus',function ($query) {
                $query->where('id',Auth::user()->campussession->id);
            });
        })->get();
        $model = 'level';
        return view('level.viewLevel', compact('level','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campus = Campus::where('isActive','Y')->orderBy('code')->get();
        } else {
            $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }
        $model = 'level';
        return view('level.createLevel', compact('campus','model'));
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
            'code' => 'required|unique:level,code',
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

        $duplicateChecker = Level::where("building_id", $request->building)
        ->where("code", $request->code)
        ->where("name", "LIKE", "%".$request->name."%")
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Level already existed.'],
            ), 422);
        }
        else{
            $level = new Level;
            $level->code = $request->code;
            $level->name = $request->name;
            $level->description = $request->description;
            $level->building_id = $request->building;
        }

        try{
            $level->save();
        }catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message' => 'Cannot save data. Please contact your system administrator'],500);

        }
        auditTrail('Create','Space Management','Level',$level->id,$level->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create level']);
        return response()->json(array('success' => true));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $level = Level::find(decrypt($id));
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
        } else {
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }
        $zones = Zone::orderBy('code')->get();
        $buildings = Building::where('zone_id','=',optional(optional($level->building)->zone)->id)->orderBy('code')->get();
        $model = 'level';
        return view('level.editLevel', compact('level','buildings','zones','campuses','model'));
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
            'code' => 'required|unique:level,code,'.decrypt($id),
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

        $level = Level::find(decrypt($id));
        $level->code = $request->code;
        $level->name = $request->name;
        $level->description = $request->description;
        $level->building_id = $request->building;
        $level->save();

        auditTrail('Edit','Space Management','Level',$level->id,$level->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update level']);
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
        $level = Level::find(decrypt($request->id));

        $level->isActive = $request->status;

        try {
            $level->save();
            auditTrail('Edit Status','Space Management','Level',$level->id,$level->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update level status']);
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
            $level = Level::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Level',$level->id,$level->name,Auth::user()->users_id);
            $level->delete();
            session(['successStatus' => 'Successfully remove level']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function getbuildinglevel(Request $request) {
        $data = Level::select('name','id')->where('building_id',$request->id)->get();
        $building = Building::find($request->id);
        $zones = Zone::where('isActive','Y');
        if ($building->zone_id!=null){
            $zones = $zones->where('id',$building->zone_id);
        }
        $zones = $zones->orderBy('code')->get();
        return response()->json(array('data'=>$data, 'faculty'=>$zones));
    }
}
