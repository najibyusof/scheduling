<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class ConfigurationToggleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('settings', function ($table) {
            $table->bigIncrements('id');
            $table->string('key', 100)->unique();
            $table->string('value', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function ($table) {
            $table->bigIncrements('id');
            $table->string('name', 50);
            $table->text('description')->nullable();
            $table->string('guard_name')->nullable();
            $table->char('isActive', 1)->default('Y');
            $table->timestamps();
        });

        Schema::create('users', function ($table) {
            $table->string('users_id', 15)->primary();
            $table->string('name', 100);
            $table->string('username', 50);
            $table->string('email')->nullable();
            $table->string('pwd')->nullable();
            $table->string('shortname')->nullable();
            $table->string('grade')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('current_role')->nullable();
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->unsignedBigInteger('current_campus')->nullable();
            $table->char('isActive', 1)->default('Y');
            $table->timestamps();
        });

        Schema::create('campus', function ($table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
        });

        Schema::create('user_roles', function ($table) {
            $table->bigIncrements('id');
            $table->string('users_id', 15);
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('campus_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->timestamps();
        });

        DB::table('roles')->insert([
            ['id' => 1, 'name' => 'Admin', 'description' => 'Admin role', 'guard_name' => 'web', 'isActive' => 'Y'],
            ['id' => 5, 'name' => 'Lecturer', 'description' => 'Lecturer role', 'guard_name' => 'web', 'isActive' => 'Y'],
        ]);

        DB::table('users')->insert([
            [
                'users_id' => 'USADMIN00000001',
                'name' => 'Administrator',
                'username' => 'admin',
                'pwd' => 'x',
                'role_id' => 1,
                'current_role' => 1,
                'isActive' => 'Y',
            ],
            [
                'users_id' => 'USLECT000000001',
                'name' => 'Lecturer User',
                'username' => 'lecturer',
                'pwd' => 'x',
                'role_id' => 5,
                'current_role' => 5,
                'isActive' => 'Y',
            ],
        ]);

        View::share('componentsKey', collect());
        View::share('components', collect());
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('campus');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('settings');

        parent::tearDown();
    }

    private function admin(): User
    {
        return User::where('users_id', 'USADMIN00000001')->firstOrFail();
    }

    private function lecturer(): User
    {
        return User::where('users_id', 'USLECT000000001')->firstOrFail();
    }

    public function test_admin_sees_three_integration_toggles(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\EnsureRolePermission::class);
        $this->withoutVite();

        $response = $this->actingAs($this->admin())->get(route('configuration.view'));

        $response->assertOk();
        $response->assertSee('name="integration_api_enabled"', false);
        $response->assertSee('name="integration_data_sync_enabled"', false);
        $response->assertSee('name="integration_slim_enabled"', false);
    }

    public function test_admin_can_save_toggles_and_they_persist_after_reload(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\EnsureRolePermission::class);
        $this->withoutVite();

        $response = $this->actingAs($this->admin())->post(route('configuration.update'), [
            'integration_api_enabled' => '0',
            'integration_data_sync_enabled' => '1',
            'integration_slim_enabled' => '0',
        ]);

        $response->assertRedirect(route('configuration.view'));
        $response->assertSessionHas('successStatus', 'Successfully update integration configuration');

        $this->assertDatabaseHas('settings', ['key' => 'integration_api_enabled', 'value' => '0']);
        $this->assertDatabaseHas('settings', ['key' => 'integration_data_sync_enabled', 'value' => '1']);
        $this->assertDatabaseHas('settings', ['key' => 'integration_slim_enabled', 'value' => '0']);

        $reload = $this->actingAs($this->admin())->get(route('configuration.view'));

        $reload->assertOk();
        $reload->assertSee('name="integration_api_enabled" value="1" >', false);
        $reload->assertSee('name="integration_data_sync_enabled" value="1" checked>', false);
        $reload->assertSee('name="integration_slim_enabled" value="1" >', false);
    }

    public function test_non_admin_cannot_view_or_update_toggles(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\EnsureRolePermission::class);
        $this->withoutVite();

        $this->actingAs($this->lecturer())
            ->get(route('configuration.view'))
            ->assertStatus(403);

        $this->actingAs($this->lecturer())
            ->post(route('configuration.update'), [
                'integration_api_enabled' => '0',
                'integration_data_sync_enabled' => '0',
                'integration_slim_enabled' => '0',
            ])
            ->assertStatus(403);

        $this->assertDatabaseCount('settings', 0);
    }

    public function test_disabled_toggles_block_api_and_data_sync(): void
    {
        $this->withoutMiddleware(\App\Http\Middleware\EnsureRolePermission::class);

        $this->actingAs($this->admin())->post(route('configuration.update'), [
            'integration_api_enabled' => '0',
            'integration_data_sync_enabled' => '0',
            'integration_slim_enabled' => '0',
        ])->assertRedirect(route('configuration.view'));

        $api = $this->postJson('/api/login', []);

        $api->assertStatus(503);
        $api->assertJson([
            'success' => false,
            'message' => 'API integration is disabled.',
        ]);

        $sync = $this->actingAs($this->admin())->post(route('syncuser'), []);

        $sync->assertStatus(422);
        $sync->assertJson([
            'success' => false,
            'message' => 'Data synchronization is disabled.',
        ]);
    }
}
