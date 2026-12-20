@extends('layouts.master')
@section('contentHeader')
<h1>
    <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Generate Timetable</span>
</h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="row">
    @if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
    @else
    <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12">
        <div class="box">
            <div class="box-header row">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <div class="fa fa-reorder"></div>&nbsp;List of Timetable 
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="pull-right">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
                        <a href="{{ route('timetable.create') }}" class="btn btn-primary pull-right btn-edt-add">
                            <span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a>
                        @endif
<!--                         <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse" data-target="#searchBox" style="height: 32px; padding: 5px 12px; font-size: 14px; border-radius: 1px"><span><i class="fa fa-search"></i>  Search</span></button> -->
                    </div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="post" action="{{ route('timetable.view') }}">
                {{csrf_field()}}
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Campus</label>
                            <select class="form-control campus" id="campus" name="campus" style="width: 100%">
                                @if(auth()->user()->rolesession->id == 1)
                                <option value="">Please Select</option>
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
                                <option value="" selected>Please select</option>
                                @endif
                                @if(isset($formData))
                                @foreach($facultys as $faculty)
                                <option value="{{ $faculty->id}}" {{$formData['faculty'] == $faculty->id  ? "selected" : ""}}>{{ $faculty->code.' - '.$faculty->name }}</option>
                                @endforeach
                                @else
                                @foreach($facultys as $faculty)
                                <option value="{{$faculty->id}}">{{ $faculty->code.' - '.$faculty->name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Academic Session</label>
                            <select class="form-control academicsession" id="academicsession" name="academicsession" style="width: 100%">
                                <option value="" selected>Please select</option>
                                @if(isset($formData))
                                @foreach($academicsessions as $session)
                                <option value="{{$session->id}}" {{$formData['academicsession'] == $session->id  ? "selected" : ""}}>{{ $session->academic_session_name }}</option>
                                @endforeach
                                @else
                                @foreach($academicsessions as $session)
                                <option value="{{$session->id}}">{{ $session->academic_session_name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Timetable Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Timetable Name">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('timetable.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            @if(isset($formData))
            <div id="searchBox" class="box-body collapse in">
                @else
                <div id="searchBox" class="box-body collapse">
                    <div class="col-xs-12 text-center" id="divRedirect">
                        <button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting" style= "font-size: 150%; color: white; background-color: green">
                            <i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Redirecting to edit page in progress, please wait  ...
                        </button>
                    </div>
                    <div class="col-xs-12 text-center" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax" title="Processing" style= "font-size: 150%; color: white; background-color: green">
                            <i class="fa fa-spin fa-refresh"></i>&nbsp; Processing...
                        </button>
                    </div>
                    <div class="col-xs-12 text-center" id="divTotalProcess"></div>
                    <table id="result" class="table table-striped"></table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<div id="addMdl" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-body" id="addMdl_body">
                <div class="row">
                    <div class="col-xs-12 text-center" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax" style= "font-size: 150%; color: white; background-color: green">
                            <i class="fa fa-spin fa-refresh" style="font-size: 36px"></i><br>&nbsp; Processing timetable generation. <br>Please wait, this process will take some <br>time to complete ...
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
<!-- SlimScroll -->
<script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

<script type="text/javascript">
$("#divRedirect").hide();
$("#divLoader").hide();
$("#divTotalProcess").hide();

var TIMETABLE_SESSION_TIMEOUT_ACCEPT = 'application/json, application/x-ndjson';
function isSessionTimeoutResponse(response) {
    return (response.redirected && response.url.replace(/\/+$/, '').endsWith('/login')) || response.status === 401 || response.status === 419;
}

function duplicateTimetable(id){
    swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, duplicate it!'
    }).then((result) => {

        if (result.value == true) {
            $.ajax({
                url: '{{ route('timetable.duplicate') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                success: function(response) {
                    window.location.href = '{{ route('timetable.view') }}';
                },
                error: function(jqXhr, json, errorThrown){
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
        }
    }).catch(function(){
        toastr.error('Data not duplicated.', 'Canceled!');
    })
}

function deleteTimetable(id){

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
                url: '{{ route('timetable.delete') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                beforeSend: function(){
                    $("#divLoader").show();
                },
                success: function(response) {
                    $("#divLoader").hide();
                    window.location.href = '{{ route('timetable.view') }}';
                },
                error: function(jqXhr, json, errorThrown){
                    $("#divLoader").hide();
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
        }
    }).catch(function(){
        toastr.error('Data not deleted.', 'Canceled!');
    })
}

function editTimetable(id){
    $("#divRedirect").show();
    window.location.href = '/admin/timetable/edit/' + id;
}
function generateTimeSlot($id){
    var id = $id;
    swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, generate it!'
    }).then((result) => {
        if (result.value == true) {
            $.ajax({
                url: '{{ route('timetable.generate') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                beforeSend: function(){
                    //$("#divLoader").show();
                    $(".dropdown-toggle").attr('disabled',true);
                    $('#addMdl').modal('show');
                },
                success: function(response) {
                    $(".dropdown-toggle").attr('disabled',false);
                    //$("#divLoader").hide();
                    $('#addMdl').modal('hide');
                    if (response.success){                        
                        window.location.href = '{{ route('timetable.view') }}';
                    } else {
                        toastr.error(response.remark,'Error!');
                    }
                    
                },
                error: function(jqXhr, json, errorThrown){
                    $(".dropdown-toggle").attr('disabled',false);
                    //$("#divLoader").hide();
                    $('#addMdl').modal('hide');
                    
                    //var responseText = jQuery.parseJSON(jqXhr.responseText);
                    console.log(jqXhr);
                    console.log(json);
                    console.log(errorThrown);
                    toastr.error('Error', 'Error!');
                },
                timeout: 21600000
            });

            // var processStatus = 1;
            // while(processStatus==1){
            //     $.ajax({
            //         url: '{{ route('timetable.getProcessStatus') }}',
            //         data: {
            //             "id": id,
            //         },
            //         dataType:'JSON',
            //         type:'POST',
            //         beforeSend: function(){
            //             $("#divLoader").show();
            //             $(".dropdown-toggle").attr('disabled',true);
            //         },
            //         success: function(response) {
            //             var data = response.data;
            //             processStatus = data[0].status_process;
                        
            //             if (processStatus==2){
            //                 $(".dropdown-toggle").attr('disabled',false);
            //                 $("#divLoader").hide();
            //                 $("#divTotalProcess").hide();
            //             } else {
            //                 $("#divLoader").show();
            //                 $("#divTotalProcess").show();
            //                 $("#divTotalProcess").html("Total Data Process : " + data[0].total_process + " from " + data[0].total_data + " data.");
            //                 $(".dropdown-toggle").attr('disabled',true);
            //             }
            //         }   
            //     });
            // }
        }
    }).catch(function(error){
        $('#addMdl').modal('hide');
        toastr.error('Data not generated.', 'Canceled!');
    })
}

