<?php

namespace App\Http\Controllers\Admin;

use App\Model\CombineRoom;
use App\Model\CombineRoomList;
use App\Model\Room;
use App\Model\Campus;
use App\Model\Zone;
use App\Model\UserRole;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Validator;
use Auth;

class CombineRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $combine = CombineRoom::all();
        $room = Room::all();
        $model = 'combineroom';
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
        if ($request->isMethod('POST')) {
            $combine = CombineRoom::when($request->code, function($query) use ($request) {
                return $query->where('combine_room_code','LIKE','%'.$request->code.'%');
            })->when($request->name, function($query) use ($request) {
                return $query->where('combine_room_name','LIKE','%'.$request->name.'%');
            })->get();

            $formData['code']=$request->code;
            $formData['name']=$request->name;

            return view('combineroom.viewCombineRoom',compact('combine','room','model','campuses','faculties','userrole'));
        }
        $room = $room->toArray();
        return view('combineroom.viewCombineRoom', compact('combine','room','model','campuses','faculties','userrole'));
    }

    public function listCombineRoom(Request $request){

        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        // Datatables Search
        $db = CombineRoom::when($searchValue, function($query) use ($searchValue){
            return $query->orWhere('combine_room_name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('combine_room_code', 'LIKE', "%" . $searchValue . "%");
        });

        // Manual Search
        $db->when($request->code, function ($query) use ($request) {
            return $query->where('combine_room_code','LIKE', '%'.$request->code.'%');
        })->when($request->name, function ($query) use ($request) {
            return $query->where('combine_room_name','LIKE', '%'.$request->name.'%');
        })->when($request->campus, function ($query) use ($request){
            return $query->where('campus_id', $request->campus);
        })->when($request->faculty, function ($query) use ($request){
            return $query->where('faculty_id', $request->faculty);
        });

        $total = $db->count();
        $data = $db->offset($this->datatableStart($request))->limit($this->datatableLength($request))->orderby($columnName,$columnSortOrder)->get();
        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();

        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
            $campusIds = Campus::select('id')->where('isActive','Y')->get();
        }else{
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
            $campusIds = Campus::select('id')->where('id',Auth::user()->campussession->id)->where('isActive','Y')->get();
        }
        if($userrole->department_id){
            $zones = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $zones = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }

        $combine = CombineRoom::all();
        $rooms = Room::with('building','building.campus','building.zone','level','zone')->whereHas('building', function($query) use ($campusIds){
            return $query->whereIn('campus_id',$campusIds);
        })->where('isActive','Y')->where('availability','Y')->where('combine','Y')->orderBy('building_id')->orderBy('level_id')->orderBy('code')->get();
        $model = 'combineroom';
        return view('combineroom.createCombineRoom', compact('combine','rooms','model','campuses','zones'));
    }

    public function store(Request $request)
    {
        if($request->room==null || $request->room==''){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['No Room(s) selected'],
            ), 422);
        }

        $validationRule = [
            'campus'=> 'required',
            'code' => 'required',
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];

        $validationMessage = [
            'campus.required'=> 'Field Campus is required',
            'code.required' => 'Field Code is required',
            'name.required' => 'Field Name is required',
            'start_date.required' => 'Field Start Date is required',
            'end_date.required' => 'Field End Date Code is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $startDate = Carbon::createFromFormat('!d/m/Y', $request->start_date)->startOfDay();
        $endDate = Carbon::createFromFormat('!d/m/Y', $request->end_date)->startOfDay();
        if ($endDate->lt($startDate)) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['End date cannot be less than start date.'],
            ), 422);
        }

        $duplicateChecker = CombineRoom::where('campus_id',$request->campus)->where('faculty_id', $request->zone)->where('combine_room_code', $request->code)->first();
        if($duplicateChecker){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Combine room already existed.'],
            ), 422);
        }

        $combine = new CombineRoom;
        $combine->combine_room_code = $request->code;
        $combine->combine_room_name = $request->name;
        $combine->start_date = $startDate;
        $combine->end_date = $endDate;
        $combine->faculty_id = $request->zone;
        $combine->campus_id = $request->campus;
        try {
            $combine->save();
            foreach($request->room as $room){
                $combineroom = new CombineRoomList;
                $combineroom->combine_room_id = $combine->id;
                $combineroom->room_id = $room;
                $combineroom->save();
            }
            $this->syncCombinedRoom($combine);
            auditTrail('Create','Space Management','Combine Room',$combine->id,$combine->combine_room_name.' ('.$combine->combine_room_code.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully create combine room']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create'],
            ), 422);

        }

    }

    public function edit($id)
    {
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();

        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
            $campusIds = Campus::select('id')->where('isActive','Y')->get();
        }else{
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
            $campusIds = Campus::select('id')->where('id',Auth::user()->campussession->id)->where('isActive','Y')->get();
        }
        if($userrole->department_id){
            $zones = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $zones = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }

        $combine = CombineRoom::find(decrypt($id));
        $combinedroom = CombineRoomList::with('room')->where('combine_room_id',$combine->id)->get();
        $rooms = Room::with('building','building.campus','building.zone','level','zone','combineRoom')->whereHas('building', function($query) use ($campusIds){
            return $query->whereIn('campus_id',$campusIds);
        })->where('isActive','Y')->where('availability','Y')->where('combine','Y')->orderBy('building_id')->orderBy('level_id')->orderBy('code');

        $nothas = clone $rooms;
        $nothas = $nothas->whereDoesntHave('combineRoom')->get();
        $has = $rooms->whereHas('combineRoom')->get();
        $rooms = $has->merge($nothas);

        $model = 'combineroom';
        return view('combineroom.editCombineRoom',compact('combine','combinedroom','rooms','model','campuses','zones'));
    }

    public function update(Request $request, $id)
    {
        if($request->room==null || $request->room==''){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['No Room(s) selected'],
            ), 422);
        }

        $validationRule = [
            'campus'=> 'required',
            'code' => 'required',
            'name' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];

        $validationMessage = [
            'campus.required'=> 'Field Campus is required',
            'code.required' => 'Field Code is required',
            'name.required' => 'Field Name is required',
            'start_date.required' => 'Field Start Date is required',
            'end_date.required' => 'Field End Date Code is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $startDate = Carbon::createFromFormat('!d/m/Y', $request->start_date)->startOfDay();
        $endDate = Carbon::createFromFormat('!d/m/Y', $request->end_date)->startOfDay();
        if ($endDate->lt($startDate)) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['End date cannot be less than start date.'],
            ), 422);
        }

        $duplicateChecker = CombineRoom::where('campus_id',$request->campus)->where('faculty_id', $request->zone)->where('combine_room_code', $request->code)->first();
        if($duplicateChecker){
            if($duplicateChecker->id != decrypt($id)){
                return response()->json(array(
                    'success' => false,
                    'message' => 'Error',
                    'errors' => ['Combine room already existed.'],
                ), 422);
            }
        }

        $combine = CombineRoom::find(decrypt($id));
        $combine->combine_room_code = $request->code;
        $combine->combine_room_name = $request->name;
        $combine->start_date = $startDate;
        $combine->end_date = $endDate;
        $combine->faculty_id = $request->zone;
        $combine->campus_id = $request->campus;
        try {
            DB::transaction(function () use ($combine, $request) {
                $combine->save();
                CombineRoomList::where('combine_room_id',$combine->id)->delete();
                foreach($request->room as $room){
                    $combineroom = new CombineRoomList;
                    $combineroom->combine_room_id = $combine->id;
                    $combineroom->room_id = $room;
                    $combineroom->save();
                }
                $this->syncCombinedRoom($combine);
                auditTrail('Edit','Space Management','Combine Room',$combine->id,$combine->combine_room_name.' ('.$combine->combine_room_code.')',Auth::user()->users_id);
            });
            session(['successStatus' => 'Successfully edit combine room']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to save'],
            ), 422);
        }
    }

    public function destroy(Request $request)
    {
        try {
            CombineRoomList::where('combine_room_id',decrypt($request->id))->delete();
            $combine = CombineRoom::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Combine Room',$combine->id,$combine->combine_room_name.' ('.$combine->combine_room_code.')',Auth::user()->users_id);
            $combine->delete();
            session(['successStatus' => 'Successfully remove room']);
            return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }

    private function syncCombinedRoom(CombineRoom $combine)
    {
        $combine->combined_room = CombineRoomList::where('combine_room_id', $combine->id)
            ->orderBy('id')
            ->pluck('room_id')
            ->implode(',');
        $combine->save();
    }

    public function getStartEndDate(Request $request){
        $data = CombineRoom::find($request->id);
        return response()->json($data);
    }
}
