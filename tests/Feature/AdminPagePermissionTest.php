<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureRolePermission;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Tests\TestCase;

class AdminPagePermissionTest extends TestCase
{
    /**
     * Main admin page route name => permission module for that page.
     * The Zone page (zone.view) uses ZoneController and checks view-zone.
     * The Building Zone page (buildingzone.view) checks view-buildingzone.
     */
    private const PAGES = [
        'role.list' => 'systemroles',
        'viewuser' => 'users',
        'viewdomain' => 'domain',
        'classactivity.view' => 'classactivity',
        'teachinglearning.view' => 'teachinglearning',
        'program.view' => 'program',
        'subject.view' => 'subject',
        'studymode.view' => 'studymode',
        'lecturertrack.view' => 'lecturertrack',
        'group.view' => 'group',
        'absentreason.view' => 'absentreason',
        'approvalrole.view' => 'approvalrole',
        'educator.view' => 'educator',
        'academicsessiongroup.view' => 'academicsessiongroup',
        'academicsession.view' => 'academicsession',
        'vieweventowner' => 'eventowner',
        'viewacttype' => 'activitytype',
        'viewholiday' => 'holiday',
        'calendarholiday.list' => 'calendarholiday',
        'academiccalendar.list' => 'academiccalendar',
        'batch.view' => 'batch',
        'campus.view' => 'campus',
        'department.view' => 'zone',
        'zone.view' => 'zone',
        'building.view' => 'building',
        'level.view' => 'level',
        'roomtype.view' => 'roomtype',
        'suitability.view' => 'suitability',
        'room.view' => 'room',
        'combineroom.view' => 'combineroom',
        'buildingzone.view' => 'buildingzone',
        'timeslot.view' => 'timeslot',
        'lecturerconfig.view' => 'lecturerconfig',
        'class.view' => 'class',
        'timetable.view' => 'timetable',
        'constrainttype.view' => 'constrainttype',
        'constraint.view' => 'constraint',
        'examslot.view' => 'examslot',
        'examinationschedule.view' => 'examinationschedule',
        'report.view' => 'timetablereport',
        'report.viewKS' => 'ksreport',
        'report.viewRoomUtilisation' => 'roomutilisation',
        'audittrail.view' => 'audittrail',
        'report.viewConflictReport' => 'conflictreport',
        'report.viewLecturerWorkload' => 'lecturerworkload',
    ];

