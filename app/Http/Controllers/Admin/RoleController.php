<?php

namespace App\Http\Controllers\Admin;

use App\Models;
use App\Model\UserRole;
use App\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;

class RoleController extends Controller
{
    public function view(Request $request)
    {
    	$roles = Role::get();
        $model = Models::where('sub_components','systemroles')->first();
        if ($request->isMethod('POST')) {

            $roles = Role::when($request->rolename, function ($query) use ($request) {
                return $query->where('name', $request->rolename);
            })->when($request->roledescription, function ($query) use ($request) {
                return $query->where('description', $request->roledescription);
            })->when($request->status, function ($query) use ($request) {
                return $query->where('isActive', $request->status);
            })->get();
            $formData['rolename'] = $request->rolename;
            $formData['roledescription'] = $request->roledescription;
            $formData['status'] = $request->status;

            return view('role.systemrole',compact('roles','model','formData'));
        }
		return view('role.systemrole',compact('roles','model'));
    }

    public function create()
    {
        $model = 'systemroles';
        return view('role.newrole',compact('model'));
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

        $duplicateChecker = Role::where("name", "LIKE", "%".$request->name."%")->get();
        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Role already existed.'],
            ), 422);
        }
        else{
            $role = new Role;
            $role->name = $request->name;
            $role->description = $request->description;
            $role->guard_name = 'web';
            $role->save();
            $role->givePermissionTo('view-timetablereport', 'view-ksreport');
        }
        auditTrail('Create','Users Management','Roles',$role->id,$role->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully add role']);
        return response()->json(array('success' => true));
    }

    public function edit($id)
    {
        $model = 'systemroles';
        $role = Role::find(decrypt($id));
        return view('role.editrole', compact('role','model'));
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


        $role = Role::find(decrypt($id));
        $role->name = $request->name;
        $role->description = $request->description;
        $role->save();

        auditTrail('Edit','Users Management','Roles',$role->id,$role->name,Auth::user()->users_id);
        session(['successStatus' => 'Successfully update role']);
        return response()->json(array('success' => true));
    }

    public function delete(Request $request)
    {
    	        $role = Role::find(decrypt($request->id));

        if (!$role) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Role not found.'],
            ), 422);
        }

        if ($role->id == 1) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['The Admin role cannot be deleted.'],
            ), 422);
        }

        $assigned = UserRole::where('role_id', $role->id)->exists()
            || User::where('current_role', $role->id)->orWhere('role_id', $role->id)->exists()
            || $role->users()->exists();

        if ($assigned) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Role is assigned to users and cannot be deleted.'],
            ), 422);
        }

    	try {

            auditTrail('Delete','Users Management','Roles',$role->id,$role->name,Auth::user()->users_id);

            $role->delete();
            session(['successStatus' => 'Successfully remove role']);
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
        $role = Role::find(decrypt($request->id));
        $role->isActive = $request->status;

        try {
                $role->save();

                auditTrail('Edit','Users Management','Access Right',$role->id,$role->name,Auth::user()->users_id);
                session(['successStatus' => 'Successfully update role status']);
                return response()->json(array('success' => true));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    public function viewAccessRight($id)
    {
        $role = Role::find(decrypt($id));
        $models = Models::get();
        $permissions = Permission::get();

        $rp = array();
        foreach ($role->permissions as $rolepermission) {
            array_push($rp, $rolepermission->name);
        }
        $rolepermissions = json_encode($rp);
        return view('role.viewaccessright', compact('role','models','permissions','rolepermissions'));
    }

    public function updateAccessRight(Request $request)
    {
        $role = Role::find(decrypt($request->role_id));

        if (!$role) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Role not found.'],
            ), 422);
        }

        try {
            $permissions = collect($request->get('permissions', []))
                ->filter(function ($name) {
                    return is_string($name) && Permission::where('name', $name)->where('guard_name', 'web')->exists();
                })
                ->unique()
                ->values()
                ->all();

            $role->syncPermissions($permissions);

            auditTrail('Edit','Users Management','Access Right',$role->id,$role->name,Auth::user()->users_id);
            session(['successStatus' => 'Successfully update access right!']);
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
