@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-building',
    'title' => 'Room Utilisation Report',
    'subtitle' => 'View and export room utilisation by session, campus, faculty, building and room.',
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
                        <i class="fa fa-filter"></i> Room utilisation report filters
                    </h3>
                </div>
            </div>

            <form id="search-form" name="search-form" method="post" action="{{ route('report.viewRoomUtilisation') }}">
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
                            <label>Publish Status</label>
                            <select id="publish" name="publish" class="form-control">
                                <option value="">All Publish Status</option>
                                <option value="Y">Published</option>
                                <option value="N">Unpublished</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Building</label>
                            <select id="building" name="building" class="form-control">
                                <option value="">Select Building</option>
                                @foreach ($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->code }} - {{ $building->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Level</label>
                            <select id="level" name="level" class="form-control">
                                <option value="">Select Level</option>
                                @foreach ($levels as $level)
                                    <option value="{{ $level->id }}">{{ $level->code }} - {{ $level->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Room Type</label>
                            <select id="room_type" name="room_type" class="form-control">
                                <option value="">Select Room Type</option>
                                @foreach ($roomtypes as $roomtype)
                                    <option value="{{ $roomtype->id }}">{{ $roomtype->room_type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Room</label>
                            <select id="room" name="room" class="form-control">
                                <option value="">Select Room</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->code }} - {{ $room->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Room Status</label>
                            <select id="room_status" name="room_status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="Y">Active</option>
                                <option value="N">Inactive</option>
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
                        <div class="col-md-3 form-group">
                            <label>End Date (optional)</label>
                            <input type="date" id="end_date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary fncsearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('report.viewRoomUtilisation') }}" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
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
                        <i class="fa fa-table"></i> Room utilisation report result
                    </h3>
                </div>
                <div class="col-md-6">
                    <div class="hope-preset-actions">
                        <form class="inline exportForm" method="post" action="{{ route('report.exportRoomUtilisationExcel') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="academicsession" class="exportFilter" data-filter="academicsession" value="">
                            <input type="hidden" name="campus" class="exportFilter" data-filter="campus" value="">
                            <input type="hidden" name="faculty" class="exportFilter" data-filter="faculty" value="">
                            <input type="hidden" name="building" class="exportFilter" data-filter="building" value="">
                            <input type="hidden" name="level" class="exportFilter" data-filter="level" value="">
                            <input type="hidden" name="room_type" class="exportFilter" data-filter="room_type" value="">
                            <input type="hidden" name="room" class="exportFilter" data-filter="room" value="">
                            <input type="hidden" name="room_status" class="exportFilter" data-filter="room_status" value="">
                            <input type="hidden" name="publish" class="exportFilter" data-filter="publish" value="">
                            <input type="hidden" name="week" class="exportFilter" data-filter="week" value="">
                            <input type="hidden" name="start_date" class="exportFilter" data-filter="start_date" value="">
                            <input type="hidden" name="end_date" class="exportFilter" data-filter="end_date" value="">
                            <button type="submit" class="btn btn-default"><i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;Excel</button>
                        </form>
                        <form class="inline exportForm" method="post" action="{{ route('report.exportRoomUtilisationPDF') }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="academicsession" class="exportFilter" data-filter="academicsession" value="">
                            <input type="hidden" name="campus" class="exportFilter" data-filter="campus" value="">
                            <input type="hidden" name="faculty" class="exportFilter" data-filter="faculty" value="">
                            <input type="hidden" name="building" class="exportFilter" data-filter="building" value="">
                            <input type="hidden" name="level" class="exportFilter" data-filter="level" value="">
                            <input type="hidden" name="room_type" class="exportFilter" data-filter="room_type" value="">
                            <input type="hidden" name="room" class="exportFilter" data-filter="room" value="">
                            <input type="hidden" name="room_status" class="exportFilter" data-filter="room_status" value="">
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
                                <th>Room Code</th>
                                <th>Room Name</th>
                                <th>Room Type</th>
                                <th>Building</th>
                                <th>Level</th>
                                <th>Campus</th>
                                <th>Faculty</th>
                                <th>Capacity</th>
                                <th>Scheduled Slots</th>
                                <th>Scheduled Hours</th>
                                <th>Available Slots</th>
                                <th>Available Hours</th>
                                <th>Utilisation (%)</th>
                                <th>Sessions / Classes</th>
                                <th>Courses</th>
                                <th>Lecturers</th>
                                <th>Over Capacity Sessions</th>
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
                "url": "{{ route('report.listRoomUtilisation') }}",
                "data": function (d) {
                    d.academicsession = $('#academicsession').val();
                    d.campus = $('#campus').val();
                    d.faculty = $('#faculty').val();
                    d.building = $('#building').val();
                    d.level = $('#level').val();
                    d.room_type = $('#room_type').val();
                    d.room = $('#room').val();
                    d.room_status = $('#room_status').val();
                    d.publish = $('#publish').val();
                    d.week = $('#week').val();
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                },
                "dataSrc": "data"
            },
            "columns": [
                {"data": "room_code"},
                {"data": "room_name"},
                {
                    "data": "room_type_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "building_name",
                    "render": function (data, type, row) {
                        return row.building_code ? row.building_code + ' - ' + data : '-';
                    }
                },
                {
                    "data": "level_name",
                    "render": function (data) {
                        return data ? data : '-';
                    }
                },
                {
                    "data": "campus_name",
                    "render": function (data, type, row) {
                        return row.campus_code ? row.campus_code + ' - ' + data : '-';
                    }
                },
                {
                    "data": "faculty_name",
                    "render": function (data, type, row) {
                        return row.faculty_code ? row.faculty_code + ' - ' + data : '-';
                    }
                },
                {
                    "data": "capacity",
                    "class": "text-center",
                    "render": function (data) {
                        return data > 0 ? data : '-';
                    }
                },
                {
                    "data": "scheduled_slots",
                    "class": "text-center"
                },
                {
                    "data": "scheduled_hours",
                    "class": "text-center",
                    "render": function (data) {
                        return Number(data).toFixed(2);
                    }
                },
                {
                    "data": "available_slots",
                    "class": "text-center"
                },
                {
                    "data": "available_hours",
                    "class": "text-center",
                    "render": function (data) {
                        return Number(data).toFixed(2);
                    }
                },
                {
                    "data": "utilisation_percent",
                    "class": "text-center",
                    "render": function (data) {
                        return Number(data).toFixed(2) + '%';
                    }
                },
                {
                    "data": "sessions",
                    "class": "text-center"
                },
                {
                    "data": "courses",
                    "class": "text-center"
                },
                {
                    "data": "lecturers",
                    "class": "text-center"
                },
                {
                    "data": "overflow_sessions",
                    "class": "text-center",
                    "render": function (data, type, row) {
                        return row.capacity > 0 ? data : '-';
                    }
                }
            ]
        });
    });
</script>
@endsection
