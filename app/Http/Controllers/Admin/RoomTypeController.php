<?php

namespace App\Http\Controllers\Admin;

use App\Model\RoomType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Auth;

class RoomTypeController extends Controller
{
	public function view() {
		$model = 'roomtype';
		$room_types = RoomType::select('id', 'room_type_name')->orderBy('room_type_name')->get();
		return view('roomtype.viewRoomType',compact('model','room_types'));
	}

	public function create() {
		$room_types = RoomType::all();
		$model = 'roomtype';
		return view('roomtype.createRoomType',compact('room_types','model'));
	}

	public function store(Request $request)
	{
		$validationRule = [
			'name' => 'required|unique:room_types,room_type_name',
		];

		$validationMessage = [
			'name.required' => 'Field name is required',
			'name.unique' => 'Name already exists!'
		];

		$this->validate($request, $validationRule, $validationMessage);

		$duplicateChecker = RoomType::where("room_type_name", "LIKE", "%".$request->name."%")
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Room type already existed.'],
            ), 422);
        }
        else{
			$room_type = new RoomType;
			$room_type->room_type_name = $request->name;
			$room_type->room_type_description = $request->description;
		}

		try{
			$room_type->save();
		}catch (\Exception $e){
			\Log::error($e);
			return response()->json([
				'message'=> 'Cannot save data. Please contact your system administrator'],500);
		}

		auditTrail('Create','Space Management','Room Type',$room_type->id,$room_type->room_type_name,Auth::user()->users_id);
		session(['successStatus' => 'Successfully create room type']);
		return response()->json(array('success' => true));
	}

	public function edit($id) {
		$room_type = RoomType::find(decrypt($id));
		$model = 'roomtype';
		return view('roomtype.editRoomType',compact('room_type','model'));
	}

	public function update($id,Request $request) {

		$validationRule = [
			'name' => 'required|unique:room_types,room_type_name,'.decrypt($id),
		];

		$validationMessage = [
			'name.required' => 'Field name is required',
			'name.unique' => 'Name already exists!'
		];

		$this->validate($request, $validationRule, $validationMessage);

        $room_type = RoomType::find(decrypt($id));
		$room_type->room_type_name = $request->name;
		$room_type->room_type_description = $request->description;
		$room_type->save();

		auditTrail('Edit','Space Management','Room Type',$room_type->id,$room_type->room_type_name,Auth::user()->users_id);
		session(['successStatus' => 'Successfully update room type']);
		return response()->json(array('success' => true));
	}

	public function delete(Request $request) {

		try {
			$room_type = RoomType::find(decrypt($request->id));
			auditTrail('Delete','Space Management','Room Type',$room_type->id,$room_type->room_type_name,Auth::user()->users_id);
			$room_type->delete();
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

    public function updateStatus(Request $request)
    {
        $room_type = RoomType::find(decrypt($request->id));

        $room_type->isActive = $request->status;

        try {
            $room_type->save();
            auditTrail('Edit Status','Space Management','Room Type',$room_type->id,$room_type->room_type_name,Auth::user()->users_id);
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
}
