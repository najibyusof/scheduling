<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Model\UserRole;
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
        $campusCode = Campus::value('code');

        $stagingUsers = [
            [
                'name' => 'Staging Lecturer One',
                'username' => 'stglecturer1',
                'email' => 'stglecturer1@scheduling.test',
                'shortname' => 'STG1',
                'grade' => 'DM52',
                'role' => 'Lecturer',
                'campus_code' => $campusCode,
            ],
            [
                'name' => 'Staging Lecturer Two',
                'username' => 'stglecturer2',
                'email' => 'stglecturer2@scheduling.test',
                'shortname' => 'STG2',
                'grade' => 'DM53',
                'role' => 'Lecturer',
                'campus_code' => $campusCode,
            ],
        ];

        foreach ($stagingUsers as $stagingUser) {
            UserStaging::updateOrCreate(
                ['username' => $stagingUser['username']],
                $stagingUser
            );
        }

        $lecturerRoleId = 5;
        if (!DB::table('roles')->where('id', $lecturerRoleId)->exists()) {
            return;
        }

        $existingUsernames = User::pluck('username');
        $stagings = UserStaging::whereNotIn('username', $existingUsernames)->get();

        foreach ($stagings as $staging) {
            $campus = Campus::where('code', $staging->campus_code)->first();
            $campusId = $campus ? $campus->id : null;
            $userId = generateId('US', 'users', 'users_id');

            $user = new User;
            $user->users_id = $userId;
            $user->name = $staging->name;
            $user->username = $staging->username;
            $user->email = $staging->email;
            $user->shortname = $staging->shortname;
            $user->grade = $staging->grade;
            $user->pwd = bcrypt('password');
            $user->role_id = $lecturerRoleId;
            $user->current_role = $lecturerRoleId;
            $user->campus_id = $campusId;
            $user->current_campus = $campusId;
            $user->save();

            UserRole::create([
                'users_id' => $userId,
                'role_id' => $lecturerRoleId,
                'campus_id' => $campusId,
            ]);

            $user->assignRole($lecturerRoleId);
        }
    }
}
