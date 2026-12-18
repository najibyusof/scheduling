<?php

use App\User;
use App\Model\UserRole;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $userID = generateId('US','users','users_id');
        $user = User::create([
            'users_id' => $userID,
            'name' => 'Super Administrator',
            'username' => 'dev',
            'email' => 'superadmin@akarisoftware.asia',
            'pwd' => bcrypt('password'),
            'role_id'=>1,
            'current_role'=>1,
            'campus_id'=>1,
            'current_campus'=>1
        ]);

        $obj1 = UserRole::create([
            'users_id'=>$userID,
            'role_id'=>1,
            'campus_id'=>1,
        ]);

        $user->assignRole(1);

        $userID = generateId('US','users','users_id');

        $admin = User::create([
            'users_id' => $userID,
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@akarisoftware.asia',
            'pwd' => bcrypt('password'),
            'role_id'=>1,
            'current_role'=>1,
            'campus_id'=>1,
            'current_campus'=>1
        ]);

        $obj1 = UserRole::create([
            'users_id'=>$userID,
            'role_id'=>1,
            'campus_id'=>1,
        ]);

        $admin->assignRole(1);
    }
}
