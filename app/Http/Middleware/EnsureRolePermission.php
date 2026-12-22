<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class EnsureRolePermission
{
    /**
     * Controllers that map directly to a row in the `models` table
     * (the `sub_components` value is used as the permission suffix).
     */
    private const CONTROLLERS = [
        'AbsentReasonController' => 'absentreason',
        'AcademicCalendarController' => 'academiccalendar',
        'AcademicSessionController' => 'academicsession',
        'AcademicSessionGroupController' => 'academicsessiongroup',
        'ActivityCalendarController' => 'activitycalendar',
        'ActivityTypeController' => 'activitytype',
        'ApprovalRoleController' => 'approvalrole',
        'AuditTrailController' => 'audittrail',
        'BatchController' => 'batch',
        'BuildingController' => 'building',
        'BuildingZoneController' => 'buildingzone',
        'CalendarHolidayController' => 'calendarholiday',
        'CampusController' => 'campus',
        'ClassActivityController' => 'classactivity',
        'ClassController' => 'class',
        'CombineRoomController' => 'combineroom',
        'ConstraintController' => 'constraint',
        'ConstraintTypeController' => 'constrainttype',
        'CourseController' => 'subject',
        'DepartmentController' => 'zone',
        'DomainController' => 'domain',
        'EducatorController' => 'educator',
        'EventOwnerController' => 'eventowner',
        'ExamSlotController' => 'examslot',
        'ExaminationController' => 'examinationschedule',
        'GroupController' => 'group',
        'HolidayController' => 'holiday',
        'LecturerConfigController' => 'lecturerconfig',
        'LecturerTrackController' => 'lecturertrack',
        'LevelController' => 'level',
        'ProgramController' => 'program',
        'RoomController' => 'room',
        'RoomTypeController' => 'roomtype',
        'StudyModeController' => 'studymode',
        'SubjectController' => 'subject',
        'SuitabilityController' => 'suitability',
        'TeachingLearningController' => 'teachinglearning',
        'TimeSlotController' => 'timeslot',
        'TimetableController' => 'timetable',
        'ZoneController' => 'zone',
    ];

    /**
     * Datatable module name => permission module suffix.
     * Modules that keep the same name as their permission are left out.
     */
    private const DATATABLE_MODULES = [
        'department' => 'zone',
        'calendarholidaty' => 'calendarholiday',
        'role' => 'systemroles',
        'status' => 'systemroles',
        'faculty' => 'systemroles',
        'studentsubject' => 'systemroles',
        'studyplan' => 'systemroles',
    ];

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        if (strtoupper((string) $user->isActive) !== 'Y') {
            abort(403, 'Your account is inactive.');
        }

        $role = $user->rolesession;

        if (!$role || strtoupper((string) $role->isActive) !== 'Y') {
            abort(403, 'Your current role is inactive or not assigned.');
        }

        if (!$user->roles()->where('roles.id', $role->id)->exists()) {
            abort(403, 'Your current role is not assigned to your account.');
        }

        $route = $request->route();
        $routeName = (string) ($route->getName() ?? '');
        $uri = trim($route->uri(), '/');

        // Dashboard and home are available to every active user/role.
        if (in_array($uri, ['', 'home'], true)) {
            return $next($request);
        }

        $action = $route->getActionName();

        if (!str_contains($action, '@')) {
            abort(403, $this->deniedMessage());
        }

        [$controllerClass, $method] = explode('@', $action);
        $controller = class_basename($controllerClass);

        if ($controller === 'UserController') {
            if (in_array($method, ['editProfile', 'updateProfile'], true)) {
                if ($this->isOwnProfile($request, $user) || $this->roleHasPermission($role, 'update-users')) {
                    return $next($request);
                }

                abort(403, $this->deniedMessage());
            }

            // Role switching is self-service; the controller validates the requested assignment.
            if ($method === 'changeRole') {
                return $next($request);
            }

            $special = [
                'impersonate' => 'view-impersonate',
                'listuser' => 'view-users',
                'viewUserRole' => 'view-users',
                'searchRoleModal' => 'view-users',
                'syncUserData' => 'update-users',
                'deleteUserRole' => 'delete-users',
                'updateRole' => 'update-users',
            ];

            $permission = $special[$method] ?? $this->actionPrefix($method, $routeName) . '-users';
        } elseif ($controller === 'RoleController') {
            if ($method === 'viewAccessRight') {
                $permission = 'view-accessrights';
            } elseif ($method === 'updateAccessRight') {
                $permission = 'update-accessrights';
            } elseif ($method === 'cloneRole') {
                $permission = 'create-systemroles';
            } else {
                $permission = $this->actionPrefix($method, $routeName) . '-systemroles';
            }
        } elseif ($controller === 'DatatableController') {
            $module = (string) $request->route('module');
            $module = self::DATATABLE_MODULES[$module] ?? $module;
            $permission = 'view-' . $module;
        } elseif ($controller === 'ReportController') {
            if (stripos($method, 'lecturerworkload') !== false || stripos($routeName, 'lecturerworkload') !== false) {
                $module = 'lecturerworkload';
            } elseif (stripos($method, 'conflictreport') !== false || stripos($routeName, 'conflictreport') !== false) {
                $module = 'conflictreport';
            } elseif (stripos($method, 'roomutilisation') !== false || stripos($routeName, 'roomutilisation') !== false) {
                $module = 'roomutilisation';
            } elseif (stripos($method, 'ks') !== false || stripos($routeName, 'ksreport') !== false) {
                $module = 'ksreport';
            } else {
                $module = 'timetablereport';
            }
            $permission = $this->actionPrefix($method, $routeName) . '-' . $module;
        } else {
            $module = self::CONTROLLERS[$controller] ?? null;
            // Legacy admin controllers without a module row stay restricted to users
            // who have system-role administration access (Admin/HEA by default).
            $permission = $module
                ? $this->actionPrefix($method, $routeName) . '-' . $module
                : 'view-systemroles';
        }

        if (!$this->roleHasPermission($role, $permission)) {
            abort(403, $this->deniedMessage());
        }

        return $next($request);
    }

    private function isOwnProfile(Request $request, $user): bool
    {
        $id = $request->route('id');

        if ($id === null) {
            return false;
        }

        try {
            return (string) decrypt($id) === (string) $user->users_id;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function roleHasPermission($role, string $permission): bool
    {
        try {
            return $role->hasPermissionTo($permission);
        } catch (PermissionDoesNotExist $e) {
            return false;
        }
    }

    private function actionPrefix(string $method, string $routeName): string
    {
        $method = strtolower($method);
        $routeName = strtolower($routeName);

        if (
            str_starts_with($method, 'delete') ||
            str_starts_with($method, 'destroy') ||
            str_starts_with($method, 'remove') ||
            str_starts_with($method, 'drop') ||
            str_contains($method, 'delete') ||
            str_contains($method, 'destroy') ||
            str_contains($routeName, '.delete')
        ) {
            return 'delete';
        }

        if (
            str_starts_with($method, 'edit') ||
            str_starts_with($method, 'update') ||
            str_starts_with($method, 'change') ||
            str_starts_with($method, 'set') ||
            str_starts_with($method, 'prefer') ||
            str_starts_with($method, 'sync') ||
            str_starts_with($method, 'publish') ||
            str_starts_with($method, 'unpublish') ||
            str_starts_with($method, 'unslot') ||
            str_starts_with($method, 'storeedit') ||
            in_array($method, ['sameday', 'blockslot'], true) ||
            str_contains($method, 'update') ||
            str_contains($method, 'status')
        ) {
            return 'update';
        }

        if (
            $method === 'create' ||
            str_starts_with($method, 'store') ||
            str_starts_with($method, 'add') ||
            str_starts_with($method, 'duplicate') ||
            str_starts_with($method, 'generate') ||
            $method === 'autocreate'
        ) {
            return 'create';
        }

        return 'view';
    }

    private function deniedMessage(): string
    {
        return "You don't have permissions to access this page.";
    }
}
