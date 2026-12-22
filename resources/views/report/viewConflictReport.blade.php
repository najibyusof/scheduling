@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-exclamation-triangle',
    'title' => 'Conflict Report',
    'subtitle' => 'View saved timetable audit conflicts and current timetable clashes.',
    'chips' => ['Report Management' => 'fa fa-tasks'],
])
@endsection
@section('content')
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box hope-preset-card">
            <div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <i class="fa fa-filter"></i> Conflict report filters
                    </h3>
                </div>
            </div>

            <form id="search-form" name="search-form" method="post" action="{{ route('report.viewConflictReport') }}">
                {{ csrf_field() }}
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Academic Session</label><span class="text-red">*</span>
                            <select id="academicsession" name="academicsession" class="form-control">
                                <option value="">Select Academic Session</option>
                                @foreach ($academicsessions as $academicsession)
                                    <option value="{{ $academicsession->id }}">{{ $academicsession->academic_session_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Campus</label>
                            <select id="campus" name="campus" class="form-control">
                                <option value="">Select Campus</option>
                                @foreach ($campuses as $campus)
                                    <option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Faculty / Department</label>
                            <select id="faculty" name="faculty" class="form-control">
                                <option value="">Select Faculty / Department</option>
                                @foreach ($faculties as $faculty)
                                    <option value="{{ $faculty->id }}">{{ $faculty->code }} - {{ $faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Timetable</label>
                            <select id="timetable" name="timetable" class="form-control">
                                <option value="">All Timetables</option>
                                @foreach ($timetables as $timetable)
                                    <option value="{{ $timetable->timetables_id }}">
                                        {{ $timetable->name }} ({{ $timetable->publish_status == 'Y' ? 'Published' : 'Unpublished' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Publish Status</label>
                            <select id="publish" name="publish" class="form-control">
                                <option value="">All Publish Status</option>
                                <option value="Y">Published</option>
                                <option value="N">Unpublished</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Conflict Type / Validation Type</label>
                            <select id="validation_type" name="validation_type" class="form-control">
                                <option value="">All Conflict Types</option>
                                @foreach ($validationtypes as $validationtype)
                                    <option value="{{ $validationtype->id }}">{{ $validationtype->description }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Room</label>
                            <select id="room" name="room" class="form-control">
                                <option value="">All Rooms</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->code }} - {{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Lecturer</label>
                            <select id="lecturer" name="lecturer" class="form-control">
                                <option value="">All Lecturers</option>
                                @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->users_id }}">{{ $lecturer->name }} ({{ $lecturer->username }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Class / Student Group</label>
                            <select id="class_group" name="class_group" class="form-control">
                                <option value="">All Classes / Student Groups</option>
                                <optgroup label="Classes">
                                    @foreach ($classes as $class)
                                        <option value="class_{{ $class->id }}">{{ $class->classes_code }} - {{ $class->classes_name }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Student Groups">
                                    @foreach ($studentgroups as $studentgroup)
                                        <option value="group_{{ $studentgroup->id }}">{{ $studentgroup->group_name }} (ID: {{ $studentgroup->id }})</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Course / Subject</label>
                            <select id="course" name="course" class="form-control">
                                <option value="">All Courses / Subjects</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Day</label>
                            <select id="day" name="day" class="form-control">
                                <option value="">All Days</option>
                                @foreach ($days as $day)
                                    <option value="{{ $day->id }}">{{ $day->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Show Only Conflicts</label>
                            <select id="show_only" name="show_only" class="form-control">
                                <option value="Y" selected>Yes</option>
                                <option value="N">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Start Date (optional)</label>
                            <input type="date" id="start_date" name="start_date" class="form-control">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>End Date (optional)</label>
                            <input type="date" id="end_date" name="end_date" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>&nbsp;</label>
                            <div class="pull-right">
                                <button class="btn btn-primary fncsearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('report.viewConflictReport') }}" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="box hope-preset-card" id="dvResult" style="display:none;">
            <div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <i class="fa fa-table"></i> Conflict report result
                    </h3>
                </div>
            </div>

            <div class="box-body hope-preset-body">
                <div class="hope-preset-table-wrap">
                    <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact" width="100%">
                        <thead>
                            <tr>
                                <th>Conflict Type</th>
                                <th>Validation Name</th>
                                <th>Conflict Status</th>
                                <th>Timetable</th>
                                <th>Academic Session</th>
                                <th>Day</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Course / Subject</th>
                                <th>Class</th>
                                <th>Student Group</th>
                                <th>Lecturer</th>
                                <th>Room</th>
                                <th>Class Activity</th>
                                <th>Remark / Reason</th>
                                <th>Source</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
@include('partials.dateRangeValidation')
<script type="text/javascript">
    $(document).ready(function () {
        $('#search-form').on('submit', function (event) {
            event.preventDefault();
            $('.fncsearch').click();
        });

        $('#start_date, #end_date').on('change', function () {
            if (hopeIsEndBeforeStart($('#start_date').val(), $('#end_date').val())) {
                hopeWarnEndBeforeStart($('#end_date'), false);
            }
        });

        $('.fncsearch').click(function () {
            if ($('#academicsession').val() == '') {
                toastr.error('Please select academic session', 'Notification');
                return;
            }
            if (hopeIsEndBeforeStart($('#start_date').val(), $('#end_date').val())) {
                toastr.error('End date cannot be less than start date.', 'Failure!');
                return;
            }
            $('#dvResult').show();
            table.draw();
        });

        var table = $('#result').DataTable({
            "serverMethod": "post",
            "serverSide": true,
            "processing": true,
            "responsive": true,
            "paging": true,
            "ordering": false,
            "info": true,
            "searching": false,
            "pagingType": "simple_numbers",
            "lengthMenu": [10, 25, 50, 75, 100],
            "lengthChange": true,
            "pageLength": 10,
            "ajax": {
                "url": "{{ route('report.listConflictReport') }}",
                "data": function (d) {
                    d.academicsession = $('#academicsession').val();
                    d.campus = $('#campus').val();
                    d.faculty = $('#faculty').val();
                    d.timetable = $('#timetable').val();
                    d.publish = $('#publish').val();
                    d.validation_type = $('#validation_type').val();
                    d.room = $('#room').val();
                    d.lecturer = $('#lecturer').val();
                    d.class_group = $('#class_group').val();
                    d.course = $('#course').val();
                    d.day = $('#day').val();
                    d.show_only = $('#show_only').val();
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                },
                "dataSrc": "data"
            },
            "columns": [
                {"data": "conflict_type"},
                {
                    "data": "validation_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "conflict_status",
                    "class": "text-center",
                    "render": function (data) {
                        return data === 'Y'
                            ? '<span class="hope-status-pill is-inactive"><i class="fa fa-minus-circle"></i> Conflict</span>'
                            : '<span class="hope-status-pill is-active"><i class="fa fa-check-circle"></i> No Conflict</span>';
                    }
                },
                {"data": "timetable_name"},
                {"data": "academic_session_name"},
                {
                    "data": "day_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "slot_date",
                    "render": function (data) {
                        if (!data) return '-';
                        var parts = data.split('-');
                        return parts.length === 3 ? parts[2] + '/' + parts[1] + '/' + parts[0] : data;
                    }
                },
                {
                    "data": "start_time",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "end_time",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "subject_name",
                    "render": function (data, type, row) {
                        if (!data && !row.subject_code) return '-';
                        return (row.subject_code ? row.subject_code + ' - ' : '') + (data || '');
                    }
                },
                {
                    "data": "classes_name",
                    "render": function (data, type, row) {
                        if (!data && !row.classes_code) return '-';
                        return (row.classes_code ? row.classes_code + ' - ' : '') + (data || '');
                    }
                },
                {
                    "data": "student_group_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "lecturer_name",
                    "render": function (data, type, row) {
                        if (!data) return '-';
                        return row.lecturer_username ? data + ' (' + row.lecturer_username + ')' : data;
                    }
                },
                {
                    "data": "room_name",
                    "render": function (data, type, row) {
                        if (!data && !row.room_code) return '-';
                        return (row.room_code ? row.room_code + ' - ' : '') + (data || '');
                    }
                },
                {
                    "data": "activity_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "remark",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "source",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                }
            ]
        });
    });
</script>
@endsection
