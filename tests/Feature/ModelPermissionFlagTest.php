<?php

namespace Tests\Feature;

use App\Model\Group;
use App\Model\Program;
use App\Model\Subject;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ModelPermissionFlagTest extends TestCase
{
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

        DB::table('roles')->insert([
            'id' => 1,
            'name' => 'No Permission Role',
            'guard_name' => 'web',
            'isActive' => 'Y',
        ]);

        // No permission rows exist, so every permission check must return false.
        DB::table('users')->insert([
            'users_id' => 'USNOPERM000001',
            'name' => 'No Permission User',
            'username' => 'noperm',
            'current_role' => 1,
            'isActive' => 'Y',
        ]);

        DB::table('model_has_roles')->insert([
            'role_id' => 1,
            'model_id' => 'USNOPERM000001',
            'model_type' => User::class,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_update_and_delete_flags_are_false_when_the_permission_row_is_missing(): void
    {
        $user = User::where('username', 'noperm')->firstOrFail();
        $this->actingAs($user);

        $models = [
            'Program' => new Program(),
            'Subject' => new Subject(),
            'Group' => new Group(),
        ];

        foreach ($models as $name => $model) {
            $this->assertFalse($model->update_permission, "{$name} update_permission should be false.");
            $this->assertFalse($model->delete_permission, "{$name} delete_permission should be false.");
        }
    }
}
