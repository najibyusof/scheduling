<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class DatatablePermissionTest extends TestCase
{
    /**
     * Datatable module => expected row count for the viewer role.
     * 'status', 'department', 'role', 'faculty', 'studentsubject', 'studyplan'
     * and 'calendarholidaty' are aliased in the middleware.
     * 'domain' keeps its own name.
     */
    private const MODULE_TOTALS = [
        'status' => 1,
        'domain' => 1,
        'department' => 1,
        'role' => 2,
        'faculty' => 1,
        'studentsubject' => 1,
        'studyplan' => 1,
        'calendarholidaty' => 1,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function ($table) {
            $table->string('users_id', 15)->primary();
            $table->string('name', 50);
            $table->string('username', 50);
            $table->unsignedBigInteger('current_role')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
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
            $table->boolean('available')->default(0);
        });

        Schema::create('role_has_permissions', function ($table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
        });

        Schema::create('model_has_roles', function ($table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_id', 15);
            $table->string('model_type');
        });

        Schema::create('user_roles', function ($table) {
            $table->string('users_id', 15);
            $table->unsignedBigInteger('role_id');
        });

        Schema::create('models', function ($table) {
            $table->bigIncrements('id');
            $table->string('components')->nullable();
            $table->string('sub_components')->nullable();
        });

        Schema::create('status', function ($table) {
            $table->bigIncrements('id');
            $table->string('status_code')->nullable();
            $table->string('status_name')->nullable();
            $table->string('status_description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('domain', function ($table) {
            $table->bigIncrements('id');
            $table->string('domain_name')->nullable();
            $table->string('domain_description')->nullable();
            $table->unsignedBigInteger('parent_domain_id')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('zone', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('zone_campuses', function ($table) {
            $table->unsignedBigInteger('zone_id');
            $table->unsignedBigInteger('campus_id');
        });

        Schema::create('campus', function ($table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->string('name')->nullable();
        });

        Schema::create('faculty', function ($table) {
            $table->bigIncrements('id');
            $table->string('faculty_code')->nullable();
            $table->string('faculty_name')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('program', function ($table) {
            $table->bigIncrements('id');
            $table->string('program_name')->nullable();
        });

        Schema::create('subject', function ($table) {
            $table->bigIncrements('id');
            $table->string('subject_name')->nullable();
        });

        Schema::create('student_subjects', function ($table) {
            $table->bigIncrements('id');
            $table->string('student_name')->nullable();
            $table->string('student_id')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
        });

        Schema::create('study_plans', function ($table) {
            $table->bigIncrements('id');
            $table->string('study_plan_code')->nullable();
            $table->string('study_plan_name')->nullable();
            $table->string('study_plan_description')->nullable();
            $table->unsignedBigInteger('program_id')->nullable();
            $table->char('isActive', 1)->default('Y');
        });

        Schema::create('year', function ($table) {
            $table->bigIncrements('id');
            $table->string('year')->nullable();
        });

        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Module Viewer', 'guard_name' => 'web', 'isActive' => 'Y'],
            ['id' => 2, 'name' => 'No Access', 'guard_name' => 'web', 'isActive' => 'Y'],
        ]);

        // Role 1 can view all tested modules. Role 2 has only an unrelated permission.
        DB::table('permissions')->insert([
            ['id' => 1, 'name' => 'view-systemroles', 'guard_name' => 'web'],
            ['id' => 2, 'name' => 'view-domain', 'guard_name' => 'web'],
            ['id' => 3, 'name' => 'view-timeslot', 'guard_name' => 'web'],
            ['id' => 4, 'name' => 'view-zone', 'guard_name' => 'web'],
            ['id' => 5, 'name' => 'view-calendarholiday', 'guard_name' => 'web'],
        ]);

        DB::table('role_has_permissions')->insert([
            ['role_id' => 1, 'permission_id' => 1],
            ['role_id' => 1, 'permission_id' => 2],
            ['role_id' => 1, 'permission_id' => 4],
            ['role_id' => 1, 'permission_id' => 5],
            ['role_id' => 2, 'permission_id' => 3],
        ]);

        DB::table('users')->insert([
            ['users_id' => 'USVIEW000000001', 'name' => 'Viewer User', 'username' => 'viewer', 'current_role' => 1, 'isActive' => 'Y'],
            ['users_id' => 'USNONE000000001', 'name' => 'No Access User', 'username' => 'noaccess', 'current_role' => 2, 'isActive' => 'Y'],
        ]);

        DB::table('model_has_roles')->insert([
            ['role_id' => 1, 'model_id' => 'USVIEW000000001', 'model_type' => User::class],
            ['role_id' => 2, 'model_id' => 'USNONE000000001', 'model_type' => User::class],
        ]);

        DB::table('status')->insert(['status_code' => 'ACT', 'status_name' => 'Active', 'isActive' => 'Y']);
        DB::table('domain')->insert(['domain_name' => 'Academic', 'isActive' => 'Y']);
        DB::table('campus')->insert(['id' => 1, 'code' => 'C1', 'name' => 'Main Campus']);
        DB::table('zone')->insert(['id' => 1, 'code' => 'Z1', 'name' => 'Zone One', 'isActive' => 'Y']);
        DB::table('zone_campuses')->insert(['zone_id' => 1, 'campus_id' => 1]);
        DB::table('faculty')->insert(['faculty_code' => 'F1', 'faculty_name' => 'Faculty One', 'isActive' => 'Y']);
        DB::table('program')->insert(['id' => 1, 'program_name' => 'Program One']);
        DB::table('subject')->insert(['id' => 1, 'subject_name' => 'Subject One']);
        DB::table('student_subjects')->insert(['student_name' => 'Student One', 'student_id' => 'S001', 'program_id' => 1, 'subject_id' => 1]);
        DB::table('study_plans')->insert(['study_plan_code' => 'SP1', 'study_plan_name' => 'Plan One', 'program_id' => 1, 'isActive' => 'Y']);
        DB::table('year')->insert(['year' => '2026']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    private function listRequest(string $username, string $module)
    {
        return $this->actingAs(User::where('username', $username)->firstOrFail())
            ->post(route('datatable.data', ['module' => $module]), [
                'draw' => 1,
                'start' => 0,
                'length' => 10,
                'order' => [0 => ['column' => 0, 'dir' => 'asc']],
                'search' => ['value' => ''],
            ]);
    }

    public function test_role_with_view_access_can_load_each_datatable_module_list(): void
    {
        foreach (self::MODULE_TOTALS as $module => $total) {
            $response = $this->listRequest('viewer', $module);

            $response->assertOk();
            $response->assertJson(['draw' => 1, 'recordsTotal' => $total, 'recordsFiltered' => $total]);
            $response->assertJsonCount($total, 'data');
        }
    }

    public function test_role_without_view_access_gets_403_for_each_datatable_module(): void
    {
        foreach (array_keys(self::MODULE_TOTALS) as $module) {
            $this->listRequest('noaccess', $module)->assertStatus(403);
        }
    }
}
