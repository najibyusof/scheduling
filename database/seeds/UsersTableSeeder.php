<?php

use App\User;
use App\Model\UserRole;
use App\Model\Zone;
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
        $facultyAccountancy = Zone::where('code', 'AC')->value('id');
        $facultyGraduateBusiness = Zone::where('code', 'AA')->value('id');

        $users = [
            [
                'name' => 'Super Administrator',
                'username' => 'dev',
                'email' => 'superadmin@scheduling.test',
                'role_id' => 1,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@scheduling.test',
                'role_id' => 1,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'HEA Administrator 1',
                'username' => 'heaadmin1',
                'email' => 'heaadmin1@scheduling.test',
                'role_id' => 2,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'HEA Administrator 2',
                'username' => 'heaadmin2',
                'email' => 'heaadmin2@scheduling.test',
                'role_id' => 2,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'AR Campus 1',
                'username' => 'arcampus1',
                'email' => 'arcampus1@scheduling.test',
                'role_id' => 3,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'AR Campus 2',
                'username' => 'arcampus2',
                'email' => 'arcampus2@scheduling.test',
                'role_id' => 3,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'AR Faculty 1',
                'username' => 'arfaculty1',
                'email' => 'arfaculty1@scheduling.test',
                'role_id' => 4,
                'campus_id' => 2,
                'department_id' => $facultyAccountancy,
            ],
            [
                'name' => 'AR Faculty 2',
                'username' => 'arfaculty2',
                'email' => 'arfaculty2@scheduling.test',
                'role_id' => 4,
                'campus_id' => 2,
                'department_id' => $facultyGraduateBusiness,
            ],
            [
                'name' => 'Timetable Committee 1',
                'username' => 'ttcommittee1',
                'email' => 'ttcommittee1@scheduling.test',
                'role_id' => 7,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'Timetable Committee 2',
                'username' => 'ttcommittee2',
                'email' => 'ttcommittee2@scheduling.test',
                'role_id' => 7,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'Guest 1',
                'username' => 'guest1',
                'email' => 'guest1@scheduling.test',
                'role_id' => 6,
                'campus_id' => 2,
                'department_id' => null,
            ],
            [
                'name' => 'Guest 2',
                'username' => 'guest2',
                'email' => 'guest2@scheduling.test',
                'role_id' => 6,
                'campus_id' => 2,
                'department_id' => null,
            ],
        ];

        foreach ($users as $data) {
            $user = User::where('username', $data['username'])->first();

            if (!$user) {
                $user = new User;
                $user->users_id = generateId('US', 'users', 'users_id');
                $user->pwd = bcrypt('password');
            }

            $user->name = $data['name'];
            $user->username = $data['username'];
            $user->email = $data['email'];
            $user->role_id = $data['role_id'];
            $user->current_role = $data['role_id'];
            $user->campus_id = $data['campus_id'];
            $user->current_campus = $data['campus_id'];
            $user->save();

            $userRole = UserRole::where('users_id', $user->users_id)
                ->where('role_id', $data['role_id'])
                ->where('campus_id', $data['campus_id'])
                ->first();

            if ($userRole) {
                $userRole->department_id = $data['department_id'];
                $userRole->save();
            } else {
                UserRole::create([
                    'users_id' => $user->users_id,
                    'role_id' => $data['role_id'],
                    'campus_id' => $data['campus_id'],
                    'department_id' => $data['department_id'],
                ]);
            }

            $user->assignRole($data['role_id']);
        }
    }
}
