<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Status;
use Validator;
class StatusController extends Controller
{
    public function view()
    {
    	$statuses = Status::all();
    	return view('status.viewStatus',compact('statuses'));
    }

    public function create()
    {
    	$statuses = Status::all();
    	return view('status.createStatus',compact('statuses'));
    }

    public function store(Request $request)
    {
        $validationRule = [
            'code' => 'required',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

    	$status = new Status;
        $status->status_code = $request->code;
        $status->status_name = $request->name;
        $status->status_description = $request->description;
        $status->save();
        session(['successStatus' => 'Successfully create status']);
        return response()->json(array('success' => true));
    }
     
    public function edit($id)
    {
    	$status = Status::find(decrypt($id));
        return view('status.editStatus',compact('status'));
    }

    public function update($id,Request $request)
    {
        $validationRule = [
            'code' => 'required',
            'name' => 'required',
            'description' => 'required',
        ];

        $validationMessage = [
            'code.required' => 'Field code is required',
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

    	$status = Status::find(decrypt($id));
        $status->status_code = $request->code;
    	$status->status_name = $request->name;
    	$status->status_description = $request->description;
        $status->save();
        session(['successStatus' => 'Successfully update status']);
        return response()->json(array('success' => true));        
    }
    
    public function delete(Request $request)
    {
    	$status = Status::find(decrypt($request->id));

        try {
            $status->delete();
            session(['successStatus' => 'Successfully remove status']);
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
       $status = Status::find(decrypt($request->id));

        $status->isActive = $request->status;

        try {
                $status->save();
                session(['successStatus' => 'Successfully update status']);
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
