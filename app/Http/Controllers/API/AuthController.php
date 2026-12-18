<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController;
use Illuminate\Support\Facades\Validator;
use App\User;
use Auth;
use Hash;

class AuthController extends BaseController
{
    public function register(Request $request) {
        $validationRule = [
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'shortname' => 'required|unique:users,shortname'
        ];

        $validationMessage = [
            'name.required' => 'Field name is required',
            'username.required' => 'Field username is required',
            'username.unique' => 'Username already exist',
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
            $user = new User;
            $user->users_id = generateId('US','users','users_id');
            $user->name = $request->name;
            $user->username = $request->username;
            $user->shortname = $request->shortname;
            $user->grade = $request->grade;
            $user->pwd = Hash::make($request->username);
            $user->save();

        }
        $success['token'] = $user->createToken('Laravel Password Grant Client')->accessToken;
        $success['name'] = $user->name;
        return response(['success'=>$success],200);
    }

    public function login(Request $request) {
        $user = User::where('username', $request->username)->first();

        if ($user) {

            if (Hash::check($request->password, $user->pwd)) {
                $token = $user->createToken('Laravel Password Grant Client')->accessToken;
                $response = ['token' => $token];
                return response($response, 200);
            } else {
                $response = "Password missmatch";
                return response($response, 422);
            }

        } else {
            $response = 'User does not exist';
            return response($response, 422);
        }
    }

    public function logout(Request $request) {
        $token = $request->user()->token();
        $token->revoke();

        $response = 'You have been succesfully logged out!';
        return response($response, 200);
    }
}
