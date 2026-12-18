<?php

namespace App\Http\Controllers\Admin;
use App\Model\ApprovalRole;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;

class ApprovalRoleController extends Controller
{
    public function view()
    {
    	$approvalroles = ApprovalRole::all();
    	return view('approvalrole.view_approval_role',compact('approvalroles'));
    }

    public function create()
    {

    	return view('approvalrole.create_approval_role');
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

        $approvalrole = new ApprovalRole;
        $approvalrole->approval_role_name = $request->name;
        $approvalrole->approval_role_description = $request->description;
        $approvalrole->save();

        session(['successStatus' => 'Successfully add approval role']);
        return response()->json(array('success' => true));
    }
     public function edit($id)
    {
    	$approvalrole = ApprovalRole::find(decrypt($id));
        return view('approvalrole.edit_approval_role',compact('approvalrole'));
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

    	$approvalrole = ApprovalRole::find(decrypt($id));
       	$approvalrole->approval_role_name = $request->name;
    	$approvalrole->approval_role_description = $request->description;
        $approvalrole->save();

        session(['successStatus' => 'Successfully update approval role']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
    	$approvalrole = ApprovalRole::find(decrypt($request->id));

        try {

            $approvalrole->delete();
            session(['successStatus' => 'Successfully remove approval role']);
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
         $approvalrole = ApprovalRole::find(decrypt($request->id));
         $approvalrole->isActive = $request->status;

        try {
                $approvalrole->save();
                session(['successStatus' => 'Successfully update approval role status']);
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
