<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Constraint;
use App\Model\ConstraintType;
use App\Helpers;
use Validator;

class ConstraintController extends Controller
{
    public function view(){
        $constraints = Constraint::all();
        return view('constraint.viewConstraint', compact('constraints'));
    }

    public function edit($id)
    {
        $constraints = Constraint::find(decrypt($id));
        $constraintTypes = ConstraintType::all();
        return view('constraint.editConstraint',compact('constraints','constraintTypes'));
    }

    public function create(){
    	$constraintTypes = ConstraintType::get();
    	return view('constraint.createConstraint',compact('constraintTypes'));	
    }

    public function store(Request $request){
    	$constraint = new Constraint;
        $constraint->constraint_id = generateId('CT','constraint','constraint_id');
    	$constraint->constraint_name = $request->name;
    	$constraint->constraint_description = $request->description;
    	$constraint->constraint_function_name = $request->functionName;
    	$constraint->constraint_type_id = $request->constraintType;

    	
    	$validator = Validator::make($request->all(), [
            'name' => 'required',
            'functionName' => 'required',
            'constraintType' => 'required',
        ]);

        if($validator->fails())
        {
            if($request->ajax())
            {
                return response()->json(array(
                    'success' => false,
                    'message' => 'There are incorect values in the form!',
                    'errors' => $validator->getMessageBag()->toArray()
                ), 422);
            }

            $this->throwValidationException(
                $request, $validator
            );

        } 
        else {
            try {
                $constraint->save();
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

    public function update($id, Request $request){
    	$constraint = Constraint::find(decrypt($id));
    	$constraint->constraint_name = $request->name;
    	$constraint->constraint_description = $request->description;
    	$constraint->constraint_function_name = $request->functionName;
    	$constraint->constraint_type_id = $request->constraintType;

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'functionName' => 'required',
            'constraintType' => 'required',
        ]);

        if($validator->fails())
        {
            if($request->ajax())
            {
                return response()->json(array(
                    'success' => false,
                    'message' => 'There are incorect values in the form!',
                    'errors' => $validator->getMessageBag()->toArray()
                ), 422);
            }

            $this->throwValidationException(
                $request, $validator
            );

        } else {
            try {
                $constraint->save();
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

    public function updateStatus(Request $request){
    	$constraint = Constraint::find(decrypt($request->id));

        if($request->status == "true")
            $constraint->isActive = 'N';
        else
            $constraint->isActive = 'Y';

        try {
                $constraint->save();
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
        $constraint->save();
    }

    public function delete(Request $request)
    {
    	$constraint = Constraint::find(decrypt($request->id));
        try {

            $constraint->delete();
            return response()->json(array('success' => true));

        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to delete.'],
            ), 422);
        }
    }
}