    private const ROLE_USERS = [
        1 => 'admin',
        2 => 'hea',
        3 => 'arcampus',
        4 => 'arfaculty',
        5 => 'lecturer',
        6 => 'guest',
        7 => 'timetable',
        8 => 'zoneonly',
        9 => 'buildingzoneonly',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function ($table) {
            $table->string('users_id', 15)->primary();
            $table->string('name', 50);
            $table->string('username', 50);
            $table->unsignedBigInteger('current_role')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('roles', function ($table) {
            $table->bigIncrements('id');
            $table->string('name', 50);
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

        $roleNames = [
            1 => 'Admin',
            2 => 'HEA Administrator',
            3 => 'AR Campus',
            4 => 'AR Faculty',
            5 => 'Lecturer',
            6 => 'Guest',
            7 => 'Timetable Committee',
            8 => 'Zone Viewer',
            9 => 'Building Zone Viewer',
        ];

        $roleRows = [];
        foreach ($roleNames as $id => $name) {
            $roleRows[] = ['id' => $id, 'name' => $name, 'guard_name' => 'web', 'isActive' => 'Y'];
        }
        DB::table('roles')->insert($roleRows);

        $permissions = [];
        $permissionIds = [];
        $permissionId = 1;
        foreach (array_unique(array_values(self::PAGES)) as $module) {
            $permissions[] = ['id' => $permissionId, 'name' => 'view-' . $module, 'guard_name' => 'web'];
            $permissionIds[$module] = $permissionId;
            $permissionId++;
        }
        DB::table('permissions')->insert($permissions);

        $rolePermissions = [];
        foreach ($this->roleModules() as $roleId => $modules) {
            foreach ($modules as $module) {
                $rolePermissions[] = ['role_id' => $roleId, 'permission_id' => $permissionIds[$module]];
            }
        }
        DB::table('role_has_permissions')->insert($rolePermissions);

        $users = [];
        $modelRoles = [];
        foreach (self::ROLE_USERS as $roleId => $username) {
            $usersId = 'US' . strtoupper(str_pad($username, 11, '0'));
            $users[] = [
                'users_id' => $usersId,
                'name' => ucfirst($username),
                'username' => $username,
                'current_role' => $roleId,
                'isActive' => 'Y',
            ];
            $modelRoles[] = ['role_id' => $roleId, 'model_id' => $usersId, 'model_type' => User::class];
        }
        DB::table('users')->insert($users);
        DB::table('model_has_roles')->insert($modelRoles);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * View permissions of each role, as set by the Roles seeder.
     * Roles 1, 2, 3, 4 and 7 get every view permission.
     * Roles 8 and 9 get only view-zone or only view-buildingzone.
     */
    private function roleModules(): array
    {
        $all = array_unique(array_values(self::PAGES));

        $preSettings = ['classactivity', 'teachinglearning', 'program', 'subject', 'studymode', 'lecturertrack', 'group', 'absentreason', 'approvalrole', 'educator'];
        $academicCalendar = ['academicsessiongroup', 'academicsession', 'eventowner', 'activitytype', 'holiday', 'calendarholiday', 'academiccalendar', 'batch'];
        $space = ['campus', 'zone', 'building', 'level', 'roomtype', 'suitability', 'room', 'combineroom', 'buildingzone'];
        $timetable = ['timeslot', 'lecturerconfig', 'class', 'timetable', 'constrainttype', 'constraint'];
        $examination = ['examslot', 'examinationschedule'];
        $reports = ['timetablereport', 'ksreport', 'roomutilisation', 'conflictreport', 'lecturerworkload'];
        $full = array_merge($preSettings, $academicCalendar, $space, $timetable, $examination, $reports);

        return [
            1 => $all,
            2 => $all,
            3 => $full,
            4 => $full,
            5 => ['academiccalendar', 'calendarholiday', 'class', 'lecturerconfig', 'timetable', 'timetablereport', 'ksreport'],
            6 => ['academiccalendar', 'calendarholiday', 'timetable', 'timetablereport', 'ksreport'],
            7 => $full,
            8 => ['zone'],
            9 => ['buildingzone'],
        ];
    }

    /**
     * Run the page through the permission middleware only.
     * A pass returns 200. A deny returns 403. Any other error is not caught.
     */
    private function pageStatus(User $user, string $routeName): int
    {
        $route = Route::getRoutes()->getByName($routeName);
        $this->assertNotNull($route, "Route {$routeName} is missing.");

        $method = in_array('GET', $route->methods(), true) ? 'GET' : 'POST';
        $request = Request::create($route->uri(), $method);
        $request->setUserResolver(fn () => $user);
        $route->bind($request);
        $request->setRouteResolver(fn () => $route);

        try {
            $response = (new EnsureRolePermission())->handle($request, fn () => response('OK', 200));

            return $response->getStatusCode();
        } catch (HttpExceptionInterface $e) {
            return $e->getStatusCode();
        }
    }

    public function test_each_role_gets_200_or_403_on_every_main_admin_page(): void
    {
        foreach (self::ROLE_USERS as $roleId => $username) {
            $user = User::where('username', $username)->firstOrFail();

            foreach (self::PAGES as $routeName => $module) {
                $status = $this->pageStatus($user, $routeName);

                $this->assertContains(
                    $status,
                    [200, 403],
                    "Role {$roleId} got {$status} on page {$routeName}."
                );
            }
        }
    }

    public function test_page_status_matches_the_role_view_permission(): void
    {
        $roleModules = $this->roleModules();

        foreach (self::ROLE_USERS as $roleId => $username) {
            $user = User::where('username', $username)->firstOrFail();

            foreach (self::PAGES as $routeName => $module) {
                $expected = in_array($module, $roleModules[$roleId], true) ? 200 : 403;
                $status = $this->pageStatus($user, $routeName);

                $this->assertSame(
                    $expected,
                    $status,
                    "Role {$roleId} expected {$expected} on page {$routeName} for module {$module}, got {$status}."
                );
            }
        }
    }

    public function test_zone_page_needs_view_zone_and_not_view_buildingzone(): void
    {
        $zoneOnly = User::where('username', 'zoneonly')->firstOrFail();
        $buildingZoneOnly = User::where('username', 'buildingzoneonly')->firstOrFail();

        // view-zone opens the Zone page. view-buildingzone alone does not.
        $this->assertSame(200, $this->pageStatus($zoneOnly, 'zone.view'));
        $this->assertSame(403, $this->pageStatus($buildingZoneOnly, 'zone.view'));

        // view-buildingzone opens the Building Zone page. view-zone alone does not.
        $this->assertSame(403, $this->pageStatus($zoneOnly, 'buildingzone.view'));
        $this->assertSame(200, $this->pageStatus($buildingZoneOnly, 'buildingzone.view'));
    }

    public function test_missing_permission_rows_give_403_and_never_500(): void
    {
        DB::table('role_has_permissions')->delete();
        DB::table('permissions')->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::ROLE_USERS as $roleId => $username) {
            $user = User::where('username', $username)->firstOrFail();

            foreach (self::PAGES as $routeName => $module) {
                $status = $this->pageStatus($user, $routeName);

                $this->assertSame(
                    403,
                    $status,
                    "Role {$roleId} expected 403 on page {$routeName} with no permission rows, got {$status}."
                );
            }
        }
    }
}
