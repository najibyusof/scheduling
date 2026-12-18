<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use Auth;

class LoginController extends Controller
{
    public function login (Request $request) {

        try {
            $tokenParts = explode('.', $request->get('k'));
            $tokenHeader = base64_decode($tokenParts[0]);
            $tokenPayload = base64_decode($tokenParts[1]);
            $jwtHeader = json_decode($tokenHeader);
            $jwtPayload = json_decode($tokenPayload);

            if($jwtHeader->alg != "HS256" || $jwtHeader->typ != "JWT") {
                $response = 'Token is invalid!';
                return response($response, 422);
            }

            $user = User::where('username',$jwtPayload->userlogin)->first();

        } catch (\Exception $e){
            $response = 'Token is invalid!';
            return response($response, 422);
        }

        $curEpoch =  time();
        $iatEpoch = $jwtPayload->iat;
        $expEpoch = $jwtPayload->exp;
        if($curEpoch >= $iatEpoch && $curEpoch <= $expEpoch){
            if($user) {
                Auth::loginUsingId($user->users_id);
                if($user->userrole) {
                    return redirect('/home');
                } else {
                    $userrole = new UserRole;
                    $userrole->users_id = $user->users_id;
                    $userrole->role_id = 6;
                    $userrole->save();

                    $user->assignRole(6);

                    $user->role_id = 6;
                    $user->current_role = 6;
                    $user->save();

                    return redirect('/home');
                }
            } else {
                $response = 'User does not exist.';
                return response($response, 422);
            }
        } else {
            $response = 'Token Expired!';
            return response($response, 422);
        }

        // dd($jwtHeader,$jwtPayload,$user);
    }
}
