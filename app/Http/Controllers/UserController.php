<?php

namespace App\Http\Controllers;

use Validator;
use App\User;
use Spatie\Permission\Models\Role;
use App\Model\State;
use App\Model\Campus;
use App\Model\Zone;
use App\Model\ZoneCampus;
use App\Model\UserRole;
use App\Model\UserStaging;
use App\Models;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Auth;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $model = Models::where('sub_components','users')->first();
        $role = Role::all();
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        if(Auth::user()->rolesession->id == 1 && Auth::user()->rolesession->id == 2){
            $campuses = Campus::orderBy('code','ASC')->get();
            // $departments = Zone::orderBy('code')->get();
        } else {
            $campuses = Campus::where('id',Auth::user()->campussession->id)->orderBy('code')->get();
            // $departments = Zone::where('id',$userrole->department->id)->orderBy('code')->get();
        }

        if($userrole->department_id){
            $departments = Zone::select('id', 'code', 'name')->where('id', $userrole->department_id)->where('isActive', 'Y')->orderBy('code','ASC')->get();
        }else{
            $departments = Zone::select('id','code','name')->where('isActive','Y')->orderBy('code','ASC')->get();
        }

        $userStats = $this->userDirectoryStats();
        $roleFilterRequest = new Request([
            'searchbyfullname' => (string) $request->query('fullname', ''),
            'searchbystaffid' => (string) $request->query('staffid', ''),
            'searchbycampus' => (string) $request->query('campus', ''),
            'searchbygrade' => (string) $request->query('grade', ''),
            'searchbystatus' => (string) $request->query('status', ''),
            'searchbyfaculty' => (string) $request->query('department', ''),
        ]);
        $roleCountData = $this->userRoleCounts($roleFilterRequest, $role);
        $roleCounts = $roleCountData['counts'];
        $roleCountTotal = $roleCountData['total'];
        return view('user.viewUser',compact('campuses','role','model','departments','userrole','userStats','roleCounts','roleCountTotal'));
    }

    private function userDirectoryStats()
    {
        $query = $this->scopedUserQuery();

        return [
            'total' => (clone $query)->count(),
            'active' => (clone $query)->where('isActive', 'Y')->count(),
            'inactive' => (clone $query)->where('isActive', '!=', 'Y')->count(),
            'roles' => Role::count(),
        ];
    }

    private function scopedUserQuery()
    {
        $currentUser = Auth::user();
        $currentRole = $currentUser->rolesession;

        if ($currentRole && in_array((int) $currentRole->id, [1, 2], true)) {
            return User::query();
        }

        $campusId = optional($currentUser->campussession)->id;
        $userrole = UserRole::where('users_id', $currentUser->users_id)
            ->where('role_id', optional($currentRole)->id)
            ->where('campus_id', $campusId)
            ->first();

        if (!$userrole) {
            return User::query()->whereRaw('1 = 0');
        }

        if ($userrole->department_id) {
            $userIds = UserRole::where('campus_id', $campusId)
                ->where('department_id', $userrole->department_id)
                ->pluck('users_id');
        } else {
            $userIds = UserRole::where('campus_id', $campusId)->pluck('users_id');
        }

        return User::query()->whereIn('users_id', $userIds);
    }

    private function applyRoleFilter($users, $roleId)
    {
        return $users->where(function ($query) use ($roleId) {
            $query->where('role_id', $roleId)
                ->orWhere('current_role', $roleId)
                ->orWhereHas('userrole', function ($userroleQuery) use ($roleId) {
                    $userroleQuery->where('role_id', $roleId);
                });
        });
    }

    private function userRoleCounts($request = null, $roles = null)
    {
        $roles = $roles ?? Role::all();
        $base = $this->scopedUserQuery();
        if ($request) {
            $base = $this->applyDirectoryFilters($base, $request, false);
        }

        $counts = [];
        foreach ($roles as $role) {
            $counts[(int) $role->id] = $this->applyRoleFilter(clone $base, $role->id)->count();
        }

        return [
            'counts' => $counts,
            'total' => (clone $base)->count(),
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $userrole = UserRole::where('users_id', Auth::user()->users_id)->where('campus_id', Auth::user()->campussession->id)->where('role_id',Auth::user()->rolesession->id)->first();
        switch (Auth::user()->rolesession->id){
            case 1:
                $roles = Role::orderBy('name','ASC')->get();
                $states = State::all();
                $campus = Campus::orderBy('code','ASC')->get();
                $department = ZoneCampus::with(['zone'=>function($query){$query->select('id','code','name')->where('isActive','Y')->orderBy('code','name','ASC');},'campus'=>function($query){$query->select('id')->where('isActive','Y')->orderBy('code','name','ASC');}])->get();
                break;
            case 2:
                $roles = Role::all();
                $states = State::all();
                $campus = Campus::orderBy('code','ASC')->get();
                $department = ZoneCampus::with(['zone'=>function($query){$query->select('id','code','name')->where('isActive','Y')->orderBy('code','ASC');},'campus'=>function($query){$query->select('id')->where('isActive','Y');}])->get();
                break;
            default:
                if($userrole->department_id){
                    $roles = Role::whereNotIn('id',[1,2,3])->get();
                    $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code','ASC')->get();
                    $states = State::where('id',$campus[0]->state_id)->get();
                    $department = ZoneCampus::with(['zone'=>function($query){$query->select('id','code','name')->where('isActive','Y')->orderBy('code','ASC');},'campus'=>function($query){$query->select('id')->where('isActive','Y')->orderBy('code','ASC');}])->where('zone_id',$userrole->department_id)->get();
                } else {
                    $roles = Role::whereNotIn('id',[1,2])->get();
                    $campus = Campus::where('id',Auth::user()->campussession->id)->orderBy('code','ASC')->get();
                    $states = State::where('id',$campus[0]->state_id)->get();
                    $department = ZoneCampus::with(['zone'=>function($query){$query->select('id','code','name')->where('isActive','Y')->orderBy('code','ASC');},'campus'=>function($query){$query->select('id')->where('isActive','Y')->orderBy('code','ASC');}])->get();
                }
                break;
        }

        $model = 'users';
        return view('user.createUser',compact('roles','states','campus','department','model'));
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
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'shortname' => 'required|unique:users,shortname'
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'username.required' => 'Field Staff ID is required',
            'username.unique' => 'Staff ID already exist',
            'shortname.required' => 'Short name is required',
            'shortname.unique' => 'Short name already exist'
        ];

        $this->validate($request, $validationRule, $validationMessage);

        $duplicateChecker = User::where("name", "LIKE", "%".$request->name."%")
        ->where("username", $request->username)
        ->where("shortname", $request->shortname)
        ->where("grade", $request->grade)
        ->get();

        if(!$duplicateChecker->isEmpty()){
            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['User already existed.'],
            ), 422);
        }
        else{
            $users = new User;
            $users->users_id = generateId('US','users','users_id');
            $users->name = $request->name;
            $users->username = $request->username;
            $users->shortname = $request->shortname;
            $users->grade = $request->grade;
            $users->pwd = Hash::make($request->username);
            $users->save();

            $roles = $request->lstRole;
            $arrRoles = explode("|",$roles);

            for($r=0;$r<count($arrRoles);$r++){
                $temp = explode("~",$arrRoles[$r]);
                $checking = UserRole::where('users_id', $users->users_id)->where('role_id',$temp[0])->where('campus_id',($temp[3]==""? null:$temp[3]))->where('department_id',($temp[5]==""? null:$temp[5]))->get();
                if (!$checking->isEmpty()){
                    return response()->json(array(
                        'success' => false,
                        'message' => 'Error',
                        'errors' => ['Role already exist.'],
                    ), 422);
                }
                else{
                    $userrole = new UserRole;
                    $userrole->users_id = $users->users_id;
                    $userrole->role_id = $temp[0];
                    $userrole->campus_id = ($temp[3]==""? null:$temp[3]);
                    $userrole->department_id = ($temp[5]==""? null:$temp[5]);
                    $userrole->save();
                    $users->assignRole((int) $temp[0]);

                    if ($temp[1]==1){
                        $users->role_id = $temp[0];
                        $users->current_role = $temp[0];
                        $users->save();
                    }

                    if ($temp[4]==1){
                        $users->campus_id = $temp[3];
                        $users->current_campus = ($temp[3]==""? null:$temp[3]);
                        $users->save();
                    }
                }
            }
        }

            $this->syncUserRoles($users->users_id);

            auditTrail('Create','Users Management','Users',$users->users_id,$users->name.' ('.$users->username.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully add user']);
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
        $roles = Role::all();
        $user = User::find(decrypt($id));
        $states = State::select('id','state_code','state_name')->get();
        $campuses = Campus::select('id','code','name','state_id')->where('isActive','=','Y')->orderBy('code','ASC')->get();
        $departments = ZoneCampus::with(['zone'=>function($query){$query->select('id','code','name')->where('isActive','=','Y')->orderBy('code','ASC');},'campus'=>function($query){$query->select('id')->where('isActive','=','Y');}])->get();
        $userroles = UserRole::with('campus')->where('users_id','=',decrypt($id))->get();
        $model = 'users';
        return view('user.editUser',compact('user','userroles','roles','states','campuses','departments','model'));
    }

    public function editProfile($id)
    {
        $roles = Role::all();
    	$user = User::find(decrypt($id));
        $states = State::select('id','state_code','state_name')->get();
        $campuses = Campus::select('id','code','name','state_id')->where('isActive','=','Y')->get();
        $departments = ZoneCampus::with(['zone'=>function($query){$query->select('id','code','name')->where('isActive','=','Y')->orderBy('code','ASC');},'campus'=>function($query){$query->select('id')->where('isActive','=','Y');}])->get();
        $userroles = UserRole::with('campus')->where('users_id','=',decrypt($id))->get();
        return view('user.editUserProfile',compact('user','userroles','roles','states','campuses','departments'));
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
            'name' => 'required',
            'username' => 'required|unique:users,username,'.decrypt($id).',users_id',
            'shortname' => 'required|unique:users,shortname,'.decrypt($id).',users_id'
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'username.required' => 'Field Staff ID is required',
            'username.unique' => 'Staff ID already exist',
            'shortname.required' => 'Short name is required',
            'shortname.unique' => 'Short name already exist'
        ];

        $this->validate($request, $validationRule, $validationMessage);

       	$validator = Validator::make($request->all(), [
            'name' => 'required',
            'username' => Rule::unique('users')->ignore($id, 'users_id'),
            'shortname' => Rule::unique('users')->ignore($id, 'users_id')
        ]);

        try {

            $users = User::find(decrypt($id));
            $users->name = $request->name;
            $users->username = $request->username;
            $users->shortname = $request->shortname;
            $users->grade = $request->grade;
            if($request->password != null)
                $users->pwd = Hash::make($request->password);

            $users->save();

            $ur = UserRole::where('users_id','=',decrypt($id));
            $ur->delete();
            $users->roles()->detach();

            $roles = $request->lstRole;
            $arrRoles = explode("|",$roles);
            for($r=0;$r<count($arrRoles);$r++){
                $temp = explode("~",$arrRoles[$r]);
                $checking = UserRole::where('users_id', decrypt($id))->where('role_id',$temp[0])->where('campus_id',($temp[3]==""? null:$temp[3]))->where('department_id',($temp[5]==""? null:$temp[5]))->get();

                if (!$checking->isEmpty()){
                    return response()->json(array(
        	        	'success' => false,
        	        	'message' => 'Error',
        	        	'errors' => ['Role already exist.'],
        	      	), 422);
                }
                else{
                    $userrole = new UserRole;
                    $userrole->users_id = $users->users_id;
                    $userrole->role_id = $temp[0];
                    $userrole->campus_id = ($temp[3]==""? null:$temp[3]);
                    $userrole->department_id = ($temp[5]==""? null:$temp[5]);
                    if($userrole->role_id==null){
                        return response()->json(array(
            	        	'success' => false,
            	        	'message' => 'Error',
            	        	'errors' => ['No user role being selected.'],
            	      	), 422);
                    }
                    else{
                        $userrole->save();
                    }
                    $users->assignRole((int) $temp[0]);

                    if ($temp[1]==1){
                        $users->role_id = $temp[0];
                        $users->current_role = $temp[0];
                        $users->save();
                    }

                    if ($temp[4]==1){
                        $users->campus_id = ($temp[3]==""? null:$temp[3]);
                        $users->current_campus = ($temp[3]==""? null:$temp[3]);
                        $users->save();
                    }
                }
            }

            $this->syncUserRoles($users->users_id);

            auditTrail('Edit','Users Management','Users',$users->users_id,$users->name.' ('.$users->username.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update user']);
	        return response()->json(array('success' => true));
    	} catch (QueryException $e) {

	    	return response()->json(array(
	        	'success' => false,
	        	'message' => 'Error',
	        	'errors' => ['Unable to edit.'],
	      	), 422);
    	}
    }

    public function updateProfile(Request $request, $id)
    {
        $validationRule = [
            'name' => 'required',
            'username' => 'required|unique:users,username,'.decrypt($id).',users_id',
            'shortname' => 'required|unique:users,shortname,'.decrypt($id).',users_id'
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'username.required' => 'Field username is required',
            'username.unique' => 'Username already exist',
            'shortname.required' => 'Short name is required',
            'shortname.unique' => 'Short name already exist'
        ];
        $checking = User::where("shortname", 'LIKE', '%'.$request->shortname.'%')->get();
        if (!is_null($checking)){
            $i=0;
                foreach($checking as $check){
                    $i++;
                    if ($check->shortname == $request->shortname){
                        if($check->username != $request->username){
                            $request->shortname = $request->shortname.str_pad($i, 3, '0', STR_PAD_LEFT);
                        }
                    }
                }
        }

        $this->validate($request, $validationRule, $validationMessage);

       	$validator = Validator::make($request->all(), [
            'name' => 'required',
            'username' => Rule::unique('users')->ignore($id, 'users_id'),
            'shortname' => Rule::unique('users')->ignore($id, 'users_id')
        ]);

        try {
            $users = User::find(decrypt($id));
            $users->name = $request->name;
            $users->username = $request->username;
            $users->shortname = $request->shortname;
            $users->grade = $request->grade;
            if($request->password != null)
                $users->pwd = Hash::make($request->password);

            $users->save();

            auditTrail('Edit','Users Management','Users',$users->users_id,$users->name.' ('.$users->username.')',Auth::user()->users_id);
            session(['successStatus' => 'Successfully update user']);
	        return response()->json(array('success' => true));
    	} catch (QueryException $e) {

	    	return response()->json(array(
	        	'success' => false,
	        	'message' => 'Error',
	        	'errors' => ['Unable to edit.'],
	      	), 422);
    	}
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request) {
        $role = UserRole::where('users_id','=',decrypt($request->id));
        $role->delete();

        $user = User::find(decrypt($request->id));

	    try {
            $user->roles()->detach();
            auditTrail('Delete','Users Management','Users',$user->users_id,$user->name.' ('.$user->username.')',Auth::user()->users_id);
            $user->delete();
            session(['successStatus' => 'Successfully remove user']);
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
        $validator = Validator::make($request->all(), [
            'id' => 'required|string|max:50',
            'status' => 'required|in:Y,N',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $userId = trim((string) $request->input('id'));

        if ($userId === (string) Auth::user()->users_id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot change your own account status.',
                'errors' => ['You cannot change your own account status.'],
            ], 422);
        }

        $user = $this->scopedUserQuery()
            ->where('users_id', $userId)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No eligible user was found for this action.',
                'errors' => ['No eligible user was found for this action.'],
            ], 422);
        }

        $user->isActive = $request->input('status');

        try {
                $user->save();

                auditTrail('Edit','Users Management','Users',$user->users_id,$user->name.' ('.$user->username.')',Auth::user()->users_id);
                session(['successStatus' => 'Successfully update user status']);
                return response()->json(array(
                    'success' => true,
                    'stats' => $this->userDirectoryStats(),
                ));
        } catch (QueryException $e) {

            return response()->json(array(
                'success' => false,
                'message' => 'Error',
                'errors' => ['Unable to create.'],
            ), 422);
        }
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|string|max:50',
            'status' => 'required|in:Y,N',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $requestedIds = collect($request->input('ids', []))
            ->map(function ($id) {
                return (string) $id;
            })
            ->filter(function ($id) {
                return trim($id) !== '';
            })
            ->unique()
            ->values();

        $status = $request->input('status');
        $currentUserId = (string) Auth::user()->users_id;
        $actorId = Auth::user()->users_id;
        $users = $this->scopedUserQuery()
            ->whereIn('users_id', $requestedIds)
            ->get(['users_id', 'name', 'username'])
            ->reject(function ($user) use ($currentUserId) {
                return (string) $user->users_id === $currentUserId;
            })
            ->values();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No eligible users were found for this action.',
                'errors' => ['No eligible users were found for this action.'],
            ], 422);
        }

        $skipped = $requestedIds->count() - $users->count();

        try {
            DB::transaction(function () use ($users, $status, $actorId) {
                $ids = $users->pluck('users_id')->all();
                $updatedAt = now();
                foreach (array_chunk($ids, 500) as $chunk) {
                    DB::table('users')->whereIn('users_id', $chunk)->update([
                        'isActive' => $status,
                        'updated_at' => $updatedAt,
                    ]);
                }
                $this->insertAuditRowsInChunks($this->buildUserAuditRows($users, 'Edit', $actorId));
            });
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to update selected users.',
                'errors' => ['Unable to update selected users.'],
            ], 422);
        }

        $affected = $users->count();
        $verb = $status === 'Y' ? 'activated' : 'deactivated';
        $message = $affected.' '.($affected === 1 ? 'user' : 'users').' '.$verb.'.';
        if ($skipped > 0) {
            $message .= ' '.$skipped.' skipped.';
        }

        return response()->json([
            'success' => true,
            'affected' => $affected,
            'skipped' => $skipped,
            'message' => $message,
            'stats' => $this->userDirectoryStats(),
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $requestedIds = collect($request->input('ids', []))
            ->map(function ($id) {
                return (string) $id;
            })
            ->filter(function ($id) {
                return trim($id) !== '';
            })
            ->unique()
            ->values();

        $currentUserId = (string) Auth::user()->users_id;
        $actorId = Auth::user()->users_id;
        $users = $this->scopedUserQuery()
            ->whereIn('users_id', $requestedIds)
            ->get(['users_id', 'name', 'username'])
            ->reject(function ($user) use ($currentUserId) {
                return (string) $user->users_id === $currentUserId;
            })
            ->values();

        if ($users->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No eligible users were found for this action.',
                'errors' => ['No eligible users were found for this action.'],
            ], 422);
        }

        $skipped = $requestedIds->count() - $users->count();

        try {
            DB::transaction(function () use ($users, $actorId) {
                $ids = $users->pluck('users_id')->all();
                $modelType = (new User)->getMorphClass();
                $this->insertAuditRowsInChunks($this->buildUserAuditRows($users, 'Delete', $actorId));
                foreach (array_chunk($ids, 500) as $chunk) {
                    UserRole::whereIn('users_id', $chunk)->delete();
                    DB::table('model_has_roles')
                        ->where('model_type', $modelType)
                        ->whereIn('model_id', $chunk)
                        ->delete();
                    DB::table('users')->whereIn('users_id', $chunk)->delete();
                }
            });
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to delete selected users.',
                'errors' => ['Unable to delete selected users.'],
            ], 422);
        }

        $affected = $users->count();
        $message = $affected.' '.($affected === 1 ? 'user' : 'users').' deleted.';
        if ($skipped > 0) {
            $message .= ' '.$skipped.' skipped.';
        }

        return response()->json([
            'success' => true,
            'affected' => $affected,
            'skipped' => $skipped,
            'message' => $message,
            'stats' => $this->userDirectoryStats(),
        ]);
    }

    private function buildUserAuditRows($users, $action, $actorId)
    {
        $firstAuditId = generateId('AT', 'audit_trails', 'audit_trail_id');
        $prefix = substr($firstAuditId, 0, -5);
        $sequence = (int) substr($firstAuditId, -5);
        $timestamp = now();
        $rows = [];

        foreach ($users as $user) {
            $name = $user->name.' ('.$user->username.')';
            $auditId = $prefix.str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
            $sequence++;
            $rows[] = [
                'audit_trail_id' => $auditId,
                'audit_trail_module' => 'Users Management',
                'audit_trail_component' => 'Users',
                'audit_trail_action' => $action,
                'audit_trail_data_id' => $user->users_id,
                'audit_trail_data_name' => $name,
                'audit_trail_desc' => $action.' row '.$name.' with id '.$user->users_id.' on Users (Users Management)',
                'users_id' => $actorId,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        return $rows;
    }

    private function insertAuditRowsInChunks(array $rows)
    {
        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('audit_trails')->insert($chunk);
        }
    }

    public function getCampusInfo($id, $roleID){
        $states = State::all();
        $campuses = Campus::orderBy('code','ASC')->get();
        $departments = Zone::orderBy('code','ASC')->get();
        $roles = UserRole::where('users_id','=',$id)->where('role_id','=',$roleID)->get();
        $stateStatus = '';

        $tree = '<ul id="tree1">';

        foreach ($states as $state){
            $stateStatus = '';
            foreach ($roles as $role){
                if ($role->campus->state->state_id==$state->id){
                    $stateStatus = 'checked';
                }
            }
            $tree .= '<li><input type="checkbox" name="chkState" id="chkState[]" value="'.$state->id.'|'.$state->state_name.'" onclick="chkAllCampus(this, \''.$state->id.'\')" '.$stateStatus.'>&nbsp;&nbsp;<a href="#">'.$state->state_name.'</a>';
            if (count($state->campus)){
                $tree .= '<ul>';
                foreach ($campuses as $campus){
                    $campusStatus = '';
                    foreach ($roles as $role){
                        if ($role->campus_id==$campus->id){
                            $campusStatus = 'checked';
                        }
                    }
                    if ($campus->state_id==$state->id){
                        $tree .= '<li><input type="checkbox" name="chkCampus" id="chkCampus_state'.$state->id.'" value="'.$campus->id.'|'.$campus->name.'" onclick="chkAllDepartment(this, \''.$campus->id.'\')" '.$campusStatus.'>&nbsp;&nbsp;<a href="#">'.$campus->code.' - '.$campus->name.'</a>&nbsp;&nbsp;<input type="radio" name="radCampus">';
                        if (count($campus->zone)){
                            $tree .= '<ul>';
                            foreach ($departments->sortBy('code') as $department){
                                $departmentStatus = '';
                                foreach ($roles as $role){
                                    if ($role->department_id==$department->id){
                                        $departmentStatus = 'checked';
                                    }
                                }
                                if ($department->sortBy('code')->campus_id==$campus->id){
                                    $tree .= '<li><input type="checkbox" name="chkDepartment" id="chkDepartment_campus'.$campus->id.'" value="'.$state->id.'|'.$state->state_name.'|'.$campus->id.'|'.$campus->name.'|'.$department->id.'|'.$department->name.'" '.$departmentStatus.'>&nbsp;&nbsp;<a href="#">'.$department->code.' - '.$department->name.'</a></li>';
                                }
                            }
                            $tree .= '</ul>';
                        }
                    }
                }
                $tree .= '</ul>';
            }
        }
        $tree .= '</ul>';

        return $tree;
    }

    public function searchRoleModal($id,$roleid,$type){
        $userroles = UserRole::where('users_id','=',$id)->get();
        $url = 'user.addRoleModal';
        $data = [];
        foreach($userroles as $ur){
            $data[] = $ur->role_id;
        }

        $roles = Role::whereNotIn('id',$data)->get();
        if ($roleid!=0){
            $roles = Role::where('id','=',$roleid)->get();
        }

        $campuses = Campus::all();
        $departments = Zone::all();
        $tree = $this->getCampusInfo($id,$roleid);

        if($type==1){
            $url = 'user.editRoleModal';
        }

        return \View::make($url,compact('roles','campuses','departments','tree'))->render();
    }

    public function viewUserRole(Request $request){
        $data = UserRole::with('roles','campus','department','campus.state')->when($request->get('id'), function ($query) use ($request) {
            return $query->where('users_id','=',decrypt($request->get('id')));
        });

        if($request->ajax() && $request->has('src') && $request->get('src') == "datatable"){
            $total = UserRole::count();
            $filtered = $data->count();

            $data = $data->limit($this->datatableLength($request))->offset($this->datatableStart($request))->get();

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

    public function deleteUserRole(Request $request, $id){
        $roles = (array) $request->lstRole;
        $userIds = UserRole::whereIn('id', $roles)->pluck('users_id')->unique();
        UserRole::whereIn('id', $roles)->delete();

        foreach ($userIds as $userId) {
            $this->syncUserRoles($userId);
        }

        session(['successStatus' => 'Successfully remove user role']);

        return response()->json(['message' => 'Successfully remove role!']);
    }

    public function updateRole(Request $request,$id){
        $roleID = $request->roleID;
        $tmpRole = UserRole::where('users_id','=',$id)->where('role_id','=',$roleID);
        $tmpRole->delete();
        $roles = json_decode($request->lstRole, true);

        if (is_array($roles)) {
            foreach($roles as $urole){
                $userrole = new UserRole;
                $userrole->users_id = $id;
                $userrole->role_id = $roleID;
                $userrole->campus_id = $urole['campus_id'];
                $userrole->department_id = $urole['department_id'];
                $userrole->save();
            }
        }

        $this->syncUserRoles($id);

        return response()->json(['message' => 'Successfully update role!']);
    }

    public function changeRole(Request $request){
        $user = Auth::user();
        $roleId = (int) $request->role;
        $campusId = $request->campus;
        $role = Role::find($roleId);

        if (!$role || strtoupper((string) $role->isActive) !== 'Y') {
            return response()->json(['message' => 'Role is inactive.'], 422);
        }

        $assigned = UserRole::where('users_id', $user->users_id)
            ->where('role_id', $roleId)
            ->when($campusId !== null && $campusId !== '', function ($query) use ($campusId) {
                return $query->where('campus_id', $campusId);
            })
            ->first();

        if (!$assigned || !$user->roles()->where('roles.id', $roleId)->exists()) {
            return response()->json(['message' => 'Role is not assigned to your account.'], 403);
        }

        $user->current_role = $roleId;
        $user->current_campus = $assigned->campus_id;
        $user->save();

        return response()->json(['message' => 'Successfully change role!']);
    }

    private function syncUserRoles($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return;
        }

        $userRoles = UserRole::where('users_id', $userId)->get();
        $roleIds = $userRoles->pluck('role_id')->filter()->map(function ($id) {
            return (int) $id;
        })->unique()->values()->all();

        $user->syncRoles($roleIds);

        if (empty($roleIds)) {
            $user->role_id = null;
            $user->current_role = null;
            $user->current_campus = null;
            $user->save();
            return;
        }

        if (!in_array((int) $user->current_role, $roleIds, true)) {
            $first = $userRoles->first();
            $user->role_id = $first->role_id;
            $user->current_role = $first->role_id;
            $user->current_campus = $first->campus_id;
            $user->save();
        }
    }

    private function applyDirectoryFilters($users, Request $request, $includeRole = true)
    {
        if ($request->searchbyfullname!=""){
            $users->where('name','like','%'.$request->searchbyfullname.'%');
        }
        if ($request->searchbystaffid!=""){
            $users->where('username','like','%'.$request->searchbystaffid.'%');
        }
        if ($request->searchbycampus!=""){
            $users->whereHas('userrole',function($que)use($request){
                return $que->where('campus_id',$request->searchbycampus);
            });
        }
        if ($request->searchbygrade!=""){
            $users->where('grade','like','%'.$request->searchbygrade.'%');
        }
        if ($request->searchbystatus!=""){
            $users->where('isActive',$request->searchbystatus);
        }
        if ($includeRole && $request->searchbyrole!=""){
            $users = $this->applyRoleFilter($users, $request->searchbyrole);
        }
        if ($request->searchbyfaculty!=""){
            $users->whereHas('userrole',function($que)use($request){
                return $que->where('department_id',$request->searchbyfaculty);
            });
        }

        return $users;
    }

    public function listuser(Request $request){
        $searchValue = $_POST['search']['value'];
        $columnIndex = $_POST['order'][0]['column'];
        $columnName = $_POST['columns'][$columnIndex]['data'];
        $columnSortOrder = $_POST['order'][0]['dir'];

        $users = $this->scopedUserQuery()->with('roles');

        //Datatable Search
        if ($searchValue){
            $users->where('name','like','%'.$searchValue.'%')
            ->orWhere('username','like','%'.$searchValue.'%')
            ->orWhere('shortname','like','%'.$searchValue.'%')
            ->orWhere('grade','like','%'.$searchValue.'%');
        }

        $users = $this->applyDirectoryFilters($users, $request);

        $total = $users->count();
        $data = $users->offset($this->datatableStart($request))->limit($this->datatableLength($request))->orderby($columnName,$columnSortOrder)->get();

        return response()->json([
            'data' => $data ,
            'recordsTotal' =>  $total,
            'recordsFiltered' => $total ,
            'draw' => $request->draw
        ]);
    }

    public function roleCounts(Request $request)
    {
        $roleCountData = $this->userRoleCounts($request);

        return response()->json([
            'success' => true,
            'counts' => $roleCountData['counts'],
            'total' => $roleCountData['total'],
        ]);
    }

    public function matchingUserIds(Request $request)
    {
        $currentUserId = (string) Auth::user()->users_id;
        $ids = $this->applyDirectoryFilters($this->scopedUserQuery(), $request)
            ->orderBy('users_id')
            ->pluck('users_id')
            ->map(function ($id) {
                return (string) $id;
            })
            ->reject(function ($id) use ($currentUserId) {
                return $id === $currentUserId;
            })
            ->values();

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'count' => $ids->count(),
        ]);
    }

    public function impersonate($id){
        $user = User::find(decrypt($id));

        if (!$user || strtoupper((string) $user->isActive) !== 'Y') {
            abort(404);
        }

        $role = $user->rolesession;
        if (!$role || strtoupper((string) $role->isActive) !== 'Y') {
            abort(403, 'Target user has an inactive role.');
        }

        Auth::logout();
        Auth::loginUsingId($user->users_id);
        return redirect('/home');
    }

    public function syncUserData(){
        if (!integrationEnabled('integration_data_sync_enabled')){
            return response()->json([
                'datacount' => 0,
                'success' => false,
                'message' => 'Data synchronization is disabled.'
            ], 422);
        }
        //ini_set('max_execution_time', 1800);
        try{
            $users = User::select('username')->get();
            $stagings = UserStaging::whereNotIn('username',$users->pluck('username'))->get();

            if (sizeof($stagings)>0){
                $shortname = '';
                foreach ($stagings as $staging){
                    $chk = User::where('username',$staging->username)->first();
                    if ($chk==""){
                        $sn = User::where('shortname',$staging->shortname)->first();
                        $campus = Campus::where('code',$staging->campus_code)->select('id')->first();

                        if($sn!='' || $staging->shortname==''){
                            $shortname = $this->generateShortName($staging->name);
                        } else {
                            $shortname = $staging->shortname;
                        }

                        $newuser = new User;
                        $newuser->users_id = generateId('US','users','users_id');
                        $newuser->name = $staging->name;
                        $newuser->username = $staging->username;
                        $newuser->shortname = $shortname;
                        $newuser->grade = $staging->grade;
                        $newuser->pwd = Hash::make($staging->username);
                        $newuser->role_id = 5;
                        $newuser->current_role = 5;
                        if ($campus!=""){
                            $newuser->campus_id = $campus->id;
                            $newuser->current_campus = $campus->id;
                        }                    
                        $newuser->save();

                        $userrole = new UserRole;
                        $userrole->users_id = $newuser->users_id;
                        $userrole->role_id = 5;
                        if ($campus!=""){
                            $userrole->campus_id = $campus->id;
                        }
                        $userrole->save();
                        
                        $newuser->assignRole(5);
                    }
                }
            }

            $deactivate = $this->deactivateUserStaging();
            $emptyShortname = $this->updateShortName();
            // $emptyShortname = 0;
            $datacount = $deactivate + $emptyShortname + $stagings->count();
            $returnMessage = "";

            if($datacount>0){
                $returnMessage = $stagings->count().' new users created. '.$deactivate.' existing users deactivated. '.$emptyShortname.' empty user shortname updated.';
            } else {
                $returnMessage = "No new data found to synchronize";
            }

            return response()->json([
                'datacount' => $datacount,
                'success' => true,
                'message' => $returnMessage
            ]);
        } catch (\Exception $ex){
            return response()->json([
                'datacount' => 0,
                'success' => false,
                'message' => 'Error while synchronizing data.'
            ]);
        }
    }

    public function deactivateUserStaging(){
        try{
            $stagings = UserStaging::select('username')->distinct()->get();
            $users = User::whereNotIn('username',$stagings->pluck('username'))->where('username','!=','dev')->where('username','!=','admin')->where('isActive','Y')->get();

            foreach ($users as $user){
                $updated = User::find($user->users_id);
                $updated->isActive = 'N';
                $updated->save();
            }

            return $users->count();
        } catch (\Exception $ex) {
            return 0;
        }
    }

    public function updateShortName(){
        try{
            $snes = User::select('users_id','name')->whereNull('shortname')->orWhere('shortname','')->get();
            foreach($snes as $sne){
                $sn = $this->generateShortName($sne->name);
                $updated = User::find($sne->users_id);
                $updated->shortname = $sn;
                $updated->save();
            }

            return $snes->count();
        } catch (\Exception $ex) {
            return 0;
        }
    }

    public function generateShortName($fname){
        $sn = $fname;
        if ($fname==""){
            return $sn;
        } else {
            $arr = explode(" ",$fname);
            if(sizeof($arr)==1){
                $a = 3;
                $b = 2;
                $sn = substr($fname,0,$a);
                $found=true;
                while($found){
                    $result = User::where('shortname',$sn)->first();
                    if ($result==""){
                        $found=false;
                    } else {
                        $a++;
                        if (strlen($fname)>=$a){
                            if ($a>10){
                                $b++;
                                if ($b<10 && strlen($fname)>=$b){
                                    $c=-($b);
                                    $sn = substr($fname,$c);
                                } else {
                                    $sn = "";
                                    $found=false;
                                }
                            } else {
                                $sn = substr($fname,0,$a);
                            }
                        } else {
                            $b++;
                            if ($b<10 && strlen($fname)>=$b){
                                $c=-($b);
                                $sn = substr($fname,$c);
                            } else {
                                $sn = "";
                                $found=false;
                            }
                        }
                    }
                }
            } else {
                $sfname = str_replace(' ', '', $fname);
                $sn = "";
                $sna = "";
                for($z=0;$z<sizeof($arr);$z++){
                    $sna .= substr($arr[$z],0,1);
                }
                $psn = $sna;

                $y=0;
                if (strlen($sna)<3){
                    while (strlen($psn)<3){
                        $y++;
                        $temp = substr($sfname,0,$y);
                        $psn = $sna.$temp;
                    }
                    $sn = $psn;
                } else {
                    $sn = $psn;
                }

                $found=true;
                while($found){                    
                    $result = User::where('shortname',$sn)->first();
                    if ($result==""){
                        $found=false;
                    } else {
                        $y++;
                        if (strlen($sfname)>=$y && strlen($sn)<10){
                            $temp = substr($sfname,0,$y);
                            $sn = $psn.$temp;
                            if (strlen($sn)>10){
                                $temp = rand(1,99);
                                $sn = $psn.$temp;
                            }
                        } else {
                            $temp = rand(1,99);
                            $sn = $psn.$temp;
                        }
                    }
                }
            }
        }

        return $sn;
    }
}
