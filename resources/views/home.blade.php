@extends('layouts/master')

@section('contentHeader')
@php
    $bannerUser = auth()->user();
    $bannerRole = optional($bannerUser->rolesession)->name ?? 'User';
    $bannerCampus = optional($bannerUser->campussession)->name ?? 'All campuses';
@endphp
<div class="hope-banner-copy">
    <h1><span>Welcome back, {{ $bannerUser->name }}</span></h1>
    <p class="hope-page-subtitle">Here is what is happening in your scheduling workspace today.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-shield"></i>{{ strtoupper($bannerRole) }}</span>
        <span><i class="fa fa-map-marker"></i>{{ $bannerCampus }}</span>
        <span><i class="fa fa-calendar-o"></i>{{ now()->format('d M Y') }}</span>
    </div>
</div>
@endsection

@section('content')
@php
    $user = auth()->user();
    $roleModel = $user->rolesession;
    $hasPermission = function ($permission) use ($roleModel) {
        if (!$roleModel) {
            return false;
        }
        try {
            return $roleModel->hasPermissionTo($permission);
        } catch (\Throwable $e) {
            return false;
        }
    };
    $roleName = strtoupper(optional($roleModel)->name ?? 'User');
    $campusName = optional($user->campussession)->name ?? 'All campuses';

    try {
        $stats = [
            'users' => \Illuminate\Support\Facades\DB::table('users')->count(),
            'groups' => \Illuminate\Support\Facades\DB::table('group')->count(),
            'programs' => \Illuminate\Support\Facades\DB::table('program')->count(),
            'campuses' => \Illuminate\Support\Facades\DB::table('campus')->count(),
        ];
    } catch (\Throwable $e) {
        $stats = ['users' => 0, 'groups' => 0, 'programs' => 0, 'campuses' => 0];
    }

    $activities = [];
    $activityLink = null;
    $activityLinkLabel = null;

    if ($hasPermission('view-audittrail')) {
        try {
            $auditRows = \Illuminate\Support\Facades\DB::table('audit_trails')
                ->leftJoin('users', 'audit_trails.users_id', '=', 'users.users_id')
                ->orderByDesc('audit_trails.created_at')
                ->limit(5)
                ->get([
                    'audit_trails.audit_trail_module',
                    'audit_trails.audit_trail_action',
                    'audit_trails.audit_trail_desc',
                    'audit_trails.audit_trail_data_name',
                    'audit_trails.created_at',
                    'users.name as user_name',
                ]);

            foreach ($auditRows as $row) {
                $action = strtolower((string) ($row->audit_trail_action ?? ''));
                $icon = 'fa-history';
                if (strpos($action, 'create') !== false || strpos($action, 'add') !== false) {
                    $icon = 'fa-plus-circle';
                } elseif (strpos($action, 'update') !== false || strpos($action, 'edit') !== false) {
                    $icon = 'fa-pencil-square-o';
                } elseif (strpos($action, 'delete') !== false || strpos($action, 'remove') !== false) {
                    $icon = 'fa-trash-o';
                } elseif (strpos($action, 'login') !== false) {
                    $icon = 'fa-sign-in';
                }

                $module = trim((string) ($row->audit_trail_module ?? ''));
                $desc = trim((string) ($row->audit_trail_desc ?? ''));
                if ($desc === '') {
                    $desc = trim(($row->audit_trail_action ?: 'Updated') . ' ' . ($module ?: 'record') . ($row->audit_trail_data_name ? ': ' . $row->audit_trail_data_name : ''));
                }

                $activities[] = [
                    'icon' => $icon,
                    'title' => $desc,
                    'meta' => implode(' · ', array_filter([$row->user_name ?: 'System', $module ?: null])),
                    'time' => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d M Y') : '',
                ];
            }

            if (count($activities) > 0) {
                $activityLink = route('audittrail.view');
                $activityLinkLabel = 'Audit trail';
            }
        } catch (\Throwable $e) {
            $activities = [];
        }
    }

    if (count($activities) === 0 && $hasPermission('view-users')) {
        try {
            $recentUsers = \Illuminate\Support\Facades\DB::table('users')
                ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
                ->leftJoin('campus', 'users.campus_id', '=', 'campus.id')
                ->whereNotNull('users.created_at')
                ->orderByDesc('users.created_at')
                ->limit(5)
                ->get([
                    'users.name',
                    'users.created_at',
                    'roles.name as role_name',
                    'campus.name as campus_name',
                ]);

            foreach ($recentUsers as $row) {
                $activities[] = [
                    'icon' => 'fa-user-plus',
                    'title' => $row->name,
                    'meta' => implode(' · ', array_filter(['New user', $row->role_name ?: null, $row->campus_name ?: null])),
                    'time' => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d M Y') : '',
                ];
            }

            if (count($activities) > 0) {
                $activityLink = route('viewuser');
                $activityLinkLabel = 'View users';
            }
        } catch (\Throwable $e) {
            $activities = [];
        }
    }

    $timetable = null;

    if ($hasPermission('view-timetable')) {
        try {
            $timetableRow = \Illuminate\Support\Facades\DB::table('timetables as t')
                ->leftJoin('campus as c', 't.campus_id', '=', 'c.id')
                ->leftJoin('zone as z', 't.faculty_id', '=', 'z.id')
                ->leftJoin('academic_session as s', 't.academicsession_id', '=', 's.id')
                ->orderByDesc('t.updated_at')
                ->first([
                    't.timetables_id',
                    't.name',
                    't.publish_status',
                    't.isdisplay',
                    't.updated_at',
                    'c.name as campus_name',
                    'z.name as faculty_name',
                    's.academic_session_name',
                ]);

            if ($timetableRow) {
                $timetableCounts = \Illuminate\Support\Facades\DB::table('timetable_details')
                    ->where('timetables_id', $timetableRow->timetables_id)
                    ->selectRaw('count(distinct subject_id) as subjects, count(distinct timetable_courses_id) as sessions, count(distinct room_id) as rooms')
                    ->first();

                $timetable = [
                    'id' => $timetableRow->timetables_id,
                    'name' => (string) $timetableRow->name,
                    'session' => $timetableRow->academic_session_name ?: '-',
                    'campus' => $timetableRow->campus_name ?: '-',
                    'faculty' => $timetableRow->faculty_name ?: '-',
                    'published' => $timetableRow->publish_status === 'Y',
                    'display' => $timetableRow->publish_status === 'Y' && $timetableRow->isdisplay === 'Y',
                    'subjects' => (int) ($timetableCounts->subjects ?? 0),
                    'sessions' => (int) ($timetableCounts->sessions ?? 0),
                    'rooms' => (int) ($timetableCounts->rooms ?? 0),
                    'updated' => $timetableRow->updated_at ? \Carbon\Carbon::parse($timetableRow->updated_at)->format('d M Y, H:i') : '-',
                ];
            }
        } catch (\Throwable $e) {
            $timetable = null;
        }
    }

    $statsCards = [
        ['icon' => 'fa-users', 'value' => $stats['users'], 'label' => 'Registered Users', 'note' => 'Accounts across all roles', 'tone' => 'blue'],
        ['icon' => 'fa-object-group', 'value' => $stats['groups'], 'label' => 'Student Groups', 'note' => 'Active class groups', 'tone' => 'teal'],
        ['icon' => 'fa-graduation-cap', 'value' => $stats['programs'], 'label' => 'Academic Programmes', 'note' => 'Programmes on record', 'tone' => 'orange'],
        ['icon' => 'fa-building', 'value' => $stats['campuses'], 'label' => 'Campuses', 'note' => 'Connected campuses', 'tone' => 'violet'],
    ];

    $quickActions = [
        ['permission' => 'view-timetable', 'route' => 'timetable.view', 'icon' => 'fa-calendar', 'title' => 'Timetable', 'desc' => 'View and manage class timetables', 'tone' => 'blue'],
        ['permission' => 'view-class', 'route' => 'class.view', 'icon' => 'fa-clock-o', 'title' => 'Classes', 'desc' => 'Organise class sessions', 'tone' => 'teal'],
        ['permission' => 'view-subject', 'route' => 'subject.view', 'icon' => 'fa-book', 'title' => 'Courses', 'desc' => 'Browse course records', 'tone' => 'orange'],
        ['permission' => 'view-room', 'route' => 'room.view', 'icon' => 'fa-home', 'title' => 'Rooms', 'desc' => 'Review teaching spaces', 'tone' => 'violet'],
        ['permission' => 'view-academiccalendar', 'route' => 'academiccalendar.list', 'icon' => 'fa-calendar-check-o', 'title' => 'Academic Calendar', 'desc' => 'Plan key academic dates', 'tone' => 'blue'],
        ['permission' => 'view-ksreport', 'route' => 'report.viewKS', 'icon' => 'fa-bar-chart', 'title' => 'Reports', 'desc' => 'Export timetable reports', 'tone' => 'teal'],
        ['permission' => 'view-users', 'route' => 'viewuser', 'icon' => 'fa-user', 'title' => 'Users', 'desc' => 'Manage user accounts', 'tone' => 'orange'],
        ['permission' => 'view-systemroles', 'route' => 'role.list', 'icon' => 'fa-cog', 'title' => 'System Roles', 'desc' => 'Manage roles and access', 'tone' => 'violet'],
    ];
