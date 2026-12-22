<?php

use App\Models;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        // create permissions (idempotent)
        foreach (Models::get() as $model) {
            foreach (['view', 'create', 'update', 'delete'] as $action) {
                Permission::firstOrCreate([
                    'name' => $action . '-' . $model->sub_components,
                    'guard_name' => 'web',
                ]);
            }
        }

        $permissions = Permission::get();

        // create roles and assign created permissions
        $role = Role::updateOrCreate([
            'id' => 1,
        ], [
            'name' => 'Admin',
            'description' => 'Admin role',
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($permissions);

        $heaadmin = Role::updateOrCreate([
            'id' => 2,
        ], [
            'name' => 'HEA Administrator',
            'description' => 'HEA Administrator role',
            'guard_name' => 'web',
        ]);

        $heaadmin->syncPermissions($permissions);

        $arcampus = Role::updateOrCreate([
            'id' => 3,
        ], [
            'name' => 'AR Campus',
            'description' => 'AR Campus role',
            'guard_name' => 'web',
        ]);

        $arfaculty = Role::updateOrCreate([
            'id' => 4,
        ], [
            'name' => 'AR Faculty',
            'description' => 'AR Faculty role',
            'guard_name' => 'web',
        ]);

        $lecturer = Role::updateOrCreate([
            'id' => 5,
        ], [
            'name' => 'Lecturer',
            'description' => 'Lecturer role',
            'guard_name' => 'web',
        ]);

        $guest = Role::updateOrCreate([
            'id' => 6,
        ], [
            'name' => 'Guest',
            'description' => 'Guest role',
            'guard_name' => 'web',
        ]);

        $ttcom = Role::updateOrCreate([
            'id' => 7,
        ], [
            'name' => 'Timetable Committee',
            'description' => 'Timetable Committee',
            'guard_name' => 'web',
        ]);

        $this->syncDefaultRolePermissions();
    }

    /**
     * Give non-admin roles sensible baseline access rights if they have none yet.
     * Administrators can adjust these later from Access Rights.
     */
    private function syncDefaultRolePermissions(): void
    {
        $preSettings = ['classactivity', 'teachinglearning', 'program', 'subject', 'studymode', 'lecturertrack', 'group', 'absentreason', 'approvalrole', 'educator'];
        $academicCalendar = ['academicsessiongroup', 'academicsession', 'eventowner', 'activitytype', 'holiday', 'calendarholiday', 'academiccalendar', 'activitycalendar', 'batch'];
        $space = ['campus', 'zone', 'building', 'level', 'roomtype', 'suitability', 'room', 'combineroom', 'buildingzone'];
        $timetable = ['timeslot', 'lecturerconfig', 'class', 'timetable', 'constrainttype', 'constraint'];
        $examination = ['examslot', 'examinationschedule'];
        $reports = ['timetablereport', 'ksreport', 'roomutilisation', 'conflictreport', 'lecturerworkload'];

        $crud = function (array $modules): array {
            $permissions = [];
            foreach ($modules as $module) {
                foreach (['view', 'create', 'update', 'delete'] as $action) {
                    $permissions[] = $action . '-' . $module;
                }
            }
            return $permissions;
        };

        $view = function (array $modules): array {
            return array_map(fn ($module) => 'view-' . $module, $modules);
        };

        $defaults = [
            3 => array_merge($crud($preSettings), $crud($academicCalendar), $crud($space), $crud($timetable), $crud($examination), $view($reports)),
            4 => array_merge($view($preSettings), $view($academicCalendar), $view($space), $crud($timetable), $crud($examination), $view($reports)),
            5 => $view(['academiccalendar', 'calendarholiday', 'class', 'lecturerconfig', 'timetable', 'timetablereport', 'ksreport']),
            6 => $view(['academiccalendar', 'calendarholiday', 'timetable', 'timetablereport', 'ksreport']),
            7 => array_merge($view($preSettings), $view($academicCalendar), $view($space), $crud($timetable), $crud($examination), $view($reports)),
        ];

        foreach ($defaults as $roleId => $permissionNames) {
            $role = Role::find($roleId);

            if (!$role || $role->permissions()->count() > 0) {
                continue;
            }

            $validNames = Permission::whereIn('name', $permissionNames)
                ->where('guard_name', 'web')
                ->pluck('name')
                ->all();

            $role->syncPermissions($validNames);
        }
    }
}
