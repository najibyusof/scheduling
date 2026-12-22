@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-users',
    'title' => 'Class',
    'subtitle' => 'Manage classes, lecturers, groups and rooms.',
    'chips' => ['Timetable Management' => 'fa fa-calendar-o'],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model))
<div class="row">
    @if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
    @else
    <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12 hope-preset-page">
        <div class="box hope-preset-card">
            <div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <i class="fa fa-list"></i> Class directory
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="hope-preset-actions">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
                            @if ($timeslot!='')
                                <a href="{{ route('class.create') }}" class="btn btn-primary pull-right btn-edt-add">
                                    <span><i class="fa fa-plus" style="margin-right:5px"></i>Add</span>
                                </a>
                                <button type="button" style="margin-right:5px" class="btn btn-primary pull-right autocreate btn-edt-add">
                                    <span><i class="fa fa-plus" style="margin-right:5px"></i>Auto Create</span>
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

                    <form id="search-form" name="search-form" method="post" action="{{ route('class.view') }}">
                        {{csrf_field()}}
                        <div class="box-body">
                            @if ($timeslot=='')
                                <div class="row">
                                <center><p style="color:red"><b>No time slot created for this campus. Please click <a href="{{route('timeslot.view')}}">here</a> to create time slot.</b></p></center>
                                </div>
                            @endif
                            <div class="row">                                
                                <div class="col-md-3">
                                    <label>Campus</label>
                                    <select class="form-control campus" id="campus" name="campus" style="width: 100%">
                                        @if(auth()->user()->rolesession->id == 1)
                                        <option value="">Select Campus</option>
                                        @endif
                                        @if(isset($formData))
                                        @foreach($campuses as $campus)
                                        <option value="{{$campus->id}}" {{$formData['campus'] == $campus->id  ? "selected" : ""}}>{{ $campus->code.' - '.$campus->name }}</option>
                                        @endforeach
                                        @else
                                        @foreach($campuses as $campus)
                                        <option value="{{$campus->id}}">{{ $campus->code.' - '.$campus->name }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Faculty</label>
                                    <select class="form-control faculty" id="faculty" name="faculty" style="width: 100%">
                                        @if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                        <option value="">Select Faculty</option>
                                        @endif
                                        @foreach($facultys as $faculty)
                                        <option value="{{ $faculty->id }}">{{ $faculty->code }} - {{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Class Code</label>
                                    <input type="text" class="form-control" id="code" name="code" value="{{ isset($formData)?$formData['code']:null }}" placeholder="Enter Class Code">
                                </div>
                                <div class="col-md-3">
                                    <label>Class Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Class Name">
                                </div>
<!--                                 <div class="col-md-3">
                                    <label>Course</label>
                                    <select class="form-control subject select2" id="subject" name="subject" style="width: 100%">
                                        <option value="" selected>Please select</option>
                                        @if(isset($formData))
                                        @foreach($subjects as $subject)
                                        <option value="{{$subject->id}}" {{$formData['subject'] == $subject->id  ? "selected" : ""}}>{{ $subject->subject_code.' - '.$subject->subject_name }}</option>
                                        @endforeach
                                        @else
                                        @foreach($subjects as $subject)
                                        <option value="{{$subject->id}}">{{ $subject->subject_code.' - '.$subject->subject_name }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div> -->
                                <div class="col-md-3">
                                    <label>Course</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="{{ isset($formData)?$formData['subject']:null }}" placeholder="Enter Course">
                                </div>
                                <div class="col-md-3">
                                    <label>Teaching & Learning Type</label>
                                    <select class="form-control academicsession" id="teachinglearning" name="teachinglearning" style="width: 100%">
                                        <option value="" selected>Please select</option>
                                        @if(isset($formData))
                                        @foreach($teachinglearnings as $teachinglearning)
                                        <option value="{{$teachinglearning->id}}" {{$formData['teachinglearning'] == $teachinglearning->id  ? "selected" : ""}}>{{ $teachinglearning->name }}</option>
                                        @endforeach
                                        @else
                                        @foreach($teachinglearnings as $teachinglearning)
                                        <option value="{{$teachinglearning->id}}">{{ $teachinglearning->name }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Academic Session</label>
                                    <select class="form-control academicsession" id="academicsession" name="academicsession" style="width: 100%">
                                        <option value="" selected>Please select</option>
                                        @if(isset($formData))
                                        @foreach($academicsession as $session)
                                        <option value="{{$session->id}}" {{$formData['academicsession'] == $session->id  ? "selected" : ""}}>{{ $session->academic_session_name }}</option>
                                        @endforeach
                                        @else
                                        @foreach($academicsession as $session)
                                        <option value="{{$session->id}}">{{ $session->academic_session_name }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="pull-right">
                                        <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                        <a href="{{ route('class.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    @if(isset($formData))
                    <div id="searchBox" class="box-body collapse in">
                    @else
                    <div id="searchBox" class="box-body hope-preset-body collapse">
                        <div class="hope-preset-table-wrap">
                            <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact"></table>
                        </div>
                    </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

        <div id="addMdl" class="modal fade hope-modal" role="dialog">
            <div class="modal-dialog">
                <!-- Modal content-->
                <div class="modal-content">
                    @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-cogs', 'titleId' => 'addMdlHeader', 'title' => 'Auto Create Class', 'subtitle' => 'Create classes from the selected course and academic session.'])
                    <div class="modal-body" id="addMdl_body">

                    </div>
                    <div class="modal-footer">
                        <button type="button" id="submitMdl" class="btn btn-info btn-lg fa fa-save">&nbsp; Generate</button>
                        <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @endsection
        @section('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
        <!-- SlimScroll -->
        <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
        <!-- FastClick -->
        <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>
        <script src="{{ asset('js/select2.js') }}"></script>

        <script type="text/javascript">
        $(document).ready(function() {

            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            $('.select2').select2();

            $('body').on('click','.autocreate',function () {
                $.get('/admin/class/autocreate',function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                    $('#submitMdl').attr('disabled',true);
                    $('.text').html('');
                    $('.selecttwo').select2();
                });
            });

            $('body').on('click','#submitMdl',function () {
                if ($("#subjectm").val()=="" || $("#studymode").val()=="" || $("#academicsession_m").val()=="" || $("#teachinglearning1").val()==""){
                    swal('Warning','Please select all required field','error');
                    return;
                }
                var dataFrm = new FormData($('#sessionForm')[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('class.storeAuto') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                $('#addMdl').modal('hide');
                                toastr.success(data.message, 'Success!');
                                console.log(data.troubleshoot);
                                window.location.href = '{{ route('class.view') }}';
                            },
                            error: function(response)
                            {
                                $('#addMdl').modal('hide');
                                console.log(response);
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Auto creation cancelled.', 'Canceled!');
                });
            });

            $('.goSearch').click(function(){
                $('#searchBox').show();
                table.draw();
            });

            var table = $('#result').DataTable( {
                "serverMethod": "post",
                "serverSide" : true,
                "processing": true,
                "responsive" : true,
                'ordering' : true,
                "paging":   true,
                "info":   true,
                "searching": true,
                "pageLength": 10,
                "pagingType": "full_numbers",
                "lengthMenu": [ 10, 25, 50, 75, 100 ],
                "ajax": {
                    "url": "{{ route('class.listClass') }}",
                    "data": function ( d ) {
                        d.src = "datatable" ;
                        d.campus = $("#campus").val();
                        d.faculty = $("#faculty").val();
                        d.code = $("#code").val();
                        d.name = $("#name").val();
                        d.subject = $("#subject").val();
                        d.teachinglearning = $("#teachinglearning").val();
                        d.academicsession = $("#academicsession").val();
                    },
                    "dataSrc": function(data){
                        console.log(data.data);
                        return data.data;
                    }
                },
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        "text":'Delete',
                        "action": function(e, dt, node, config){
                            swal({
                                title: 'Are you sure?',
                                text: "You won't be able to revert this!",
                                type: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Yes, delete it!'
                            }).then((result) => {
                                if (result.value == true) {
                                    var otable = $('#result').dataTable();
                                    var data='';
                                    $("input[name='chkAll']:checked", otable.fnGetNodes()).each(function(){
                                        if (data==""){
                                            data = $(this).val();
                                        }else{
                                            data = data + "," + $(this).val();
                                        }
                                    });
                                    //console.log(data);                                    
                                    $.ajax({
                                        url: '{{ route('class.deletebulk') }}',
                                        data: {
                                            "id": data,
                                        },
                                        dataType:'JSON',
                                        type:'POST',
                                        success: function(response) {
                                            if(response.success){
                                                toastr.success("Successfully deleted class","Success");
                                                table.draw();
                                                $('#thChkAll').prop('checked', false);
                                            } else {
                                                toastr.error(response.message,"Failed");
                                            }
                                            
                                        },
                                        error: function(response) {
                                            console.log(response);
                                            table.draw();
                                            $('#thChkAll').prop('checked', false);
                                            toastr.error('Some data cannot be deleted. Please contact administrator for further assistance.', 'Error!');
                                        }
                                    });
                                }
                            });
                        }
                    }
                ],
                "columns": [
                    {   
                        "data": "id","type":"checkbox","orderable": false,"title": '<input style="cursor:pointer" type="checkbox" id="thChkAll"></input>',
                        "render":  function ( data, type, row, meta ) {
                            return '<input type="checkbox" name="chkAll" value="' + data + '" data-key="' + row["id"] + '" name="chkAll" style="cursor:pointer">';
                        }
                    },
                    {
                        "data": "campus_id",
                        "title":"Campus",
                        "render": function ( data, type, row, meta ) {
                            if(row["campus"]) {
                                return row["campus"]["code"] + ' - ' + row["campus"]["name"];
                            } else {
                                return 'N/A';
                            }
                        }
                    },
                    {
                        "data": "faculty_id",
                        "title":"Faculty",
                        "render": function ( data, type, row, meta ) {
                            if(row["faculty"]) {
                                return row["faculty"]["code"] + ' - ' + row["faculty"]["name"];
                            } else {
                                return 'N/A';
                            }
                        }
                    },
                    {   "data": "classes_code", "title":"Class Code" },
                    {   "data": "classes_name", "title":"Class Name" },
                    {
                        "data": "subject_id",
                        "title":"Course Name",
                        "render": function ( data, type, row, meta ) {
                            return row["subject"]["subject_code"] + ' - ' + row["subject"]["subject_name"];
                        }
                    },
                    {
                        "data": "study_mode_id",
                        "title":"Study Mode",
                        "render": function ( data, type, row, meta ) {
                            return row["studymode"]["study_mode_name"];
                        }
                    },
                    {
                        "data": "teaching_learning_id",
                        "title":"Teaching & Learning",
                        "render": function ( data, type, row, meta ) {
                            return row["teachinglearning"]["name"];
                        }
                    },
                    {
                        "data": "academicsession_id",
                        "title":"Academic Session",
                        "render": function ( data, type, row, meta ) {
                            return row["academicsessions"]["academic_session_name"];
                        }
                    },
                    @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
                    {   "data": "isActive", "title":"Status",
                        "render":  function ( data, type, row, meta ) {
                            var status = 'checked';
                            if (data=='N'){
                                status='';
                            }
                            return '<label class="hope-status-switch"><input type="checkbox" class="active-status" id="active_status" data-key="' + row["encrypt_id"] + '" name="active_status" ' + status + '><span>' + (data == 'N' ? 'Inactive' : 'Active') + '</span></label>';
                        }
                    },
                    @endif
                    {
                        "data": "id",
                        "title": "Action",
                        "render": function ( data, type, row, meta ) {
                            return '@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model)) <button type="button" class="btn btn-default btn-sm editUser" data-id="' + row["encrypt_id"] + '"> &nbsp; Edit</button> @endif' + "&nbsp" +
                            '@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model)) <button type="button" class="btn btn-danger btn-sm deleteClass"  data-id="'+ row["encrypt_id"] + '">&nbsp; Delete</button> @endif' + "&nbsp" ;
                        }, "width": "100px",
                    }
                ]
            });

            $('body').on('click','.editUser',function (event) {
                var id = $(this).data("id");
                window.location.href = "/admin/class/edit/" + id;
            });

            $('#thChkAll').on('click', function(event){
                var rows = table.rows({ 'search': 'applied' }).nodes();
                $('input[name="chkAll"]', rows).prop('checked', this.checked);                
            });

            $('body').on('click', '.deleteClass', function(event){

                event.preventDefault();
                var id = $(this).data("id");

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {

                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('class.delete') }}',
                            data: {
                                "id": id,
                            },
                            dataType:'JSON',
                            type:'POST',
                            success: function(response) {
                                if(response.success){
                                    toastr.success("Successfully deleted class","Success");
                                    table.draw();
                                } else {
                                    toastr.error(response.message,"Failed");
                                }
                                
                            },
                            error: function(response) {
                                toastr.error('Data not deleted. Please contact administrator for further assistance.', 'Error!');
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Data not deleted.', 'Canceled!');
                })
            });

            var buttons = new $.fn.dataTable.Buttons(table, {
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text:'Excel <i class="fa fa-file-excel-o"></i>',
                        exportOptions: {
                            columns: ':visible:not(.not-export-col)'
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text:'PDF <i class="fa fa-file-pdf-o"></i>',
                        exportOptions: {
                            columns: ':visible:not(.not-export-col)',
                        },
                        filename: 'Class Information',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        title : 'Class Information Report'
                    },
                    'colvis'
                ]

            }).container().appendTo($('#button'));

            $('body').on('click','#active_status',function () {
                var status = "";
                if (this.checked) {
                    status = "Y";
                } else {
                    status = "N";
                }

                var token = '{{ csrf_token() }}';
                var id = $(this).data('key');
                var dataFrm = new FormData();
                dataFrm.append('id',id);
                dataFrm.append('status',status);
                dataFrm.append('_token',token);

                $.ajax({
                    type : 'POST',
                    url : '{{ route('class.updatestatus') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        toastr.success("Successfully update class","Success");
                        table.draw();
                    },
                    error: function(jqXhr, json, errorThrown)
                    {
                        var errors = jqXhr.responseJSON;
                        toastr.error(errors.message, 'Failure!');
                        $.each(errors['errors'], function (index, value)
                        {
                            setTimeout(function() {
                                toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    showMethod: 'slideDown',
                                    positionClass : 'toast-bottom-right',
                                    timeOut: 4000
                                };
                                toastr.error(value);
                            }, 100);
                        });
                    }
                });
            });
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

        @endsection