@endphp

<div class="hope-dashboard">
    <section class="hope-stats-grid" aria-label="System overview">
        @foreach ($statsCards as $card)
            <article class="hope-stat-card hope-tone-{{ $card['tone'] }}">
                <div class="hope-stat-top">
                    <span class="hope-stat-icon"><i class="fa {{ $card['icon'] }}"></i></span>
                    <span class="hope-stat-trend"><i class="fa fa-line-chart"></i> Live</span>
                </div>
                <div class="hope-stat-value">{{ number_format($card['value']) }}</div>
                <div class="hope-stat-label">{{ $card['label'] }}</div>
                <div class="hope-stat-note">{{ $card['note'] }}</div>
                <div class="hope-stat-spark" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                </div>
            </article>
        @endforeach
    </section>

    <div class="hope-dashboard-grid">
        <div class="hope-main-stack">
        <div class="box hope-activity-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-bolt"></i> Recent Activity</h3>
                    <p class="hope-card-subtitle">Latest updates across the scheduling workspace.</p>
                </div>
                @if ($activityLink)
                    <a href="{{ $activityLink }}" class="hope-head-link">
                        {{ $activityLinkLabel }} <i class="fa fa-angle-right"></i>
                    </a>
                @endif
            </div>
            <div class="box-body hope-activity-body">
                @forelse ($activities as $item)
                    <div class="hope-activity-item">
                        <span class="hope-activity-icon"><i class="fa {{ $item['icon'] }}"></i></span>
                        <div class="hope-activity-content">
                            <strong title="{{ $item['title'] }}">{{ $item['title'] }}</strong>
                            <span title="{{ $item['meta'] }}">{{ $item['meta'] }}</span>
                        </div>
                        @if ($item['time'] !== '')
                            <time class="hope-activity-time">{{ $item['time'] }}</time>
                        @endif
                    </div>
                @empty
                    <div class="hope-empty-state">
                        <span class="hope-empty-icon"><i class="fa fa-inbox"></i></span>
                        <strong>No recent activity yet.</strong>
                        <p>Updates from your workspace will appear here.</p>
                    </div>
                @endforelse
            </div>
        </div>

        @if ($timetable !== null)
            <div class="box hope-timetable-card">
                <div class="box-header hope-card-head">
                    <div>
                        <h3 class="box-title"><i class="fa fa-calendar-check-o"></i> Student Timetable</h3>
                        <p class="hope-card-subtitle">Latest timetable publication and student view status.</p>
                    </div>
                    <div class="hope-card-links">
                        @if ($timetable['display'])
                            <a href="{{ route('studentview.viewStudentTimetable') }}" class="hope-head-link" target="_blank" rel="noopener">
                                Student view <i class="fa fa-external-link"></i>
                            </a>
                        @endif
                        <a href="{{ route('timetable.view') }}" class="hope-head-link">
                            Open timetable <i class="fa fa-angle-right"></i>
                        </a>
                    </div>
                </div>
                <div class="box-body">
                    <div class="hope-snapshot-list">
                        <div><span>Timetable</span><strong>{{ $timetable['name'] }} ({{ $timetable['id'] }})</strong></div>
                        <div><span>Academic session</span><strong>{{ $timetable['session'] }}</strong></div>
                        <div><span>Campus</span><strong>{{ $timetable['campus'] }}</strong></div>
                        <div><span>Faculty</span><strong>{{ $timetable['faculty'] }}</strong></div>
                        <div><span>Publication</span><strong><span class="hope-status-pill {{ $timetable['published'] ? 'is-live' : 'is-off' }}"><i class="fa fa-circle"></i> {{ $timetable['published'] ? 'Published' : 'Draft' }}</span></strong></div>
                        <div><span>Student display</span><strong><span class="hope-status-pill {{ $timetable['display'] ? 'is-live' : 'is-off' }}"><i class="fa fa-circle"></i> {{ $timetable['display'] ? 'Visible to students' : 'Hidden' }}</span></strong></div>
                        <div><span>Courses and sessions</span><strong>{{ number_format($timetable['subjects']) }} courses · {{ number_format($timetable['sessions']) }} sessions</strong></div>
                        <div><span>Rooms used</span><strong>{{ number_format($timetable['rooms']) }} rooms</strong></div>
                        <div><span>Last updated</span><strong>{{ $timetable['updated'] }}</strong></div>
                    </div>
                </div>
            </div>
        @endif

            <div class="box hope-snapshot-card">
                <div class="box-header hope-card-head">
                    <h3 class="box-title"><i class="fa fa-user"></i> Workspace Snapshot</h3>
                </div>
                <div class="box-body">
                    <div class="hope-snapshot-list">
                        <div><span>Role</span><strong>{{ $roleName }}</strong></div>
                        <div><span>Campus</span><strong>{{ $campusName }}</strong></div>
                        <div><span>Signed in as</span><strong>{{ $user->username }}</strong></div>
                        <div><span>Date</span><strong>{{ now()->format('d F Y') }}</strong></div>
                    </div>
                    <a href="{{ route('edituserprofile', encrypt($user->users_id)) }}" class="btn btn-default btn-block hope-profile-btn">
                        <i class="fa fa-user-o"></i> View Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="hope-side-stack">
            <div class="box hope-quick-card">
                <div class="box-header hope-card-head">
                    <div>
                        <h3 class="box-title"><i class="fa fa-bolt"></i> Quick Access</h3>
                        <p class="hope-card-subtitle">Jump to your most-used tools.</p>
                    </div>
                </div>
                <div class="box-body hope-quick-body">
                    @php $hasQuickAction = false; @endphp
                    @foreach ($quickActions as $action)
                        @if ($hasPermission($action['permission']))
                            @php $hasQuickAction = true; @endphp
                            <a href="{{ route($action['route']) }}" class="hope-quick-link">
                                <span class="hope-quick-icon hope-tone-{{ $action['tone'] }}"><i class="fa {{ $action['icon'] }}"></i></span>
                                <span class="hope-quick-text">
                                    <strong>{{ $action['title'] }}</strong>
                                    <small>{{ $action['desc'] }}</small>
                                </span>
                                <i class="fa fa-angle-right hope-quick-arrow"></i>
                            </a>
                        @endif
                    @endforeach
                    @if (!$hasQuickAction)
                        <div class="hope-empty-state hope-empty-small">
                            <strong>No shortcuts available.</strong>
                            <p>Ask an administrator for module access.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="hope-section-head">
        <div>
            <h2>Built for simpler scheduling</h2>
            <p>Everything needed to keep classes, rooms and people in sync.</p>
        </div>
    </div>

    <section class="hope-feature-grid" aria-label="System features">
        <article class="hope-feature-card">
            <span class="hope-feature-icon hope-tone-blue"><i class="fa fa-calendar"></i></span>
            <span class="hope-feature-tag">Timetable</span>
            <h3>Plan with confidence</h3>
            <p>Build a clear weekly timetable and keep every class, room and lecturer in view.</p>
            <ul>
                <li>Class and room scheduling</li>
                <li>Lecturer workload overview</li>
                <li>Conflict-aware planning</li>
            </ul>
        </article>
        <article class="hope-feature-card">
            <span class="hope-feature-icon hope-tone-teal"><i class="fa fa-calendar-check-o"></i></span>
            <span class="hope-feature-tag">Calendar</span>
            <h3>Keep key dates close</h3>
            <p>Manage academic calendars, holidays and events in one organised place.</p>
            <ul>
                <li>Academic calendar batches</li>
                <li>Holiday and event records</li>
                <li>Faculty and campus activities</li>
            </ul>
        </article>
        <article class="hope-feature-card">
            <span class="hope-feature-icon hope-tone-orange"><i class="fa fa-bar-chart"></i></span>
            <span class="hope-feature-tag">Reports</span>
            <h3>Share clear information</h3>
            <p>Prepare timetable and lecturer reports that are ready to print or export.</p>
            <ul>
                <li>PDF timetable exports</li>
                <li>Excel data exports</li>
                <li>Lecturer workload reports</li>
            </ul>
        </article>
    </section>
</div>
@endsection
