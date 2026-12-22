<?php

use App\Models;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Model\RoleHasPermission;

class ModelsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (strcasecmp(env('DB_CONNECTION'), 'mysql') == 0) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        if(Schema::hasTable('role_has_permissions')) {
            $role_has_permissions = RoleHasPermission::all();
        }
        $roles = Role::all();
        foreach($roles as $role) {
            $role->syncPermissions();
        }
        Permission::truncate();
        Models::truncate();

        $id = 1;
        $components_no = 1;
        $components = ['User Management','Pre-settings','Academic Calendar','Space Management','Timetable Management','Examination Management','Report Management'];
        $component_icon = [
            'User Management' => 'fa-user',
            'Pre-settings' => 'fa-map',
            'Academic Calendar' => 'fa-calendar',
            'Space Management' => 'fa-building',
            'Timetable Management' => 'fa-calendar-o',
            'Examination Management' => 'fa-graduation-cap',
            'Report Management' => 'fa-tasks'
        ];

        $sub_components = [];
        array_push($sub_components,['sub_components_name'=>'System Roles','sub_components'=>'systemroles','route'=>'role.list','icon'=>'fa-cog','components_no'=> 1]);
        array_push($sub_components,['sub_components_name'=>'Users','sub_components'=>'users','route'=>'viewuser','icon'=>'fa-users','components_no'=> 1]);
        array_push($sub_components,['sub_components_name'=>'Access Rights','sub_components'=>'accessrights','route'=>'','icon'=>'','components_no'=> 1]);
        array_push($sub_components,['sub_components_name'=>'Impersonate','sub_components'=>'impersonate','route'=>'','icon'=>'','components_no'=> 1]);
        array_push($sub_components,['sub_components_name'=>'Domain','sub_components'=>'domain','route'=>'viewdomain','icon'=>'fa-globe','components_no'=> 1]);

        array_push($sub_components,['sub_components_name'=>'Class Activity','sub_components'=>'classactivity','route'=>'classactivity.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Teaching & Learning','sub_components'=>'teachinglearning','route'=>'teachinglearning.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Program','sub_components'=>'program','route'=>'program.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Course','sub_components'=>'subject','route'=>'subject.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Study Mode','sub_components'=>'studymode','route'=>'studymode.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Lecturer Track','sub_components'=>'lecturertrack','route'=>'lecturertrack.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Student Groups','sub_components'=>'group','route'=>'group.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Absent Reason','sub_components'=>'absentreason','route'=>'absentreason.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Approval Role','sub_components'=>'approvalrole','route'=>'approvalrole.view','icon'=>'fa-cog','components_no'=> 2]);
        array_push($sub_components,['sub_components_name'=>'Educator','sub_components'=>'educator','route'=>'educator.view','icon'=>'fa-cog','components_no'=> 2]);

        array_push($sub_components,['sub_components_name'=>'Academic Session Group','sub_components'=>'academicsessiongroup','route'=>'academicsessiongroup.view','icon'=>'fa-cog','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Academic Session','sub_components'=>'academicsession','route'=>'academicsession.view','icon'=>'fa-cog','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Activity Action By','sub_components'=>'eventowner','route'=>'vieweventowner','icon'=>'fa-cog','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Academic Activity Type','sub_components'=>'activitytype','route'=>'viewacttype','icon'=>'fa-cog','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Holiday','sub_components'=>'holiday','route'=>'viewholiday','icon'=>'fa-cog','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Calendar Holiday','sub_components'=>'calendarholiday','route'=>'calendarholiday.list','icon'=>'fa-calendar-check-o','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Academic Calendar','sub_components'=>'academiccalendar','route'=>'academiccalendar.list','icon'=>'fa-calendar-minus-o','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Activity Calendar','sub_components'=>'activitycalendar','route'=>'','icon'=>'fa-calendar-minus-o','components_no'=> 3]);
        array_push($sub_components,['sub_components_name'=>'Batch','sub_components'=>'batch','route'=>'batch.view','icon'=>'fa-cog','components_no'=> 3]);

        array_push($sub_components,['sub_components_name'=>'Campus','sub_components'=>'campus','route'=>'campus.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Department','sub_components'=>'zone','route'=>'department.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Building','sub_components'=>'building','route'=>'building.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Level','sub_components'=>'level','route'=>'level.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Room Type','sub_components'=>'roomtype','route'=>'roomtype.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Room Suitability','sub_components'=>'suitability','route'=>'suitability.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Room','sub_components'=>'room','route'=>'room.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Combine Room','sub_components'=>'combineroom','route'=>'combineroom.view','icon'=>'fa-cog','components_no'=> 4]);
        array_push($sub_components,['sub_components_name'=>'Zone','sub_components'=>'buildingzone','route'=>'zone.view','icon'=>'fa-cog','components_no'=> 4]);

        array_push($sub_components,['sub_components_name'=>'Time Slot','sub_components'=>'timeslot','route'=>'timeslot.view','icon'=>'fa-cog','components_no'=> 5]);
        array_push($sub_components,['sub_components_name'=>'Lecturer Configuration','sub_components'=>'lecturerconfig','route'=>'lecturerconfig.view','icon'=>'fa-cog','components_no'=> 5]);
        array_push($sub_components,['sub_components_name'=>'Class','sub_components'=>'class','route'=>'class.view','icon'=>'fa-cog','components_no'=> 5]);
        array_push($sub_components,['sub_components_name'=>'Generate Timetable','sub_components'=>'timetable','route'=>'timetable.view','icon'=>'fa-calendar','components_no'=> 5]);
        array_push($sub_components,['sub_components_name'=>'Constraint Type','sub_components'=>'constrainttype','route'=>'constrainttype.view','icon'=>'fa-cog','components_no'=> 5]);
        array_push($sub_components,['sub_components_name'=>'Constraint','sub_components'=>'constraint','route'=>'constraint.view','icon'=>'fa-cog','components_no'=> 5]);

        array_push($sub_components,['sub_components_name'=>'Exam Time Slot','sub_components'=>'examslot','route'=>'examslot.view','icon'=>'fa-cog','components_no'=> 6]);
        array_push($sub_components,['sub_components_name'=>'Examination Schedule','sub_components'=>'examinationschedule','route'=>'examinationschedule.view','icon'=>'fa-calendar-check-o','components_no'=> 6]);

        array_push($sub_components,['sub_components_name'=>'Timetable Report','sub_components'=>'timetablereport','route'=>'report.view','icon'=>'fa-tasks','components_no'=> 7]);
        array_push($sub_components,['sub_components_name'=>'KS Hour Report','sub_components'=>'ksreport','route'=>'report.viewKS','icon'=>'fa-tasks','components_no'=> 7]);
        array_push($sub_components,['sub_components_name'=>'Room Utilisation Report','sub_components'=>'roomutilisation','route'=>'report.viewRoomUtilisation','icon'=>'fa-tasks','components_no'=> 7]);
        array_push($sub_components,['sub_components_name'=>'Audit Log','sub_components'=>'audittrail','route'=>'audittrail.view','icon'=>'fa-tasks','components_no'=> 7]);
        array_push($sub_components,['sub_components_name'=>'Conflict Report','sub_components'=>'conflictreport','route'=>'report.viewConflictReport','icon'=>'fa-exclamation-triangle','components_no'=> 7]);
        array_push($sub_components,['sub_components_name'=>'Lecturer Workload Report','sub_components'=>'lecturerworkload','route'=>'report.viewLecturerWorkload','icon'=>'fa-users','components_no'=> 7]);

        foreach($components as $component) {
            $sub_component_no = 1;
            foreach($sub_components as $sub_component) {
                if($sub_component['components_no'] == $components_no) {
                    Models::create([
                        'id'=>$id,
                        'module'=>'Administrator',
                        'component_no'=>$components_no,
                        'components'=>$component,
                        'sub_components_no'=>$sub_component_no,
                        'sub_components_name'=>$sub_component['sub_components_name'],
                        'sub_components'=>$sub_component['sub_components'],
                        'route'=>$sub_component['route'],
                        'comp_icon'=>$component_icon[$component],
                        'icon'=>$sub_component['icon']
                    ]);
                    $id++;
                    $sub_component_no++;
                }
            }
            $components_no++;
        }

        if (strcasecmp(env('DB_CONNECTION'), 'mysql') == 0) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
        $this->call(RolesTableSeeder::class);

        if(Schema::hasTable('role_has_permissions') && count($role_has_permissions)!=0) {
            $roles = Role::all();
            foreach($roles as $role) {
                if($role->id != 1 && $role->id != 2) {
                    $rolepermissions = $role_has_permissions->where('role_id',$role->id)->pluck('permission_id');
                    $role->syncPermissions($rolepermissions);
                }
            }
        }
    }
}
