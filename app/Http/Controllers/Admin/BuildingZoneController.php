<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BuildingZone;
use App\Model\ZoneBuilding;
use App\Model\Campus;
use App\Model\Zone;
use App\Model\Building;
use App\Model\UserRole;
use Auth;

class BuildingZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        if($userrole->department_id){
            $faculties = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
        }else{
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }
        $zones = BuildingZone::select('id','code','name','description','isActive')->get();
        $model = 'buildingzone';
        return view('buildingzone.viewBuildingZone', compact('zones','model', 'campuses','faculties','userrole'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campus = Campus::where('isActive','Y')->orderBy('code')->get();
        }else{
            $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }

        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        if($userrole->department_id){
            $zones = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $zones = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }

        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $buildings = Building::select('id','code','name','campus_id','zone_id')->where('isActive','=','Y')->get();
        } else {
            $buildings = Building::select('id','code','name','campus_id','zone_id')->where('campus_id',Auth::user()->campussession->id)->where('isActive','=','Y')->get();
        }
        $model = 'buildingzone';
        return view('buildingzone.createBuildingZone', compact('buildings','model','campus','zones'));
    }

    public function listBuildingZone(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];
        // Datatables Search
        $db = BuildingZone::when($searchValue, function($query) use ($searchValue){
            return $query->orWhere('name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('code', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('description', 'LIKE', "%" . $searchValue . "%");
        });

        // Manual Search
        $db->when($request->code, function ($query) use ($request) {
            return $query->where('code','LIKE', '%'.$request->code.'%');
        })->when($request->name, function ($query) use ($request) {
            return $query->where('name','LIKE', '%'.$request->name.'%');
        })->when($request->description, function ($query) use ($request) {
            return $query->where('description','LIKE', '%'.$request->description.'%');
        })->when($request->status, function ($query) use ($request) {
            return $query->where('isActive', $request->status);
        })->when($request->campus, function ($query) use ($request){
            return $query->where('campus_id', $request->campus);
        })->when($request->faculty, function ($query) use ($request){
            return $query->where('faculty_id', $request->faculty);
        });

        // Ordering
        $columns = array(
            0 =>'code',
            1 =>'name',
            2 =>'description',
            3=> 'isActive',
        );
        $columnsIndex = $request->input('order.0.column');
        $column = $columns[$columnsIndex];
        $db->when($columnsIndex == 0 || $columnsIndex == 1 || $columnsIndex == 2 || $columnsIndex ==  3, function ($query) use ($column,$columnSortOrder) {
            return $query->orderBy($column,$columnSortOrder);
        });

        $total = $db->count();
        $data = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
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
            'campus' => 'required',
            'name' => 'required',
            'description' => 'required',
            'campus' => 'required',
            'lstBuilding' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field campus is required',
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'campus.required' => 'Field campus is required',
            'lstBuilding.required' => 'Field building is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        if($request->zone==0){
            $request->zone=null;
        }

        if($request->campus=="Select Campus"){
            return response()->json(['message'=>'Cannot save data due to not select campus.'],500);
        }

        $duplicateChecker = BuildingZone::where("code", $request->code)
        ->where("campus_id", $request->campus)
        ->where("faculty_id", $request->zone)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Zone already existed.'],
            ), 422);
        }
        else{
            $zone = new BuildingZone;
            $zone->code = $request->code;
            $zone->name = $request->name;
            $zone->description = $request->description;
            $zone->campus_id = $request->campus;
            $zone->faculty_id = $request->zone;
        }
        try{
            $zone->save();
        }catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message'=> 'Cannot save data. Please make sure all the required data are filled'],500);
        }

        $buildings = $request->lstBuilding;

        foreach ($buildings as $building){
            $zonebuilding = new ZoneBuilding;
            $zonebuilding->buildingzone_id = $zone->id;
            $zonebuilding->building_id = $building;
            try{
                $zonebuilding->save();
            }catch (\Exception $e){
                \Log::error($e);
                return response()->json([
                    'message'=>'Cannot save data. Please make sure all the required data are filled'],500);
            }
        }

        auditTrail('Create','Space Management','Zone',$zonebuilding->id,$zonebuilding->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create zone']);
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
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campus = Campus::where('isActive','Y')->orderBy('code')->get();
        }else{
            $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }

        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        if($userrole->department_id){
            $zones = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $zones = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }

        $zone = BuildingZone::find(decrypt($id));
        $buildings = Building::select('id','code','name','campus_id','zone_id')->where('isActive','=','Y')->get();
        $zonebuildings = ZoneBuilding::select('building_id')->where('buildingzone_id','=',decrypt($id))->get();
        $model = 'buildingzone';
        return view('buildingzone.editBuildingZone', compact('zone','buildings','zonebuildings','model','campus','zones'));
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
            'code' => 'required|unique:zone,code',
            'name' => 'required',
            'description' => 'required',
            'campus' => 'required',
            'lstBuilding' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'code.unique' => 'Code already exist',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
            'campus.required' => 'Field campus is required',
            'lstBuilding.required' => 'Field building is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        if($request->zone==0){
            $request->zone=null;
        }

        if($request->campus=="Select Campus"){
            return response()->json(['message'=>'Cannot save data due to not select campus.'],500);
        }
        $zone = BuildingZone::find(decrypt($id));
        $zone->code = $request->code;
        $zone->name = $request->name;
        $zone->description = $request->description;
        $zone->campus_id = $request->campus;
        $zone->faculty_id = $request->zone;
        try{
            $zone->save();
        }catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message'=> 'Cannot save data. Please contact your system administrator '.$e],500);
        }

        $delete = ZoneBuilding::where('buildingzone_id', $zone->id)->get();
        if($delete){
            foreach($delete as $del){
                $del->delete();
            }
        }
        $buildings = $request->lstBuilding;

        foreach ($buildings as $building){
            $zonebuilding = new ZoneBuilding;
            $zonebuilding->buildingzone_id = $zone->id;
            $zonebuilding->building_id = $building;
            $zonebuilding->save();
        }

        auditTrail('Edit','Space Management','Zone',$zonebuilding->id,$zonebuilding->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update zone']);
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
            $zonebuilding = ZoneBuilding::where('buildingzone_id','=',decrypt($request->id));
            $zonebuilding->delete();
            $zone = BuildingZone::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Zone',$zone->id,$zone->name,Auth::user()->users_id);
            $zone->delete();
            session(['successStatus' => 'Successfully remove zone']);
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
        $zone = BuildingZone::find(decrypt($request->id));

        $zone->isActive = $request->status;

        try {
            $zone->save();
            auditTrail('Edit Status','Space Management','Zone',$zone->id,$zone->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update zone status']);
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
