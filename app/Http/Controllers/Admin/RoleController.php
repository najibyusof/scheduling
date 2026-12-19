<?php

namespace App\Http\Controllers\Admin;

use App\Models;
use App\Support\RbacAccess;
use App\Model\UserRole;
use App\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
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
            $userCounts = RbacAccess::userCounts($roles->pluck('id')->all());

            return view('role.systemrole',compact('roles','model','formData','userCounts'));
        }
        $userCounts = RbacAccess::userCounts($roles->pluck('id')->all());
		return view('role.systemrole',compact('roles','model','userCounts'));
    }

    public function compare(Request $request)
    {
        $roles = Role::with('permissions')->orderBy('id')->get();
        $roleOptions = $roles->map(function ($role) {
            return [
                'role' => $role,
                'coverage' => RbacAccess::coverage($role->permissions->pluck('name')->all()),
            ];
        });

        $selectedIds = collect($request->query('roles', []))
            ->filter(function ($value) {
                return is_string($value) || is_int($value);
            })
            ->map(function ($value) {
                try {
                    return (int) decrypt($value);
                } catch (\Throwable $e) {
                    return null;
                }
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        $selectedIds = array_values(array_intersect($selectedIds, $roles->pluck('id')->all()));
        $selectedRoles = $roles->whereIn('id', $selectedIds)->sortBy(function ($role) use ($selectedIds) {
            return array_search($role->id, $selectedIds, true);
        })->values();

        $errors = [];
        $submitted = $request->query('compare') === '1' || $request->query->has('roles');
        if ($submitted) {
            if ($selectedRoles->count() < 2) {
                $errors[] = 'Choose at least two roles to compare.';
            } elseif ($selectedRoles->count() > 3) {
                $errors[] = 'Choose no more than three roles to compare.';
            }
        }

        $comparison = ($submitted && empty($errors)) ? RbacAccess::compare($selectedRoles) : null;
        $coverageByRole = $roleOptions->mapWithKeys(function ($option) {
            return [$option['role']->id => $option['coverage']];
        });

        return view('role.compareroles', [
            'roleOptions' => $roleOptions,
            'selectedIds' => $selectedIds,
            'selectedRoles' => $selectedRoles,
            'coverageByRole' => $coverageByRole,
            'errors' => $errors,
            'comparison' => $comparison,
        ]);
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

    public function cloneRole(Request $request)
    {
        try {
            $roleId = decrypt($request->input('role_id'));
        } catch (\Throwable $e) {
            return $this->cloneErrorResponse($request, 'Role not found.');
        }

        $role = Role::with('permissions')->find($roleId);
        if (!$role) {
            return $this->cloneErrorResponse($request, 'Role not found.');
        }

        try {
            $newRole = DB::transaction(function () use ($role) {
                $guardName = $role->guard_name ?: 'web';

                $newRole = new Role;
                $newRole->name = $this->cloneRoleName($role->name, $guardName);
                $newRole->description = (string) $role->description;
                $newRole->guard_name = $guardName;
                $newRole->isActive = strtoupper((string) $role->isActive) === 'Y' ? 'Y' : 'N';
                $newRole->save();

                $permissionNames = $role->permissions->pluck('name')->filter()->values()->all();
                if (!empty($permissionNames)) {
                    $newRole->syncPermissions($permissionNames);
                }

                return $newRole;
            });
        } catch (\Throwable $e) {
            return $this->cloneErrorResponse($request, 'Unable to clone role.');
        }

        auditTrail('Create','Users Management','Roles',$newRole->id,$newRole->name,Auth::user()->users_id);
        session(['successStatus' => 'Role cloned. Update the new role below.']);

        $redirect = route('role.edit', encrypt($newRole->id));
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'redirect' => $redirect]);
        }

        return redirect()->to($redirect);
    }

    private function cloneRoleName($sourceName, $guardName)
    {
        $sourceName = trim((string) $sourceName);
        $baseName = preg_replace('/(?: Copy(?: \d+)?)$/', '', $sourceName);
        $baseName = trim((string) $baseName);
        if ($baseName === '') {
            $baseName = $sourceName !== '' ? $sourceName : 'Role';
        }

        $counter = 1;
        while (true) {
            $suffix = $counter === 1 ? ' Copy' : ' Copy ' . $counter;
            $allowedBaseLength = max(0, 50 - mb_strlen($suffix));
            $candidate = rtrim(mb_substr($baseName, 0, $allowedBaseLength)) . $suffix;

            if (!Role::where('name', $candidate)->where('guard_name', $guardName)->exists()) {
                return $candidate;
            }
            $counter++;
        }
    }

    private function cloneErrorResponse(Request $request, $message)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => [$message],
            ), 422);
        }

        return back()->with('errorStatus', $message);
    }

    public function viewAccessRight($id)
    {
        $role = Role::find(decrypt($id));
        $models = Models::get();

        return view('role.viewaccessright', compact('role','models'));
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