function dropTimeSlot($id){
    var id = $id;
    swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, drop it!'
    }).then((result) => {
        if (result.value == true) {
            $.ajax({
                url: '{{ route('timetable.dropSchedular') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                beforeSend: function(){
                    $("#divLoader").show();
                },
                success: function(response) {
                    $("#divLoader").hide();
                    window.location.href = '{{ route('timetable.view') }}';
                },
                error: function(jqXhr, json, errorThrown){
                    $("#divLoader").hide();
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
        }
    }).catch(function(error){
        toastr.error('Data not droped.', 'Canceled!');
    })
}

$(document).ready(function() {
    if ($("#hidStatus").val()!="-"){
        toastr.success($("#hidStatus").val(), 'Success!');
        $("#hidStatus").val("-");
    }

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
            "url": "{{ route('timetable.listTimetable') }}",
            "data": function ( d ) {
                d.src = "datatable" ;
                d.campus = $("#campus").val();
                d.faculty = $("#faculty").val();
                d.academicsession = $("#academicsession").val();
                d.name = $("#name").val();
            },
            "dataSrc": "data"
        },
        "columns": [
            {
                "data": "name",
                "title":"Timetable Name",
                "render": function ( data, type, row, meta ) {
                    return data;
                },
                "defaultContent":"N/A"
            },
            {
                "data": "description",
                "title":"Timetable Description",
                "render": function ( data, type, row, meta ) {
                    return data;
                },
                "defaultContent":"N/A"
            },
            {
                "data": "campus_id",
                "title":"Campus",
                "render": function ( data, type, row, meta ) {
                    return row["campus"]["code"] + ' - ' + row["campus"]["name"];
                },
                "defaultContent":"N/A"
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
                },
                "defaultContent":"N/A"
            },
            {
                "data": "academicsession_id",
                "title":"Academic Session",
                "render": function ( data, type, row, meta ) {
                    return row["academicsession"]["academic_session_name"];
                },
                "defaultContent":"N/A"
            },
            {
                "data": "publish_status",
                "title":"Publish Status",
                "render": function ( data, type, row, meta ) {
                    if(data=='Y'){
                        return "YES";
                    }else{
                        return "NO";
                    }
                },
                "defaultContent":"N/A"
            },
            {   
                "data": "isdisplay", 
                "title":"iClass Display",
                "defaultContent":"N/A",
                "render":  function ( data, type, row, meta ) {
                    var status = 'checked';
                    if(row['publish_status']=='Y'){
                        if (data=='N'){
                            status='';
                            return '<input type="checkbox" id="isdisplay" data-key="' + row["encrypt_id"] + '" name="isdisplay" style="cursor:pointer" ' + status + '> NO';
                        }else{
                            return '<input type="checkbox" id="isdisplay" data-key="' + row["encrypt_id"] + '" name="isdisplay" style="cursor:pointer" ' + status + '> YES';
                        }
                    }
                }
            },
            {
                "data": "timetables_id",
                "title": "Action",
                "render": function ( data, type, row, meta ) {
                    @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                    if(row['publish_status']=='N'){
                        var strurl=`<div class = "btn-group">
                        <button type = "button" class = "btn btn-default dropdown-toggle" data-toggle = "dropdown">
                        Action
                        <span class = "caret"></span>
                        </button>

                        <ul class = "dropdown-menu" role = "menu">
                        <li>
                        <a href="#" onclick="generateTimeSlot('`+row['encrypt_id']+`')">Generate</a>
                        </li>
                        <li>
                        <a href="#" onclick="dropTimeSlot('`+row['encrypt_id']+`')">Drop</a>
                        </li>
                        <li>
                        <a href = "{{ route('timetable.viewfullcalendar', ':id') }}">Calendar</a>
                        </li>
                        <li>
                        <a href = "{{ route('timetable.viewResult',':id') }}">Result</a>
                        </li>
                        <li>
                        <a href="{{ route('timetable.publishTimetable',':id') }}">Publish</a>
                        </li>
                        <li>
                        <a href="#" onclick="editTimetable('`+row['encrypt_id']+`')">Edit</a>
                        </li>
                        @if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))
                        <li>
                        <a href="#" onclick="deleteTimetable('`+row['encrypt_id']+`')">Delete</a>
                        </li>
                        @endif
                        </ul>
                        </div>`;
                        // <li>
                        // <a href="#" onclick="duplicateTimetable('`+row['encrypt_id']+`')">Duplicate</a>
                        // </li>
                        strurl = strurl.replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']);
                    }else{
                        var strurl=`<div class = "btn-group">
                        <button type = "button" class = "btn btn-default dropdown-toggle" data-toggle = "dropdown">
                        Action
                        <span class = "caret"></span>
                        </button>

                        <ul class = "dropdown-menu" role = "menu">
                        <li>
                        <a href = "{{ route('timetable.viewfullcalendar', ':id') }}">Calendar</a>
                        </li>
                        <li>
                        <a href = "{{ route('timetable.viewResult',':id') }}">Result</a>
                        </li>
                        <li>
                        <a href="{{ route('timetable.unpublishTimetable',':id') }}">Unpublish</a>
                        </li>
                        <li>
                        <a href="#" onclick="duplicateTimetable('`+row['encrypt_id']+`')">Duplicate</a>
                        </li>
                        </ul>
                        </div>`;
                        strurl = strurl.replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']);
                    }
                    return strurl;
                    @endif
                }, "width": "100px",
                "defaultContent":"  "
            }
        ]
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
                filename: 'Generate Timetable Information',
                orientation: 'landscape',
                pageSize: 'A4',
                title : 'Generate Timetable Information Report'
            },
            'colvis'
        ]

    }).container().appendTo($('#button'));

    $('body').on('click','#isdisplay',function () {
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
                    url : '{{ route('timetable.updatedisplaystatus') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        toastr.success("Successfully update timetable","Success");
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
