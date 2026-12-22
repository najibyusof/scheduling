<?php

namespace Tests\Unit;

use App\Http\Middleware\EnsureRolePermission;
use ReflectionClass;
use Tests\TestCase;

class EnsureRolePermissionTest extends TestCase
{
    public function test_datatable_module_map_uses_the_correct_permission_suffix(): void
    {
        $reflection = new ReflectionClass(EnsureRolePermission::class);
        $map = $reflection->getReflectionConstant('DATATABLE_MODULES')->getValue();

        $expected = [
            'calendarholidaty' => 'calendarholiday',
            'department' => 'zone',
            'faculty' => 'systemroles',
            'role' => 'systemroles',
            'status' => 'systemroles',
            'studentsubject' => 'systemroles',
            'studyplan' => 'systemroles',
        ];

        ksort($map);
        ksort($expected);

        $this->assertSame($expected, $map);
    }
}
