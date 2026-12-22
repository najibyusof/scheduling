<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Page Title -->
    <title>iClaSS</title>

    <!-- Stylesheet -->
    <link href="{{ asset('viewStudent/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('viewStudent/css/jquery-ui.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('viewStudent/css/animate.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('viewStudent/css/css-plugin-collections.css') }}" rel="stylesheet"/>
    <!-- CSS | menuzord megamenu skins -->
    <link id="menuzord-menu-skins" href="{{ asset('viewStudent/css/menuzord-skins/menuzord-rounded-boxed.css') }}" rel="stylesheet"/>
    <!-- CSS | Main style file -->
    <link href="{{ asset('viewStudent/css/style-main.css') }}" rel="stylesheet" type="text/css">
    <!-- CSS | Custom Margin Padding Collection -->
    <link href="{{ asset('viewStudent/css/custom-bootstrap-margin-padding.css') }}" rel="stylesheet" type="text/css">
    <!-- CSS | Responsive media queries -->
    <link href="{{ asset('viewStudent/css/responsive.css') }}" rel="stylesheet" type="text/css">
    <!-- CSS | Style css. This is the file where you can place your own custom css code. Just uncomment it and use it. -->
    <!-- <link href="css/style.css" rel="stylesheet" type="text/css"> -->

    <!-- Revolution Slider 5.x CSS settings -->
    <link  href="{{ asset('viewStudent/js/revolution-slider/css/settings.css') }}" rel="stylesheet" type="text/css"/>
    <link  href="{{ asset('viewStudent/js/revolution-slider/css/layers.css') }}" rel="stylesheet" type="text/css"/>
    <link  href="{{ asset('viewStudent/js/revolution-slider/css/navigation.css') }}" rel="stylesheet" type="text/css"/>

    <!-- CSS | Theme Color -->
    <link href="{{ asset('viewStudent/css/colors/theme-skin-color-set-1.css') }}" rel="stylesheet" type="text/css">

    <!-- external javascripts -->
    <script src="{{ asset('viewStudent/js/jquery-2.2.4.min.js') }}"></script>
    <script src="{{ asset('viewStudent/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('viewStudent/js/bootstrap.min.js') }}"></script>
    <!-- JS | jquery plugin collection for this theme -->
    <script src="{{ asset('viewStudent/js/jquery-plugin-collection.js') }}"></script>

    <!-- Revolution Slider 5.x SCRIPTS -->
    <script src="{{ asset('viewStudent/js/revolution-slider/js/jquery.themepunch.tools.min.js') }}"></script>
    <script src="{{ asset('viewStudent/js/revolution-slider/js/jquery.themepunch.revolution.min.js') }}"></script>

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="boxed-layout hold-transition pt-40 pb-50 pt-sm-0" background="{{ asset('images/schedulingbackground.jpg') }}" style="background-repeat: no-repeat" width="100%" height="100%">
<div id="wrapper" class="clearfix">
    <!-- Start main-content -->
    <div class="main-content">

        <!-- Section: home -->
        <section id="home" class="divider" style="background: linear-gradient(135deg, #1f6f95, #2f8f83); padding: 28px 15px; text-align: center; color: #fff;">
          <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling System" style="width: 110px; height: 110px; background: #fff; border-radius: 16px; padding: 6px;">
          <h1 style="color: #fff; margin: 12px 0 0; font-weight: 700;">Class Scheduling System</h1>
        </section>

        <!-- Section: about -->
        <section id="search" style="height: 100%">
            <div class="container-fluid" style="max-width:1800px">
                <div class="row">
                    <div class="col-md-12">
                        <form id="viewtimetable" class="faculty mt-5" action="{{ route('studentview.viewStudentTimetable') }}" method="post">
                            {{csrf_field()}}
                            <div class="col-md-3">
                                <label for="campus">Campus</label>
                                <select class="form-control campus" id="campus" name="campus" style="width:100%; height: 100%">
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
                            <div class="col-md-3">
                                <label for="faculty">Faculty</label>
                                <select class="form-control faculty" id="faculty" name="faculty" style="width:100%; height: 100%">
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
                            <div class="col-md-3">
                                <label for="academicsession">Academic Session</label>
                                <select class="form-control academicsession" id="academicsession" name="academicsession" style="width:100%; height: 100%">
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
                            <div class="col-md-3">
                                <label for="course">Course</label>
                                <input type="text" class="form-control" id="course" name="course" value="{{ isset($formData)?$formData['course']:null }}" style="width:100%; height: 90%" placeholder="Enter Course Code/Course Name">
                            </div>
                            <div class="col-md-12">
                                <div class="pull-right"><br>
                                    <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                    <a href="{{ route('studentview.listtimetable') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Services -->
        <section id="resultsearch" style="background-color: #f2e6ff; max-width:1850px">
            <div class="container-fluid" style="max-width: 1850px; min-height: 560px; position: static">
                <div class="section-title text-center">
                    <div class="row">
                        <div class="col-md-6">
                            <table id="resultLabel" style="border:none;">
                                <tr>
                                    <td style="border:none;"><label>Campus:</label></td>
                                    <td style="border:none;"><label id="campus_code"></label> - <label id="campus_name"></label></td>
                                </tr>
                                <tr>
                                    <td style="border:none;"><label>Faculty:</label></td>
                                    <td style="border:none;"><label id="faculty_code"></label> - <label id="faculty_name"></label></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6 pull-right">
                            <div class="pull-right" style="display:block;margin-bottom:10px;">
                                <form class="inline pull-right" id="excelForm" name="excelForm" method="post" action={{ route('studentview.viewlistExcel') }}>
                                    {{csrf_field()}}
                                    <input type="hidden" name="excelacademicsession" id="excelacademicsession" value="">
                                    <input type="hidden" name="excelcampus" id="excelcampus" value="">
                                    <input type="hidden" name="excelfaculty" id="excelfaculty" value="">
                                    <input type="hidden" name="excelcourse" id="excelcourse" value="">
                                    <button type="submit" id="excel" class="btn btn-primary btn-sm">Export to Excel <i class="fa fa-file-excel-o"></i></button>
                                </form>

                                <form class="inline pull-right" style="margin-right:2px;" id="pdfForm" name="pdfForm" method="post" action={{ route('studentview.viewlistPDF') }}>
                                    {{csrf_field()}}
                                    <input type="hidden" name="pdfacademicsession" id="pdfacademicsession" value="">
                                    <input type="hidden" name="pdfcampus" id="pdfcampus" value="">
                                    <input type="hidden" name="pdffaculty" id="pdffaculty" value="">
                                    <input type="hidden" name="pdfcourse" id="pdfcourse" value="">
                                    <button type="submit" id="pdf" class="btn btn-primary btn-sm">Export to PDF <i class="fa fa-file-pdf-o"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table id="result" class="table table-striped" style="width:100%"></table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- end main-content -->

    <!-- Footer -->
    <footer id="footer" class="footer divider layer-overlay overlay-dark-9">
        <div class="container-fluid bg-theme-colored p-20">
            <div class="row text-center">
                <div class="col-md-12">
                    <p class="text-white font-11 m-0">Copyright &copy;2019 Class Scheduling System. All Rights Reserved</p>
                </div>
            </div>
        </div>
    </footer>
