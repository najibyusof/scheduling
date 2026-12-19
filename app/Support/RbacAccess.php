<?php

namespace App\Support;

use App\Models;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RbacAccess
{
    public const RESTRICTED_SUB_COMPONENTS = ['accessrights', 'impersonate', 'audittrail'];
    public const ACTIONS = ['view', 'create', 'update', 'delete'];
    public const PROTECTED_ROLES = ['Admin', 'HEA Administrator', 'AR Campus', 'AR Faculty', 'Timetable Committee'];

    protected static ?Collection $models = null;
    protected static ?array $grantablePermissions = null;

    public static function models(): Collection
    {
        return static::$models ??= Models::all();
    }

    /**
     * Map of grantable permission name to component label.
     */
    public static function grantablePermissions(): array
    {
        if (static::$grantablePermissions !== null) {
            return static::$grantablePermissions;
        }

        $availableNames = Permission::where('available', 1)->pluck('name')->flip();
        $grantable = [];

        foreach (static::models() as $model) {
            $canExtras = !in_array($model->sub_components, self::RESTRICTED_SUB_COMPONENTS, true);
            foreach (self::ACTIONS as $action) {
                if ($action !== 'view' && !$canExtras) {
                    continue;
                }
                $permissionName = $action . '-' . $model->sub_components;
                if ($availableNames->has($permissionName)) {
                    $grantable[$permissionName] = $model->components;
                }
            }
        }

        return static::$grantablePermissions = $grantable;
    }

    public static function totalComponents(): int
    {
        return static::models()->pluck('components')->unique()->count();
    }

    /**
     * Active and inactive user counts for each role, keyed by role id.
     */
    public static function userCounts($roleIds = null): array
    {
        $roleIds = collect($roleIds ?? Role::pluck('id'))
            ->map(function ($id) {
                return (int) $id;
            })
            ->filter()
            ->unique()
            ->values();

        $counts = [];
        foreach ($roleIds as $roleId) {
            $counts[$roleId] = ['active' => 0, 'inactive' => 0];
        }

        if ($roleIds->isEmpty()) {
            return $counts;
        }

        $rows = DB::table('users')
            ->leftJoin('user_roles', 'user_roles.users_id', '=', 'users.users_id')
            ->where(function ($query) use ($roleIds) {
                $query->whereIn('users.role_id', $roleIds)
                    ->orWhereIn('users.current_role', $roleIds)
                    ->orWhereIn('user_roles.role_id', $roleIds);
            })
            ->select('users.users_id', 'users.isActive', 'users.role_id', 'users.current_role', 'user_roles.role_id as user_role_id')
            ->distinct()
            ->get();

        foreach ($rows as $row) {
            $isActive = strtoupper((string) $row->isActive) === 'Y';
            $rowRoleIds = collect([$row->role_id, $row->current_role, $row->user_role_id])
                ->map(function ($id) {
                    return (int) $id;
                })
                ->filter()
                ->unique();

            foreach ($rowRoleIds as $roleId) {
                if (!isset($counts[$roleId])) {
                    continue;
                }
                $counts[$roleId][$isActive ? 'active' : 'inactive']++;
            }
        }

        return $counts;
    }

    /**
     * Coverage summary for a set of role permission names.
     */
    public static function coverage(array $rolePermissionNames): array
    {
        $grantable = static::grantablePermissions();
        $grantedNames = array_values(array_intersect(array_keys($grantable), $rolePermissionNames));
        $available = count($grantable);
        $granted = count($grantedNames);
        $coveredComponents = [];

        foreach ($grantedNames as $name) {
            $coveredComponents[$grantable[$name]] = true;
        }

        return [
            'available' => $available,
            'granted' => $granted,
            'covered_components' => count($coveredComponents),
            'total_components' => static::totalComponents(),
            'percentage' => $available > 0 ? (int) round(($granted / $available) * 100) : 0,
            'granted_names' => $grantedNames,
        ];
    }

    /**
     * Compare the permissions of two or three roles by component.
     */
    public static function compare($roles): array
    {
        $grantable = static::grantablePermissions();
        $rolePermissionSets = [];
        $roleStats = [];

        foreach ($roles as $role) {
            $rolePermissionSets[$role->id] = array_fill_keys($role->permissions->pluck('name')->all(), true);
            $roleStats[$role->id] = ['shared' => 0, 'extra' => 0, 'missing_here' => 0];
        }

        $totalRoles = count($rolePermissionSets);
        $groups = [];
        $summary = ['shared' => 0, 'partial' => 0, 'missing' => 0];

        foreach (static::models() as $model) {
            $groupKey = $model->module . '||' . $model->components;
            if (!isset($groups[$groupKey])) {
                $groups[$groupKey] = [
                    'module' => $model->module,
                    'components' => $model->components,
                    'icon' => $model->comp_icon ?: 'fa-cubes',
                    'rows' => [],
                    'shared' => 0,
                    'partial' => 0,
                    'missing' => 0,
                ];
            }

            $canExtras = !in_array($model->sub_components, self::RESTRICTED_SUB_COMPONENTS, true);
            foreach (self::ACTIONS as $action) {
                if ($action !== 'view' && !$canExtras) {
                    continue;
                }
                $permissionName = $action . '-' . $model->sub_components;
                if (!isset($grantable[$permissionName])) {
                    continue;
                }

                $present = [];
                $holderNames = [];
                $missingNames = [];
                foreach ($roles as $role) {
                    $hasPermission = isset($rolePermissionSets[$role->id][$permissionName]);
                    $present[$role->id] = $hasPermission;
                    if ($hasPermission) {
                        $holderNames[$role->id] = $role->name;
                    } else {
                        $missingNames[$role->id] = $role->name;
                    }
                }

                $grantedCount = count($holderNames);
                if ($grantedCount === $totalRoles) {
                    $status = 'shared';
                    $label = 'Shared';
                    $groups[$groupKey]['shared']++;
                    $summary['shared']++;
                    foreach ($roles as $role) {
                        $roleStats[$role->id]['shared']++;
                    }
                } elseif ($grantedCount === 0) {
                    $status = 'missing';
                    $label = 'Not granted';
                    $groups[$groupKey]['missing']++;
                    $summary['missing']++;
                } else {
                    $status = $grantedCount === 1 ? 'extra' : 'partial';
                    $label = $grantedCount === 1
                        ? 'Only ' . reset($holderNames)
                        : 'Missing from ' . implode(', ', $missingNames);
                    $groups[$groupKey]['partial']++;
                    $summary['partial']++;
                    if ($grantedCount === 1) {
                        $roleStats[array_key_first($holderNames)]['extra']++;
                    }
                    foreach ($roles as $role) {
                        if (!$present[$role->id]) {
                            $roleStats[$role->id]['missing_here']++;
                        }
                    }
                }

                $groups[$groupKey]['rows'][] = [
                    'sub_component' => $model->sub_components,
                    'name' => $model->sub_components_name,
                    'icon' => ($model->icon && $model->icon !== 'fa-cog') ? $model->icon : 'fa-cube',
                    'action' => $action,
                    'permission' => $permissionName,
                    'present' => $present,
                    'status' => $status,
                    'label' => $label,
                ];
            }
        }

        return [
            'groups' => array_values($groups),
            'summary' => $summary,
            'role_stats' => $roleStats,
        ];
    }
}
