<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Building;
use App\Model\Zone;
use App\Model\Campus;
use App\Model\UserRole;
use App\Models;
use Auth;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $buildings = Building::whereHas('campus',function ($query) {
                $query->where('id',Auth::user()->campussession->id);
            })->get();
        $model = Models::where('sub_components','building')->first();
        return view('building.viewBuilding', compact('buildings','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campus = Campus::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
            $zones = Zone::where('isActive','Y')->orderBy('code')->get();
        } else {
            $campus = Campus::select('id','code','name')->where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id',Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
            if($userrole->department_id){
                $zones = Zone::where('id',$userrole->department_id)->where('isActive','Y')->orderBy('code')->get();
            }else{
                $zones = Zone::where('isActive','Y')->orderBy('code')->get();
            }
        }
        $model = 'building';
        return view('building.createBuilding', compact('campus','model','zones'));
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
            'code' => 'required|unique:building,code',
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
        $duplicateChecker = Building::where("zone_id", optional($request)->zone)
        ->where("campus_id", $request->campus)
        ->where("code", $request->code)
        ->where("name", "LIKE", "%".$request->name."%")
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Building already existed.'],
            ), 422);
        }
        else{
            $building = new Building;
            $building->code = $request->code;
            $building->name = $request->name;
            $building->description = $request->description;
            $building->campus_id = $request->campus;
            if($request->zone=="Select Department" || $request->zone=="0"){
                $building->zone_id = null;
            }else{
                $building->zone_id = $request->zone;
            }
            try{
                $building->save();
            } catch (\Exception $e){
                \Log::error($e);
                return response()->json([
                    'message'=> 'Cannot save data. Please make sure all the required data are filled'],500);
            }
        }
        auditTrail('create','Space Management','Building',$building->id,$building->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create building']);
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
        $building = Building::find(decrypt($id));
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $campuses = Campus::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
            $zones = Zone::orderBy('code')->where('isActive','Y')->get();
        } else {
            $campuses = Campus::select('id','code','name')->where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id',Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
            if($userrole->department_id){
                $zones = Zone::where('id',$userrole->department_id)->where('isActive','Y')->orderBy('code')->get();
            }else{
                $zones = Zone::orderBy('code')->where('isActive','Y')->get();
            }
        }
        $model = 'building';
        return view('building.editBuilding', compact('zones','building','campuses','model'));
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
            'code' => 'required|unique:building,code,'.decrypt($id),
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
        $building = Building::find(decrypt($id));
        $building->code = $request->code;
        $building->name = $request->name;
        $building->description = $request->description;
        $building->campus_id = $request->campus;
        $building->zone_id = $request->zone;

        try{
            $building->save();
        } catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message'=> 'Cannot save data. Please make sure all the required data are filled'],500);
        }

        auditTrail('Edit Status','Space Management','Building',$building->id,$building->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update building']);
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
        $building = Building::find(decrypt($request->id));

        $building->isActive = $request->status;

        try {
            $building->save();
            auditTrail('Edit Status','Space Management','Building',$building->id,$building->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update building status']);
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
            $building = Building::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Building',$building->id,$building->name,Auth::user()->users_id);
            $building->delete();
            session(['successStatus' => 'Successfully remove building']);
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    public function getzonebuilding(Request $request) {
        // $data = Building::select('name','id','code')->where('zone_id',optional($request)->id)->orderBy('code')->get();
        $data = Building::with('zone')->where('id',$request->id)->first();
        return response()->json($data);
    }

    public function getcampusbuilding(Request $request) {
        $data = Building::select('name','id','code','zone_id')->where('campus_id',optional($request)->id)->orderBy('code')->get();
        return response()->json($data);
    }
}
