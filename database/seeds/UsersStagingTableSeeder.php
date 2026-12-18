<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Model\UserStaging;
use App\Model\Campus;

class UsersStagingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $temp1 = User::select('username');
        foreach (UserStaging::whereNotIn('username',$temp1->pluck('username'))->get() as $userstaging){
            $userID = generateId('US','users','users_id');
            if ($userstaging->campus_code!=null && $userstaging->campus_code!='-'){
                $campus = Campus::where('code',$userstaging->campus_code)->get();
                if (sizeof($campus)>0){
                    $user = User::create([
                        'users_id' => $userID,
                        'name' => $userstaging->name,
                        'username' => $userstaging->username,
                        'email' => $userstaging->username.'@uitm.edu.my',
                        'pwd' => bcrypt('password'),
                        'role_id'=>5,
                        'current_role'=>5,
                        'campus_id'=>$campus[0]->id,
                        'current_campus'=>$campus[0]->id
                    ]);
                }
            }
        };
    }
}
