<?php

namespace Tests\Feature;

use App\Models;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminPageHttpTest extends TestCase
{
    /** Main admin list page route name => permission module. */
    private const PAGES = [
        'campus.view' => 'campus',
        'zone.view' => 'zone',
        'building.view' => 'building',
        'level.view' => 'level',
        'suitability.view' => 'suitability',
        'roomtype.view' => 'roomtype',
        'buildingzone.view' => 'buildingzone',
        'academicsessiongroup.view' => 'academicsessiongroup',
        'constrainttype.view' => 'constrainttype',
        'examslot.view' => 'examslot',
        'timeslot.view' => 'timeslot',
        'approvalrole.view' => 'approvalrole',
        'classactivity.view' => 'classactivity',
        'teachinglearning.view' => 'teachinglearning',
        'program.view' => 'program',
        'subject.view' => 'subject',
        'constraint.view' => 'constraint',
        'batch.view' => 'batch',
        'calendarholiday.list' => 'calendarholiday',
        'academiccalendar.list' => 'academiccalendar',
        'educator.view' => 'educator',
        'viewdomain' => 'domain',
    ];

    private const ROLE_USERS = [
        1 => 'admin',
        2 => 'hea',
        3 => 'arcampus',
        4 => 'arfaculty',
        5 => 'lecturer',
        6 => 'guest',
        7 => 'timetable',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function ($table) {
            $table->string('users_id', 15)->primary();
            $table->string('name', 50);
            $table->string('username', 50);
            $table->string('email')->nullable();
            $table->string('shortname')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->unsignedBigInteger('current_role')->nullable();
            $table->unsignedBigInteger('current_campus')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('roles', function ($table) {
            $table->bigIncrements('id');
            $table->string('name', 50);
            $table->string('description')->nullable();
            $table->string('guard_name')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('permissions', function ($table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
        });

        Schema::create('role_has_permissions', function ($table) {
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('permission_id');
        });

        Schema::create('model_has_roles', function ($table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_id', 15);
            $table->string('model_type');
        });

        Schema::create('user_roles', function ($table) {
            $table->bigIncrements('id');
            $table->string('users_id', 15);
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
        });

        Schema::create('campus', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('zone', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('room_types', function ($table) {
            $table->bigIncrements('id');
            $table->string('room_type_name')->nullable();
            $table->string('room_type_description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('building_zones', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('academic_session_group', function ($table) {
            $table->bigIncrements('id');
            $table->string('academic_session_group_name')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('batches', function ($table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('class_activities', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('teaching_learnings', function ($table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('class_activity_id')->nullable();
            $table->integer('slot_duration')->nullable();
            $table->integer('slot_require')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('constraint', function ($table) {
            $table->bigIncrements('constraint_id');
            $table->string('constraint_name')->nullable();
            $table->string('constraint_description')->nullable();
            $table->string('constraint_function_name')->nullable();
            $table->unsignedBigInteger('constraint_type_id')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('year', function ($table) {
            $table->bigIncrements('id');
            $table->string('year')->nullable();
        });

        Schema::create('academic_calendar', function ($table) {
            $table->bigIncrements('id');
            $table->string('academic_calendar_name')->nullable();
            $table->string('academic_calendar_description')->nullable();
            $table->unsignedBigInteger('academic_calendar_year_id')->nullable();
            $table->unsignedBigInteger('academic_session_id')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('models', function ($table) {
            $table->bigIncrements('id');
            $table->string('module')->nullable();
            $table->unsignedBigInteger('component_no')->nullable();
            $table->string('components')->nullable();
            $table->unsignedBigInteger('sub_components_no')->nullable();
            $table->string('sub_components_name')->nullable();
            $table->string('sub_components')->nullable();
            $table->string('route')->nullable();
            $table->string('comp_icon')->nullable();
            $table->string('icon')->nullable();
        });

        $roleNames = [
            1 => 'Admin',
            2 => 'HEA Administrator',
            3 => 'AR Campus',
            4 => 'AR Faculty',
            5 => 'Lecturer',
            6 => 'Guest',
            7 => 'Timetable Committee',
        ];
        $roleRows = [];
        foreach ($roleNames as $id => $name) {
            $roleRows[] = ['id' => $id, 'name' => $name, 'guard_name' => 'web', 'isActive' => 'Y'];
        }
        DB::table('roles')->insert($roleRows);

        // Seed all four actions for each page module, like the Roles seeder does.
        // The blades check create- and update- names, and those names must exist.
        $permissions = [];
        $permissionIds = [];
        $permissionId = 1;
        foreach (array_unique(array_values(self::PAGES)) as $module) {
            foreach (['view', 'create', 'update', 'delete'] as $action) {
                $permissions[] = ['id' => $permissionId, 'name' => $action . '-' . $module, 'guard_name' => 'web'];
                $permissionIds[$action . '-' . $module] = $permissionId;
                $permissionId++;
            }
        }
        DB::table('permissions')->insert($permissions);

        $rolePermissions = [];
        foreach ($this->roleModules() as $roleId => $modules) {
            foreach ($modules as $module) {
                $rolePermissions[] = ['role_id' => $roleId, 'permission_id' => $permissionIds['view-' . $module]];
            }
        }
        DB::table('role_has_permissions')->insert($rolePermissions);

        DB::table('campus')->insert(['id' => 1, 'code' => 'C1', 'name' => 'Main Campus', 'isActive' => 'Y']);
        DB::table('zone')->insert(['id' => 1, 'code' => 'Z1', 'name' => 'Zone One', 'description' => 'Zone One', 'isActive' => 'Y']);
        DB::table('room_types')->insert(['id' => 1, 'room_type_name' => 'Lecture Hall', 'isActive' => 'Y']);
        DB::table('building_zones')->insert(['id' => 1, 'code' => 'BZ1', 'name' => 'Building Zone One', 'description' => 'Building Zone One', 'isActive' => 'Y']);
        DB::table('academic_session_group')->insert(['id' => 1, 'academic_session_group_name' => 'Group One', 'isActive' => 'Y']);
        DB::table('batches')->insert(['id' => 1, 'name' => 'Batch One', 'description' => 'Batch One', 'isActive' => 'Y']);
        DB::table('class_activities')->insert(['id' => 1, 'code' => 'CA1', 'name' => 'Lecture', 'description' => 'Lecture', 'isActive' => 'Y']);
        DB::table('teaching_learnings')->insert(['id' => 1, 'name' => 'Lecture', 'description' => 'Lecture', 'class_activity_id' => 1, 'slot_duration' => 30, 'slot_require' => 2, 'isActive' => 'Y']);
        DB::table('constraint')->insert(['constraint_id' => 1, 'constraint_name' => 'Constraint One', 'constraint_description' => 'Constraint One', 'isActive' => 'Y']);
        DB::table('year')->insert(['id' => 1, 'year' => '2026']);
        DB::table('academic_calendar')->insert(['id' => 1, 'academic_calendar_name' => 'Calendar One', 'academic_calendar_description' => 'Calendar One', 'academic_calendar_year_id' => 1, 'isActive' => 'Y']);

        $users = [];
        $modelRoles = [];
        $userRoles = [];
        foreach (self::ROLE_USERS as $roleId => $username) {
            $usersId = 'US' . strtoupper(str_pad($username, 11, '0'));
            $users[] = [
                'users_id' => $usersId,
                'name' => ucfirst($username),
                'username' => $username,
                'role_id' => $roleId,
                'campus_id' => 1,
                'current_role' => $roleId,
                'current_campus' => 1,
                'isActive' => 'Y',
            ];
            $modelRoles[] = ['role_id' => $roleId, 'model_id' => $usersId, 'model_type' => User::class];
            $userRoles[] = ['users_id' => $usersId, 'role_id' => $roleId, 'campus_id' => 1, 'department_id' => null];
        }
        DB::table('users')->insert($users);
        DB::table('model_has_roles')->insert($modelRoles);
        DB::table('user_roles')->insert($userRoles);

        $menuRows = [
            ['Domain', 'User Management', 1, 'domain', 'viewdomain', 'fa-globe'],
            ['Class Activity', 'Pre-settings', 2, 'classactivity', 'classactivity.view', 'fa-cog'],
            ['Teaching & Learning', 'Pre-settings', 2, 'teachinglearning', 'teachinglearning.view', 'fa-cog'],
            ['Program', 'Pre-settings', 2, 'program', 'program.view', 'fa-cog'],
            ['Course', 'Pre-settings', 2, 'subject', 'subject.view', 'fa-cog'],
            ['Approval Role', 'Pre-settings', 2, 'approvalrole', 'approvalrole.view', 'fa-cog'],
            ['Educator', 'Pre-settings', 2, 'educator', 'educator.view', 'fa-cog'],
            ['Academic Session Group', 'Academic Calendar', 3, 'academicsessiongroup', 'academicsessiongroup.view', 'fa-cog'],
            ['Calendar Holiday', 'Academic Calendar', 3, 'calendarholiday', 'calendarholiday.list', 'fa-cog'],
            ['Academic Calendar', 'Academic Calendar', 3, 'academiccalendar', 'academiccalendar.list', 'fa-cog'],
            ['Batch', 'Academic Calendar', 3, 'batch', 'batch.view', 'fa-cog'],
            ['Campus', 'Space Management', 4, 'campus', 'campus.view', 'fa-cog'],
            ['Zone', 'Space Management', 4, 'zone', 'zone.view', 'fa-cog'],
            ['Building', 'Space Management', 4, 'building', 'building.view', 'fa-cog'],
            ['Level', 'Space Management', 4, 'level', 'level.view', 'fa-cog'],
            ['Room Type', 'Space Management', 4, 'roomtype', 'roomtype.view', 'fa-cog'],
            ['Room Suitability', 'Space Management', 4, 'suitability', 'suitability.view', 'fa-cog'],
            ['Building Zone', 'Space Management', 4, 'buildingzone', 'buildingzone.view', 'fa-cog'],
            ['Time Slot', 'Timetable Management', 5, 'timeslot', 'timeslot.view', 'fa-cog'],
            ['Constraint Type', 'Timetable Management', 5, 'constrainttype', 'constrainttype.view', 'fa-cog'],
            ['Constraint', 'Timetable Management', 5, 'constraint', 'constraint.view', 'fa-cog'],
            ['Exam Time Slot', 'Examination Management', 6, 'examslot', 'examslot.view', 'fa-cog'],
        ];
        $models = [];
        foreach ($menuRows as $index => $row) {
            $models[] = [
                'id' => $index + 1,
                'module' => 'Administrator',
                'component_no' => $row[2],
                'components' => $row[1],
                'sub_components_no' => $index + 1,
                'sub_components_name' => $row[0],
                'sub_components' => $row[3],
                'route' => $row[4],
                'comp_icon' => 'fa-cube',
                'icon' => $row[5],
            ];
        }
        DB::table('models')->insert($models);

        // The layout reads these shared sidebar values. The provider fills them at boot,
        // before the test tables exist, so fill them here from the same models rows.
        $orderedModels = Models::orderBy('component_no')->orderBy('sub_components_no')->orderBy('id')->get();
        View::share('componentsKey', $orderedModels->groupBy('components')->keys());
        View::share('components', $orderedModels->groupBy('components'));

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function roleModules(): array
    {
        $all = array_unique(array_values(self::PAGES));
        // Roles 3, 4 and 7 get every module here except the user management module 'domain'.
        $viewer = array_values(array_diff($all, ['domain']));
        // Lecturer and Guest only have view access to the calendar modules among these pages.
        $calendarOnly = array_values(array_intersect($all, ['academiccalendar', 'calendarholiday']));

        return [
            1 => $all,
            2 => $all,
            3 => $viewer,
            4 => $viewer,
            5 => $calendarOnly,
            6 => $calendarOnly,
            7 => $viewer,
        ];
    }

    public function test_main_roles_get_200_or_403_on_main_admin_pages_through_full_http(): void
    {
        $roleModules = $this->roleModules();

        foreach (self::ROLE_USERS as $roleId => $username) {
            $user = User::where('username', $username)->firstOrFail();

            foreach (self::PAGES as $routeName => $module) {
                $expected = in_array($module, $roleModules[$roleId], true) ? 200 : 403;
                $status = $this->actingAs($user)->get(route($routeName))->getStatusCode();

                $this->assertContains(
                    $status,
                    [200, 403],
                    "Role {$roleId} got {$status} on page {$routeName}."
                );
                $this->assertSame(
                    $expected,
                    $status,
                    "Role {$roleId} expected {$expected} on page {$routeName} for module {$module}, got {$status}."
                );
            }
        }
    }
}