</div>
</body>
<!-- end wrapper -->

<!-- Footer Scripts -->
<!-- JS | Custom script for all pages -->
<!-- SlimScroll -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" charset="utf-8"></script>
<script type="text/javascript">
$(document).ready(function(){

    // $('#course').select2();
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    var table = $('#result').DataTable( {
        "serverMethod": "post",
        "serverSide" : true,
        "processing": true,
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
                // console.log(data.data);
                // console.log(data.recordsTotal);
                // console.log(data.query);
                return data.data;

            }
        },
        "columns":[
            { "data": "academic_session_name", "title":"Academic Session" },
            {
                "data": "subject_id", "title":"Course",
                "render":  function ( data, type, row, meta ) {
                    return row["subject_code"] + ' - ' + row["subject_name"];
                }
            },
            { "data": "day", "title":"Day" },
            { "data": "start_time", "title":"Start Time" },
            { "data": "end_time", "title":"End Time" },
            { 
                "data": "classes_name", "title":"Class Name (Group(s))", 
                "render": function (data, type, row, meta){
                    return row["classes_name"]+' ('+row['groups_name']+')';
                }
            },
            { "data": "name", "title":"Room" },
            { "data": "lecturer", "title":"Lecturer" },
        ]
    });
    $("#button").hide();
    $("#resultLabel").hide();
    $("#table-wrapper").hide();
    $('.goSearch').click(function(){
        $("#buttons").show();
        $("#resultLabel").show();
        $("#table-wrapper").show();
        table.draw();

    });

    // var buttons = new $.fn.dataTable.Buttons(table, {
    //     buttons: [
    //         {
    //             extend: 'excelHtml5',
    //             text:'Excel <i class="fa fa-file-excel-o"></i>',
    //             exportOptions: {
    //                 columns: ':visible:not(.not-export-col)'
    //             }
    //         },
    //         {
    //             extend: 'pdfHtml5',
    //             text:'PDF <i class="fa fa-file-pdf-o"></i>',
    //             exportOptions: {
    //                 columns: ':visible:not(.not-export-col)',
    //             },
    //             filename: 'Timetable Information',
    //             orientation: 'landscape',
    //             pageSize: 'A4',
    //             title : 'Timetable Information Report'
    //         },
    //         'colvis'
    //     ]

    // }).container().appendTo($('#button'));
});
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>

<style type="text/css">
.dt-button-collection a.buttons-columnVisibility:before,
.dt-button-collection a.buttons-columnVisibility.active span:before {
    display:block;
    position:absolute;
    top:1.2em;
    left:0;
    width:12px;
    height:12px;
    box-sizing:border-box;
}

.dt-button-collection a.buttons-columnVisibility:before {
    content:' ';
    margin-top:-6px;
    margin-left:10px;
    border:1px solid black;
    border-radius:3px;
}

.dt-button-collection a.buttons-columnVisibility.active span:before {
    color: red;
    content:'\2714';
    margin-top:-11px;
    margin-left:12px;
    text-align:center;
    text-shadow:1px 1px #DDD, -1px -1px #DDD, 1px -1px #DDD, -1px 1px #DDD;
}

.dt-button-collection a.buttons-columnVisibility span {
    margin-left:20px;
}

.thcustom {
    text-align: center;
    vertical-align: top;
}
</style>

</html>
