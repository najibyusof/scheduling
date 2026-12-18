<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Zone;
use App\Model\ZoneCampus;
use App\Model\Campus;
use App\Model\UserRole;
use App\Models;
use Auth;

class ZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $zones = Zone::orderBy('code')->get();
        } else {
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id',Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
            if($userrole->department_id){
                $zones = Zone::where('id',$userrole->department_id)->orderBy('code')->get();
            }else{
                $zones = Zone::orderBy('code')->get();
            }
        }
        $model = Models::where('sub_components','zone')->first();
        return view('zone.viewZone', compact('zones','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $campuses = Campus::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        $model = 'zone';
        return view('zone.createZone', compact('campuses','model'));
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
            'code' => 'required|unique:zone,code',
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

        $duplicateChecker = Zone::where("code", $request->code)
        ->where("name", "LIKE", "%".$request->name."%")
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Department already existed.'],
            ), 422);
        }
        else{
            $zone = new Zone;
            $zone->code = $request->code;
            $zone->name = $request->name;
            $zone->description = $request->description;
            //$zone->campus_id = $request->campus;
            $zone->save();
        }

        $campuses = $request->lstCampus;

        foreach ($campuses as $campus){
            $zonecampus = new ZoneCampus;
            $zonecampus->zone_id = $zone->id;
            $zonecampus->campus_id = $campus;
            try{
                $zonecampus->save();
            }catch (\Exception $e){
                \Log::error($e);
                return response()->json([
                    'message'=> 'Cannot save data. Please contact your system administrator'],500);
            }
        }

        auditTrail('Create','Space Management','Department',$zone->id,$zone->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create department']);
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
        $zone = Zone::find(decrypt($id));
        $campuses = Campus::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        $zonecampuses = ZoneCampus::select('campus_id')->where('zone_id','=',decrypt($id))->get();
        $model = 'zone';
        return view('zone.editZone', compact('zone','campuses','zonecampuses','model'));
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
            'code' => 'required|unique:zone,code,'.decrypt($id),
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

        $zone = Zone::find(decrypt($id));
        $zone->code = $request->code;
        $zone->name = $request->name;
        $zone->description = $request->description;
        //$zone->campus_id = $request->campus;
        $zone->save();

        $oldcampus = ZoneCampus::where('zone_id','=',decrypt($id));
        $oldcampus->delete();

        $campuses = $request->lstCampus;

        foreach ($campuses as $campus){
            $zonecampus = new ZoneCampus;
            $zonecampus->zone_id = $zone->id;
            $zonecampus->campus_id = $campus;
            $zonecampus->save();
        }

        auditTrail('Edit','Space Management','Department',$zone->id,$zone->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update department']);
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
        $zone = Zone::find(decrypt($request->id));

        $zone->isActive = $request->status;

        try {
            $zone->save();
            auditTrail('Edit Status','Space Management','Department',$zone->id,$zone->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update department status']);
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
            $zonecampus = ZoneCampus::where('zone_id','=',decrypt($request->id));
            $zonecampus->delete();
            $zone = Zone::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Department',$zone->id,$zone->name,Auth::user()->users_id);
            $zone->delete();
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

    public function getcampuszone(Request $request) {
        // $tmps = ZoneCampus::select('zone_id')->where('campus_id',$request->id)->get();
        // $data = Zone::select('name','id','code')->whereIn('id',$tmps)->orderBy('code')->get();
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2){
            $data = Zone::select('name','id','code')->orderBy('code')->where('isActive','Y')->get();
        } else {
            $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id',Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
            if($userrole->department_id){
                $data = Zone::select('name','id','code')->where('id',$userrole->department_id)->where('isActive','Y')->orderBy('code')->get();
            }else{
                $data = Zone::select('name','id','code')->where('isActive','Y')->orderBy('code')->get();
            }
        }
        return response()->json($data);
    }
}
