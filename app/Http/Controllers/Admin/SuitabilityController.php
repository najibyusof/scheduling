<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Suitability;
use Auth;

class SuitabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $suitabilities = Suitability::all();
        $model = 'suitability';
        return view('suitability.viewSuitability', compact('suitabilities','model'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $model = 'suitability';
        return view('suitability.createSuitability', compact('model'));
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
            'name' => 'required|unique:suitability,name',
            'description' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'name.unique' => 'Name already exists!',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = Suitability::where("name", "LIKE", "%".$request->name."%")
		->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Room suitability already existed.'],
            ), 422);
        }
        else{
            $suitability = new Suitability;
            $suitability->name = $request->name;
            $suitability->description = $request->description;
        }

        try{
            $suitability->save();
        }catch (\Exception $e){
            \Log::error($e);
            return response()->json([
                'message'=> 'Cannot save data. Please contact your system administrator'],500);
        }

        auditTrail('Create','Space Management','Room Suitability',$suitability->id,$suitability->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully create suitability']);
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
        $suitability = Suitability::find(decrypt($id));
        $model = 'suitability';
        return view('suitability.editSuitability', compact('suitability','model'));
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
            'name' => 'required|unique:suitability,name,'.decrypt($id),
            'description' => 'required',
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'description.required' => 'Field description is required',
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $suitability = Suitability::find(decrypt($id));
        $suitability->name = $request->name;
        $suitability->description = $request->description;
        $suitability->save();

        auditTrail('Edit','Space Management','Room Suitability',$suitability->id,$suitability->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update suitability']);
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
        $suitability = Suitability::find(decrypt($request->id));
        auditTrail('Delete','Space Management','Room Suitability',$suitability->id,$suitability->name,Auth::user()->users_id);
        $suitability->delete();
        session(['successStatus' => 'Successfully remove suitability']);
        return response()->json(array('success' => true));
    }

    public function updateStatus(Request $request)
    {
       $suitability = Suitability::find(decrypt($request->id));
       $suitability->isActive = $request->status;
       auditTrail('Edit Status','Space Management','Room Suitability',$suitability->id,$suitability->name,Auth::user()->users_id);
       $suitability->save();
       session(['successStatus' => 'Successfully update suitability status']);
       return response()->json(array('success' => true));
    }
}
