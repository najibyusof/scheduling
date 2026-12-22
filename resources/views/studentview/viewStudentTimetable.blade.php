<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Student Timetable · Class Scheduling System</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    @vite(['resources/css/app.css'])

    <script src="{{ asset('viewStudent/js/jquery-2.2.4.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" charset="utf-8"></script>
</head>

<body class="hope-public">
    <header class="hope-landing-nav">
        <div class="hope-landing-nav-inner">
            <a href="{{ route('welcome') }}" class="hope-landing-brand">
                <span class="hope-landing-logo">
                    <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System">
                </span>
                <span class="hope-landing-brand-text">
                    <strong>Class Scheduling System</strong>
                    <small>Student timetable</small>
                </span>
            </a>
            <nav class="hope-landing-actions" aria-label="Account">
                <a href="{{ route('welcome') }}" class="hope-btn hope-btn-ghost">Home</a>
                <a href="{{ route('login') }}" class="hope-btn hope-btn-primary">Sign in <i class="fa fa-arrow-right"></i></a>
            </nav>
        </div>
    </header>

    <main class="hope-public-main">
        <section class="hope-public-hero">
            <span class="hope-landing-eyebrow">Public timetable view</span>
            <h1>Student timetable</h1>
            <p>Search the published class timetable by campus, faculty, academic session or course. No account is needed.</p>
        </section>

        <section class="hope-public-card" aria-label="Timetable search">
            <form id="viewtimetable" class="faculty" action="{{ route('studentview.viewStudentTimetable') }}" method="post">
                {{csrf_field()}}
                <div class="hope-filter-grid">
                    <div class="hope-field">
                        <label for="campus">Campus</label>
                        <select class="form-control campus" id="campus" name="campus">
                            <option selected value="">Select Campus</option>
                            @if(isset($formData))
                            @foreach($campuses as $campus)
                            <option value="{{ $campus->id }}" {{ $formData['campus']=="$campus->id"?"selected":"" }}>{{ $campus->code }} - {{ $campus->name }}</option>
                            @endforeach
                            @else
                            @foreach($campuses as $campus)
                            <option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="hope-field">
                        <label for="faculty">Faculty</label>
                        <select class="form-control faculty" id="faculty" name="faculty">
                            <option selected value="">Select Faculty</option>
                            @if(isset($formData))
                            @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}" {{ $formData['faculty']=="$faculty->id"?"selected":"" }}>{{ $faculty->code }} - {{ $faculty->name }}</option>
                            @endforeach
                            @else
                            @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->code }} - {{ $faculty->name }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="hope-field">
                        <label for="academicsession">Academic Session</label>
                        <select class="form-control academicsession" id="academicsession" name="academicsession">
                            <option selected value="">Select Academic Session</option>
                            @foreach($academicsessions as $academicsession)
                                @if(isset($formData))
                                    <option value="{{ $academicsession->id }}" {{ $formData['academicsession']=="$academicsession->id"?"selected":"" }}>{{ $academicsession->academic_session_name }}</option>
                                @else
                                    <option value="{{ $academicsession->id }}">{{ $academicsession->academic_session_name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="hope-field">
                        <label for="course">Course</label>
                        <input type="text" class="form-control" id="course" name="course" value="{{ isset($formData)?$formData['course']:null }}" placeholder="Enter Course Code/Course Name">
                    </div>
                </div>
                <div class="hope-filter-actions">
                    <button class="hope-btn hope-btn-primary goSearch" type="button"><i class="fa fa-search"></i> Search</button>
                    <a href="{{ route('studentview.listtimetable') }}" role="button" class="hope-btn hope-btn-ghost"><i class="fa fa-repeat"></i> Reset</a>
                </div>
            </form>
        </section>

        <section id="resultsearch" class="hope-public-card hope-results" aria-label="Timetable results">
            <div class="hope-results-head">
                <div id="resultLabel" class="hope-results-meta">
                    <span class="hope-results-meta-item"><i class="fa fa-map-marker"></i> Campus: <strong><span id="campus_code"></span> - <span id="campus_name"></span></strong></span>
                    <span class="hope-results-meta-item"><i class="fa fa-building-o"></i> Faculty: <strong><span id="faculty_code"></span> - <span id="faculty_name"></span></strong></span>
                </div>
                <div class="hope-results-actions" id="exportActions" style="display:none;">
                    <form class="inline" id="excelForm" name="excelForm" method="post" action={{ route('studentview.viewlistExcel') }}>
                        {{csrf_field()}}
                        <input type="hidden" name="excelacademicsession" id="excelacademicsession" value="">
                        <input type="hidden" name="excelcampus" id="excelcampus" value="">
                        <input type="hidden" name="excelfaculty" id="excelfaculty" value="">
                        <input type="hidden" name="excelcourse" id="excelcourse" value="">
                        <button type="submit" id="excel" class="hope-btn hope-btn-ghost" disabled>Export to Excel <i class="fa fa-file-excel-o"></i></button>
                    </form>
                    <form class="inline" id="pdfForm" name="pdfForm" method="post" action={{ route('studentview.viewlistPDF') }}>
                        {{csrf_field()}}
                        <input type="hidden" name="pdfacademicsession" id="pdfacademicsession" value="">
                        <input type="hidden" name="pdfcampus" id="pdfcampus" value="">
                        <input type="hidden" name="pdffaculty" id="pdffaculty" value="">
                        <input type="hidden" name="pdfcourse" id="pdfcourse" value="">
                        <button type="submit" id="pdf" class="hope-btn hope-btn-ghost" disabled>Export to PDF <i class="fa fa-file-pdf-o"></i></button>
                    </form>
                </div>
            </div>
            <p id="searchHint" class="hope-table-note">
                <i class="fa fa-info-circle" aria-hidden="true"></i>
                <span>Choose a campus, faculty, academic session or course, then select Search to see the timetable.</span>
            </p>
            <div class="hope-results-table" id="table-wrapper" style="display:none;">
                <table id="result" class="table table-striped" style="width:100%"></table>
            </div>
        </section>
    </main>

    <footer class="hope-public-footer">
        © {{ date('Y') }} Class Scheduling System. All rights reserved.
    </footer>

    <script type="text/javascript">
$(document).ready(function(){

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var table = $('#result').DataTable( {
        "serverMethod": "post",
        "serverSide" : true,
        "deferLoading": 0,
        "processing": true,
        "language": {
            "emptyTable": "No timetable is on display for this selection. Check your filters, or contact your faculty.",
            "processing": "Loading timetable..."
        },
        "responsive" : true,
        "paging":   true,
        "ordering": false,
        "info":     false,
        "searching" : false,
        "pagingType": "simple_numbers",
        "lengthMenu": [ 10, 25, 50, 75, 100 ] ,
        "lengthChange": false ,
        "pageLength" : 10,
        "ajax":{

            "url": "{{ route('studentview.listtimetable') }}",
            "data": function (d){

                d.src = "datatable" ;

                d.campus = $("#campus").val();
                d.faculty = $("#faculty").val();
                d.course = $("#course").val();
                d.academicsession = $("#academicsession").val();

            },
            "dataSrc": function(data){
                setExportEnabled((data.data || []).length > 0);
                $("#campus_code").html(data.campus_code);
                $("#campus_name").html(data.campus_name);
                $("#faculty_code").html(data.faculty_code);
                $("#faculty_name").html(data.faculty_name);
                $("#excelacademicsession").val($("#academicsession").val());
                $("#excelcampus").val($("#campus").val());
                $("#excelfaculty").val($("#faculty").val());
                $("#excelcourse").val($("#course").val());

                $("#pdfacademicsession").val($("#academicsession").val());
                $("#pdfcampus").val($("#campus").val());
                $("#pdffaculty").val($("#faculty").val());
                $("#pdfcourse").val($("#course").val());
                return data.data || [];

            }
        },
        "columns":[
            { "data": "academic_session_name", "title":"Academic Session", "createdCell": function (td) { td.setAttribute('data-label', 'Academic Session'); } },
            {
                "data": "subject_id", "title":"Course",
                "createdCell": function (td) { td.setAttribute('data-label', 'Course'); },
                "render":  function ( data, type, row, meta ) {
                    return row["subject_code"] + ' - ' + row["subject_name"];
                }
            },
            { "data": "day", "title":"Day", "createdCell": function (td) { td.setAttribute('data-label', 'Day'); } },
            { "data": "start_time", "title":"Start Time", "createdCell": function (td) { td.setAttribute('data-label', 'Start Time'); } },
            { "data": "end_time", "title":"End Time", "createdCell": function (td) { td.setAttribute('data-label', 'End Time'); } },
            {
                "data": "classes_name", "title":"Class Name (Group(s))",
                "createdCell": function (td) { td.setAttribute('data-label', 'Class Name (Group(s))'); },
                "render": function (data, type, row, meta){
                    return row["classes_name"]+' ('+row['groups_name']+')';
                }
            },
            { "data": "name", "title":"Room", "createdCell": function (td) { td.setAttribute('data-label', 'Room'); } },
            { "data": "lecturer", "title":"Lecturer", "createdCell": function (td) { td.setAttribute('data-label', 'Lecturer'); } },
        ]
    });
    var $exportActions = $("#exportActions");
    function setExportEnabled(enabled) {
        $exportActions.toggle(enabled);
        $exportActions.find('button').prop('disabled', !enabled);
    }
    function getFilters() {
        return {
            campus: $.trim($("#campus").val() || ''),
            faculty: $.trim($("#faculty").val() || ''),
            academicsession: $.trim($("#academicsession").val() || ''),
            course: $.trim($("#course").val() || '')
        };
    }

    function hasAnyFilter(filters) {
        return filters.campus !== '' || filters.faculty !== '' || filters.academicsession !== '' || filters.course !== '';
    }

    function readFiltersFromUrl() {
        if (typeof URLSearchParams === 'undefined') {
            return;
        }
        var params = new URLSearchParams(window.location.search);
        var setSelect = function (id, value) {
            var $select = $('#' + id);
            if (!value) {
                return;
            }
            var exists = $select.find('option').filter(function () {
                return this.value === value;
            }).length > 0;
            if (exists) {
                $select.val(value);
            }
        };
        setSelect('campus', params.get('campus'));
        setSelect('faculty', params.get('faculty'));
        setSelect('academicsession', params.get('academicsession'));
        var course = params.get('course');
        if (course) {
            $("#course").val(course);
        }
    }

    function syncUrlFromFilters() {
        var filters = getFilters();
        var params = new URLSearchParams();
        if (filters.campus !== '') { params.set('campus', filters.campus); }
        if (filters.faculty !== '') { params.set('faculty', filters.faculty); }
        if (filters.academicsession !== '') { params.set('academicsession', filters.academicsession); }
        if (filters.course !== '') { params.set('course', filters.course); }
        var query = params.toString();
        var newUrl = window.location.pathname + (query ? '?' + query : '');
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', newUrl);
        }
    }

    function runSearch() {
        var filters = getFilters();
        if (!hasAnyFilter(filters)) {
            setExportEnabled(false);
            $("#resultLabel").hide();
            $("#table-wrapper").hide();
            $("#searchHint").show();
            return;
        }

        setExportEnabled(false);
        $("#searchHint").hide();
        $("#buttons").show();
        $("#resultLabel").show();
        $("#table-wrapper").show();
        table.draw();
    }

    setExportEnabled(false);
    $("#button").hide();
    $("#resultLabel").hide();
    $("#table-wrapper").hide();
    $("#searchHint").show();
    $('.goSearch').click(function(){
        syncUrlFromFilters();
        runSearch();
    });

    readFiltersFromUrl();
    if (hasAnyFilter(getFilters())) {
        runSearch();
    }

});
    </script>
</body>
</html>
