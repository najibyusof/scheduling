<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Campus;
use App\Model\Zone;
use App\Model\Level;
use App\Model\Building;
use App\Model\Room;
use App\Model\RoomType;
use App\Model\RoomSuitability;
use App\Model\Suitability;
use App\Model\TimetableDetail;
use Validator;
use Carbon\Carbon;
use Auth;
use App\Model\UserRole;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $room = Room::all();
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
            $buildings = Building::select('id','code','name','campus_id')->where('isActive','Y')->orderBy('code')->get();
        }else{
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
            $buildings = Building::select('id','code','name','campus_id')->where('campus_id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }
        if($userrole->department_id){
            $faculties = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code')->get();
        }else{
            $faculties = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code')->get();
        }
        $levels = Level::select('id','code','name','building_id')->where('isActive','Y')->orderBy('code')->get();
        $model = 'room';
        return view('room.viewRoom', compact('room','model','faculties','campuses','buildings','levels','userrole'));
    }

    public function listRoom(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $db = Room::with('level', 'building', 'building.zone', 'building.campus','zone')->when($request->campus, function($query) use($request){
            return $query->whereHas('building', function($query2) use($request){
                return $query2->where('campus_id', $request->campus);
            });
        })->when($request->faculty, function($query) use($request){
            $que = clone $query;
            $que = $que->where('faculty_id',$request->faculty)->first();
            if($que) {
                return $query->where('faculty_id',$request->faculty);
            } else {
                return $query->WhereHas('building', function($query2) use($request){
                    return $query2->where('zone_id', $request->faculty);
                });
            }
        })->when($request->building, function($query) use($request){
            return $query->where('building_id', $request->building);
        })->when($request->level, function($query) use($request){
            return $query->where('level_id', $request->level);
        })->when($request->code, function($query) use($request){
            return $query->where('code', 'LIKE', '%'.$request->code.'%');
        })->when($request->name, function($query) use($request){
            return $query->where('name', 'LIKE', '%'.$request->name.'%');
        })->when($request->status, function($query) use($request){
            return $query->where('isActive', $request->status);
        });

        $db->when($searchValue, function($query) use($searchValue){
            return $query->whereHas('building', function($que) use($searchValue){
                return $que->whereHas('campus', function($q) use($searchValue){
                    if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
                        return $q->where('name', 'LIKE', "%" . $searchValue . "%")->orWhere('code', 'LIKE', "%" . $searchValue . "%");
                    } else {
                        return $q->where(function ($query) use($searchValue){
                            $query->where('name', 'LIKE', "%" . $searchValue . "%")->where('id',Auth::user()->campussession->id);
                        })->orWhere(function ($query) use($searchValue){
                            $query->where('code', 'LIKE', "%" . $searchValue . "%")->where('id',Auth::user()->campussession->id);
                        });
                    }
                });
            })->orWhere('name', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('code', 'LIKE', "%" . $searchValue . "%")
            ->orWhere('description', 'LIKE', "%" . $searchValue . "%");
        });

        $total = $db->count();
        $data = $db->offset($request->start)->limit($request->length)->orderby($columnName,$columnSortOrder)->get();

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
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campus = Campus::where('isActive','Y')->orderBy('code')->get();
        }else{
            $campus = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }
        $room_types = RoomType::orderBy('room_type_name')->get();
        $model = 'room';
        return view('room.createRoom', compact('campus','zones','room_types','model'));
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
            'building' => 'required',
            'level' => 'required',
            'code' => 'required',
            'name' => 'required',
            'room_type' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field Campus is required',
            'building.required' => 'Field Building Name is required',
            'level.required' => 'Field Level is required',
            'code.required' => 'Field Room Code is required',
            'name.required' => 'Field Room Name is required',
            'room_type.required' => 'Field Room Type is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = Room::where('code', $request->code)
        ->whereHas('building', function($query) use ($request){
            return $query->where('campus_id', $request->campus);
        })
        ->where('building_id', $request->building)
        ->where('level_id', $request->level)
        ->where('room_type_id', $request->room_type)
        ->where('name', 'LIKE', '%'.$request->name.'%')
		->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Room already existed.'],
            ), 422);
        }
        else{
            $room = new Room;
            $room->code = $request->code;
            $room->name = $request->name;
            $room->description = $request->description;
            $room->building_id = $request->building;
            $room->level_id = $request->level;
            $room->room_type_id = $request->room_type;
            $room->availability = 'Y';
            $room->combine = 'N';
            $room->faculty_id = $request->faculty!=''? $request->faculty:null;
        }
        try{
            $room->save();
        }catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message'=> 'Cannot save data. Please make sure all the required data are filled'],500);
        }

        auditTrail('Create','Space Management','Room',$room->id,$room->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create room']);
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
        $room = Room::find(decrypt($id));
        if(Auth::user()->rolesession->id == 1 || Auth::user()->rolesession->id == 2) {
            $campuses = Campus::where('isActive','Y')->orderBy('code')->get();
        }else{
            $campuses = Campus::where('id',Auth::user()->campussession->id)->where('isActive','Y')->orderBy('code')->get();
        }$buildings = Building::find($room->level->building->id);
        if ($buildings->zone_id!=null){
            $zones = Zone::where('isActive','Y')->where('id',$buildings->zone_id)->orderBy('code')->get();
        } else {
            $zones = Zone::where('isActive','Y')->orderBy('code')->get();
        }
        $levels = Level::where('building_id','=',$room->level->building->id)->get();
        $room_types = RoomType::all();
        $datas = $this->getRoomCalendar(decrypt($id));
        $model = 'room';
        return view('room.editRoom', compact('levels','buildings','zones','campuses','room_types','datas','room','model'));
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
            'building' => 'required',
            'level' => 'required',
            'code' => 'required',
            'name' => 'required',
            'room_type' => 'required',
        ];

        $validationMessage = [
            'campus.required' => 'Field Campus is required',
            'building.required' => 'Field Building Name is required',
            'level.required' => 'Field Level Name is required',
            'code.required' => 'Field Room Code is required',
            'name.required' => 'Field Room Name is required',
            'room_type.required' => 'Field Room Type is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $room = Room::find(decrypt($id));
        $room->code = $request->code;
        $room->name = $request->name;
        $room->description = $request->description;
        $room->building_id = $request->building;
        $room->level_id = $request->level;
        $room->room_type_id = $request->room_type;
        $room->availability = $request->availability;
        $room->availability_remarks = $request->availability_remarks;
        $room->combine = $request->combine;
        $room->faculty_id = $request->faculty!=''? $request->faculty:null;

        if($request->start_date) {
            $room->start_date = Carbon::createFromFormat('d/m/Y', $request->start_date);
        } else {
            $room->start_date = null;
        }
        if($request->end_date) {
            $room->end_date = Carbon::createFromFormat('d/m/Y', $request->end_date);
        }  else {
            $room->start_date = null;
        }
            try{
                $room->save();
            } catch (\Exception $e){
                \Log::error($e);
                return response()->json([
                    'message'=> 'Cannot save data. Please make sure all the required data are filled'],500);
            }

        auditTrail('Edit','Space Management','Room',$room->id,$room->name.' ('.$room->code.')',Auth::user()->users_id);
        session(['successStatus' => 'Successfully update room']);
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
        $room = Room::find(decrypt($request->id));
        $room->isActive = $request->availability;

        try {
            $room->save();
            auditTrail('Edit Space','Space Management','Room',$room->id,$room->name.' ('.$room->code.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update room status']);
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
            RoomSuitability::where('room_id',decrypt($request->id))->delete();
            $room = Room::find(decrypt($request->id));
            auditTrail('Delete','Space Management','Room',$room->id,$room->name.' ('.$room->code.')',Auth::user()->users_id);
            $room->delete();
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

    public function getlevelroom(Request $request) {
        $data = Room::select('code','name','id')->where('level_id',$request->id)->get();
        return response()->json($data);
    }

    public function getCampusRoom(Request $request) {
        $data = Room::select('id','code','name')->whereHas('building',function($query)use($request){
            return $query->where('campus_id',$request->id);
        })->get();
        return response()->json($data);
    }

    public function searchSuitability($id){
        $suitabilities = Suitability::orderBy('name')->get();
        $room = Room::find($id);
        return \View::make('room.addsuitabilitymodal',compact('suitabilities','room'))->render();
    }

    public function storeSuitability(Request $request)
    {
        $validationRule = [
            'suitability' => 'required',
            'capacity' => 'required',
        ];

        $validationMessage = [
            'suitability.required' => 'Field suitability is required',
            'capacity.required' => 'Field capacity is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $rs = new RoomSuitability();
        $rs->room_id = decrypt($request->id);
        $rs->suitability_id = $request->suitability;
        $rs->capacity = $request->capacity;
        $rs->save();

        return response()->json(['message' => 'Successfully add room suitability!']);
    }

    public function viewSuitability(Request $request){
        $data = RoomSuitability::with('rooms','suitabilities')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('room_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = RoomSuitability::count();
            $filtered = $data->count();

            $data = $data->when($request->input('length'), function ($query) use ($request) {
                return $query->limit($request->get('length'));
            })->
            when($request->input('start'), function ($query) use ($request) {
                return $query->offset($request->get('start'));
            })->get();

            return response()->json([
                'data' => $data ,
                'recordsTotal' =>  $total,
                'recordsFiltered' => $filtered ,
                'draw' => $request->draw
            ]);
        }

        $datas = $data->get();

        if($request->has('ajax') && $request->input('ajax') == true)
            return response()->json($datas);

        return $datas;
    }

    public function deleteSuitability($id){
        $rs = RoomSuitability::find($id);
        $roomID = $rs->room_id;
        $rs->delete();
        session(['successStatus' => 'Successfully remove room suitability']);

        return redirect('/admin/room/edit/'.encrypt($roomID))->with('successStatus', 'Successfully remove room suitability');
    }

    public function getRoomCalendar($id){
        $details = TimetableDetail::where('room_id','=',$id)->orderBy('subject_id','ASC')->orderBy('day_id','ASC')->orderBy('slot_date','ASC')->orderBy('slot_id','ASC')->get();

        $subject = '';
        $group = '';
        $start_time = '';
        $end_time = '';
        $subject = '';
        $lecturer = '';
        $activity = '';
        $crdate = '';
        $room = '';
        $datas=[];

        $i = 1;
        foreach ($details as $detail){
            //$lstart = $start;
            $store = 0;
            if ($subject==''){
                $subject = strtoupper($detail->subject->subject_code);
                $group = $detail->group->group_name;
                $start_time = $detail->slot->start_time;
                $end_time = $detail->slot->end_time;
                $room = $detail->room->name;
                $activity = $detail->classactivity->name;
                $crdate = $detail->slot_date;
                $lecturer = $detail->lecturer->educator_name;
            } else {
                if ($subject != strtoupper($detail->subject->subject_code) || $group != $detail->group->group_name || $lecturer != $detail->lecturer->educator_name || $room != $detail->room->name || $activity != $detail->classactivity->name || $crdate != $detail->slot_date){
                    $store=1;
                } else {
                    $end_time = $detail->slot->end_time;
                }
            }

            if ($store==1){
                if ($activity=='KULIAH'){
                    $bgcolor = '#2E86C1';
                } else {
                    $bgcolor = '#D68910';
                }

                $datas[]=[
                    'id' => $i,
                    'title' => $subject,
                    'start' => $crdate.' '.$start_time,
                    'end' => $crdate.' '.$end_time,
                    'backgroundColor' => $bgcolor,
                    'description' => '<div>'.$activity.'<br/>'.$lecturer.'<br/>'.$group.'<br/>'.$room.'</div>'
                ];

                $subject = strtoupper($detail->subject->subject_code);
                $group = $detail->group->group_name;
                $start_time = $detail->slot->start_time;
                $end_time = $detail->slot->end_time;
                $room = $detail->room->name;
                $lecturer = $detail->lecturer->educator_name;
                $activity = $detail->classactivity->name;
                $crdate = $detail->slot_date;
                $i += 1;
            }
        }

        if ($activity=='KULIAH'){
            $bgcolor = '#2E86C1';
        } else {
            $bgcolor = '#D68910';
        }

        $datas[]=[
            'id' => $i,
            'title' => $subject,
            'start' => $crdate.' '.$start_time,
            'end' => $crdate.' '.$end_time,
            'backgroundColor' => $bgcolor,
            'description' => '<div>'.$activity.'<br/>'.$lecturer.'<br/>'.$group.'<br/>'.$room.'</div>'
        ];

        return $datas;
    }
}
