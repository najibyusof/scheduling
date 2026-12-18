<?php

namespace App\Http\Controllers\Admin;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\ConstraintType;
use Validator;

class ConstraintTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        $constrainttypes = ConstraintType::all();
        return view('constrainttype.viewConstraintType',compact('constrainttypes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        return view('constrainttype.createConstraintType');
    }

    /**
     * Store a newly created resource in storage.
     * 
     */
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

        $constrainttype = new ConstraintType;
        $constrainttype->constraint_type_name = $request->name;
        $constrainttype->constraint_type_description = $request->description;
        $constrainttype->save();
        session(['successStatus' => 'Successfully add constraint type']);
        return response()->json(array('success' => true));
    }

    
    /**
     * Show the form for editing the specified resource.
     *
     */
    public function edit($id)
    {
        $constrainttype = ConstraintType::find(decrypt($id));
        return view('constrainttype.editConstraintType',compact('constrainttype'));
    }

    /**
     * Update the specified resource in storage.
     *
     */
    public function update(Request $request, $id)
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

        $constrainttype = ConstraintType::find(decrypt($id));
        $constrainttype->constraint_type_name = $request->name;
        $constrainttype->constraint_type_description = $request->description;
        $constrainttype->save();
        session(['successStatus' => 'Successfully update constraint type']);
        return response()->json(array('success' => true));
    }

    /**
     * Remove the specified resource from storage.
     *
     */
    public function delete(Request $request)
    {
        $constrainttype = ConstraintType::find(decrypt($request->id));

        try {
            $constrainttype->delete();
            session(['successStatus' => 'Successfully remove constraint type']);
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
     * Update the specified resource status
     *
     */
     public function updateStatus(Request $request)
    {
        $constrainttype = ConstraintType::find(decrypt($request->id));

        $constrainttype->isActive = $request->status;

        try {
            $constrainttype->save();
            session(['successStatus' => 'Successfully update status constraint type']);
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
