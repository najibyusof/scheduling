@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-users',
    'title' => 'Lecturer Workload Report',
    'subtitle' => 'View and export lecturer teaching workload by session, campus, faculty and lecturer.',
    'chips' => ['Report Management' => 'fa fa-tasks'],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box hope-preset-card">
            <div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <i class="fa fa-filter"></i> Lecturer workload report filters
                    </h3>
                </div>
            </div>

            <form id="search-form" name="search-form" method="post" action="{{ route('report.viewLecturerWorkload') }}">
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
                            <label>Lecturer</label>
                            <select id="lecturer" name="lecturer" class="form-control select2" style="width: 100%">
                                <option value="">All Lecturers</option>
                                @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->users_id }}">{{ $lecturer->name }} - {{ $lecturer->username }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Track / Grade (optional)</label>
                            <select id="track_grade" name="track_grade" class="form-control">
                                <option value="">All Tracks / Grades</option>
                                <optgroup label="Tracks">
                                    @foreach ($tracks as $track)
                                        <option value="track_{{ $track->id }}">{{ $track->lecturer_track_code }} - {{ $track->lecturer_track_name }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Grades">
                                    @foreach ($grades as $grade)
                                        <option value="grade_{{ $grade }}">{{ $grade }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Publish Status</label>
                            <select id="publish" name="publish" class="form-control">
                                <option value="">All Publish Status</option>
                                <option value="Y">Published</option>
                                <option value="N">Unpublished</option>
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Week (optional)</label>
                            <select id="week" name="week" class="form-control">
                                <option value="">Select Week</option>
                                @foreach ($weeks as $week)
                                    <option value="{{ $week->id }}"
                                        data-session="{{ $week->academic_session_id }}"
                                        data-start="{{ $week->lecturer_week_start_date->format('Y-m-d') }}"
                                        data-end="{{ $week->lecturer_week_end_date->format('Y-m-d') }}">
                                        {{ $week->lecturer_week_name }} ({{ $week->lecturer_week_start_date->format('d/m/Y') }} - {{ $week->lecturer_week_end_date->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Start Date (optional)</label>
                            <input type="date" id="start_date" name="start_date" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>End Date (optional)</label>
                            <input type="date" id="end_date" name="end_date" class="form-control">
                        </div>
                        <div class="col-md-9 form-group">
                            <label>&nbsp;</label>
                            <div class="pull-right">
                                <button class="btn btn-primary fncsearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('report.viewLecturerWorkload') }}" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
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
                        <i class="fa fa-table"></i> Lecturer workload report result
                    </h3>
                </div>
                <div class="col-md-6">
                    <div class="hope-preset-actions">
                        <form class="inline exportForm" method="post" action="{{ route('report.exportLecturerWorkloadExcel') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="academicsession" class="exportFilter" data-filter="academicsession" value="">
                            <input type="hidden" name="campus" class="exportFilter" data-filter="campus" value="">
                            <input type="hidden" name="faculty" class="exportFilter" data-filter="faculty" value="">
                            <input type="hidden" name="lecturer" class="exportFilter" data-filter="lecturer" value="">
                            <input type="hidden" name="track_grade" class="exportFilter" data-filter="track_grade" value="">
                            <input type="hidden" name="publish" class="exportFilter" data-filter="publish" value="">
                            <input type="hidden" name="week" class="exportFilter" data-filter="week" value="">
                            <input type="hidden" name="start_date" class="exportFilter" data-filter="start_date" value="">
                            <input type="hidden" name="end_date" class="exportFilter" data-filter="end_date" value="">
                            <button type="submit" class="btn btn-default"><i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;Excel</button>
                        </form>
                        <form class="inline exportForm" method="post" action="{{ route('report.exportLecturerWorkloadPDF') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="academicsession" class="exportFilter" data-filter="academicsession" value="">
                            <input type="hidden" name="campus" class="exportFilter" data-filter="campus" value="">
                            <input type="hidden" name="faculty" class="exportFilter" data-filter="faculty" value="">
                            <input type="hidden" name="lecturer" class="exportFilter" data-filter="lecturer" value="">
                            <input type="hidden" name="track_grade" class="exportFilter" data-filter="track_grade" value="">
                            <input type="hidden" name="publish" class="exportFilter" data-filter="publish" value="">
                            <input type="hidden" name="week" class="exportFilter" data-filter="week" value="">
                            <input type="hidden" name="start_date" class="exportFilter" data-filter="start_date" value="">
                            <input type="hidden" name="end_date" class="exportFilter" data-filter="end_date" value="">
                            <button type="submit" class="btn btn-default"><i class="fa fa-file-pdf-o"></i>&nbsp;&nbsp;PDF</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="box-body hope-preset-body">
                <div class="hope-preset-table-wrap">
                    <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact" width="100%">
                        <thead>
                            <tr>
                                <th>Lecturer Name</th>
                                <th>Username / Staff No.</th>
                                <th>Grade</th>
                                <th>Faculty / Department</th>
                                <th>Campus</th>
                                <th>Track / Plan</th>
                                <th>Daily Hour Limit</th>
                                <th>Weekly Hour Limit</th>
                                <th>Actual Teaching Hours</th>
                                <th>Session Count</th>
                                <th>Class Count</th>
                                <th>Course Count</th>
                                <th>Remaining Hours</th>
                                <th>Over-Limit</th>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.select2').select2({ width: '100%' });

        function setExportFilters() {
            $('.exportFilter').each(function () {
                $(this).val($('#' + $(this).data('filter')).val());
            });
        }

        function filterWeeks() {
            var session = $('#academicsession').val();
            var $week = $('#week');
            $week.find('option[data-session]').each(function () {
                var matches = !!session && $(this).data('session').toString() === session.toString();
                $(this).prop('disabled', !matches).toggle(matches);
            });
            var $selected = $week.find('option:selected');
            if (!$selected.is('[data-session]') || !session || $selected.data('session').toString() !== session.toString()) {
                $week.val('');
            }
        }

        $('#academicsession').on('change', function () {
            filterWeeks();
        });

        $('#week').on('change', function () {
            var $option = $(this).find('option:selected');
            if ($option.is('[data-session]')) {
                $('#start_date').val($option.data('start'));
                $('#end_date').val($option.data('end'));
            }
        });

        $('#search-form').on('submit', function (event) {
            event.preventDefault();
            $('.fncsearch').click();
        });

        $('.exportForm').on('submit', function () {
            setExportFilters();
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
            setExportFilters();
            $('#dvResult').show();
            table.draw();
        });

        filterWeeks();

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
                "url": "{{ route('report.listLecturerWorkload') }}",
                "data": function (d) {
                    d.academicsession = $('#academicsession').val();
                    d.campus = $('#campus').val();
                    d.faculty = $('#faculty').val();
                    d.lecturer = $('#lecturer').val();
                    d.track_grade = $('#track_grade').val();
                    d.publish = $('#publish').val();
                    d.week = $('#week').val();
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                },
                "dataSrc": "data"
            },
            "columns": [
                {"data": "name"},
                {"data": "username"},
                {
                    "data": "grade",
                    "class": "text-center",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "faculty_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "campus_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "track_plan",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {"data": "max_hour_day", "class": "text-center"},
                {"data": "max_hour_week", "class": "text-center"},
                {
                    "data": "actual_hours",
                    "class": "text-center",
                    "render": function (data) {
                        return Number(data || 0).toFixed(2);
                    }
                },
                {"data": "session_count", "class": "text-center"},
                {"data": "class_count", "class": "text-center"},
                {"data": "course_count", "class": "text-center"},
                {
                    "data": "remaining_hours",
                    "class": "text-center",
                    "render": function (data) {
                        return Number(data || 0).toFixed(2);
                    }
                },
                {
                    "data": "over_limit",
                    "class": "text-center",
                    "render": function (data) {
                        return data === 'Y'
                            ? '<span class="hope-status-pill is-inactive"><i class="fa fa-minus-circle"></i> Yes</span>'
                            : '<span class="hope-status-pill is-active"><i class="fa fa-check-circle"></i> No</span>';
                    }
                }
            ]
        });
    });
</script>
@endsection
