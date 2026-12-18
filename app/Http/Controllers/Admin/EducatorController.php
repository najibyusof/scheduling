<?php

namespace App\Http\Controllers\Admin;
use App\Model\Educator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;

class EducatorController extends Controller
{
    public function view()
    {
    	$educators = Educator::all();
    	return view('educator.viewEducator',compact('educators'));
    }

    public function create()
    {

    	return view('educator.createEducator');
    }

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

    	$educator = new Educator;
    	$educator->educator_name = $request->name;
    	$educator->educator_description = $request->description;
        $educator->save();

        session(['successStatus' => 'Successfully create lecturer']);
        return response()->json(array('success' => true));
    }
     public function edit($id)
    {
    	$educator = Educator::find(decrypt($id));
        return view('educator.editEducator',compact('educator'));
    }

      public function update($id,Request $request)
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

        $educator = Educator::find(decrypt($id));
        $educator->educator_name = $request->name;
        $educator->educator_description = $request->description;
        $educator->save();

        session(['successStatus' => 'Successfully update lecturer']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
    	$educator = Educator::find(decrypt($request->id));

        try {

            $educator->delete();
            session(['successStatus' => 'Successfully remove lecturer']);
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
         $educator = Educator::find(decrypt($request->id));
         $educator->isActive = $request->status;

        try {
                $educator->save();
                session(['successStatus' => 'Successfully update lecturer status']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
        $educator->save();
    }
}
