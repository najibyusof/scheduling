@php
    $teTotalCourses = $timetablecourses->count();
    $teScheduled = (int) $slotedCount;
    $tePending = max(0, $teTotalCourses - $teScheduled);
    $teUnslotted = $timetablecourses->filter(function ($course) {
        return (int) $course->status === 0 && $course->reason !== null;
    })->count();
    $teProgress = $teTotalCourses > 0 ? (int) round(($teScheduled / $teTotalCourses) * 100) : 0;
    $teRoomTotal = substr_count($spaces, 'name="lstSpace"');
    $teRoomSelected = preg_match_all('/name="lstSpace"[^>]*checked/i', $spaces);
    $teSessionRow = $academicsessions->firstWhere('id', $timetables->academicsession_id);
    $teSessionName = $teSessionRow ? $teSessionRow->academic_session_name : 'Academic session not set';
    $teCampusRow = $campus->firstWhere('id', $timetables->campus_id);
    $teCampusName = $teCampusRow ? trim($teCampusRow->code . ' - ' . $teCampusRow->name) : 'Campus not set';
    $teFacultyRow = $faculties->firstWhere('id', $timetables->faculty_id);
    $teFacultyName = $teFacultyRow ? trim($teFacultyRow->code . ' - ' . $teFacultyRow->name) : 'Faculty not set';
    $teStart = optional($timetables->start_date)->format('d M Y') ?: '—';
    $teEnd = optional($timetables->end_date)->format('d M Y') ?: '—';
    $tePublished = $timetables->publish_status == 'Y';
@endphp

<div class="te-overview">
    <div class="te-overview-copy">
        <span class="te-eyebrow"><i class="fa fa-calendar-check-o"></i> Timetable workspace</span>
        <h2>{{ $timetables->name }}</h2>
        <p>{{ $timetables->description ?: 'No description has been added for this timetable yet.' }}</p>
        <div class="te-meta-row">
            <span class="te-meta-chip"><i class="fa fa-graduation-cap"></i> {{ $teSessionName }}</span>
            <span class="te-meta-chip"><i class="fa fa-map-marker"></i> {{ $teCampusName }}</span>
            <span class="te-meta-chip"><i class="fa fa-university"></i> {{ $teFacultyName }}</span>
            <span class="te-meta-chip"><i class="fa fa-calendar"></i> {{ $teStart }} &ndash; {{ $teEnd }}</span>
        </div>
    </div>
    <div class="te-overview-side">
        <div class="te-status-line">
            <span class="te-status-pill {{ $tePublished ? 'is-live' : '' }}"><i class="fa fa-circle"></i> {{ $tePublished ? 'Published' : 'Draft' }}</span>
            @if($slotedCount > 0)
                <span class="te-lock-pill"><i class="fa fa-lock"></i> Core fields locked</span>
            @endif
        </div>
        <div class="te-progress-head">
            <div>
                <span class="te-progress-label">Scheduling progress</span>
                <strong>{{ $teProgress }}%</strong>
            </div>
            <span>{{ $teScheduled }} / {{ $teTotalCourses }} classes</span>
        </div>
        <div class="te-progress-track">
            <div class="te-progress-fill" style="width: {{ $teProgress }}%;"></div>
        </div>
        <div class="te-stat-grid">
            <div class="te-stat"><span>Scheduled</span><strong>{{ $teScheduled }}</strong></div>
            <div class="te-stat"><span>Pending</span><strong>{{ $tePending }}</strong></div>
            <div class="te-stat"><span>Unslotted</span><strong>{{ $teUnslotted }}</strong></div>
            <div class="te-stat"><span>Spaces</span><strong>{{ $teRoomSelected }}<small>/{{ $teRoomTotal }}</small></strong></div>
        </div>
    </div>
</div>

@if($slotedCount > 0)
    <div class="te-lock-note">
        <i class="fa fa-info-circle"></i>
        <span>{{ $teScheduled }} classes are already scheduled. Core timetable fields are locked to protect the current schedule. You can still adjust constraints, spaces, or unslot classes below.</span>
    </div>
@endif

<nav class="te-subnav" aria-label="Timetable sections">
    <div class="te-subnav-links">
        <a href="#te-basics" class="te-subnav-link active" data-target="te-basics"><i class="fa fa-info-circle"></i> Profile</a>
        <a href="#te-details" class="te-subnav-link" data-target="te-details"><i class="fa fa-graduation-cap"></i> Placement</a>
        <a href="#te-criteria" class="te-subnav-link" data-target="te-criteria"><i class="fa fa-sliders"></i> Criteria</a>
        <a href="#te-spaces" class="te-subnav-link" data-target="te-spaces"><i class="fa fa-building-o"></i> Spaces</a>
        <a href="#te-constraints" class="te-subnav-link" data-target="te-constraints"><i class="fa fa-tasks"></i> Constraints</a>
    </div>
    <span class="te-subnav-meta"><i class="fa fa-database"></i> {{ $teTotalCourses }} classes in this timetable</span>
</nav>
