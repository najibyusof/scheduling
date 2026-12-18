@extends('layouts.master')
@section('contentHeader')
<h1>
    <span>
        <p class="fa fa-chevron-circle-right"></p>&nbsp; Academic Calendar Activity List
    </span>
</h1>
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
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Academic Calendar Name</label>
                        <input type="text" class="form-control" value="{{ $academic->academic_calendar_name }}" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Calendar Year</label>
                        <input type="text" class="form-control" value="{{ optional($academic->year)->year }}" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Calendar Group</label>
                        <input type="text" class="form-control" value="{{ optional(optional($academic->academicSession)->academicsessiongroup)->academic_session_group_name }}" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Calendar Session</label>
                        <input type="text" class="form-control" value="{{ optional($academic->academicSession)->academic_session_name }}" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Last Updated</label>
                        <input type="text" class="form-control" value="{{ optional($academic->updated_at)->format('d-m-Y') }}" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="box">
            <div class="box-header row">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <div class="fa fa-reorder"></div>&nbsp;List of Academic Calendar Activities
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="pull-right">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
                        <a href="{{ route('activitycalendar.create',encrypt($academic->academic_calendar_id)) }}"
                            class="btn btn-primary pull-right btn-edt-add" style="margin-left: 5px;">
                            <span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a>
                        @endif
                        <a href="{{ route('activitycalendar.exportacademicactivity',encrypt($academic->academic_calendar_id)) }}"
                            class="btn btn-primary pull-right btn-edt-add">
                            <span><i class="fa fa-cloud-upload" style="margin-right: 5px;"></i>Export</span>
                        </a>
                        <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse" data-target="#searchBox" style="height: 32px; padding: 5px 12px; font-size: 14px; border-radius: 1px">
                            <span><i class="fa fa-search"></i>  Search</span>
                        </button>
                    </div>
                </div>
            </div>
            @if(isset($formData))
            <div id="searchBox" class="box-body collapse in">
            @else
            <div id="searchBox" class="box-body collapse">
			@endif
				<form id="search-form" name="search-form" method="post" action="{{ route('activitycalendar.list',encrypt($academic->academic_calendar_id)) }}">
					{{csrf_field()}}
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
                                <label>Academic Activity Name</label>
								<input type="text" class="form-control" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Academic Activity Name">
                            </div>
                            <div class="col-md-3">
                                <label>Academic Activity Type</label>
								<select class="form-control" name="acttype" required="required">
                                    <option selected>Select Activity Type</option>
                                    @if(isset($formData))
                                        @foreach ($activitytypes as $activitytype)
                                            <option value="{{ $activitytype->id }}" {{ $formData['acttype']==$activitytype->id?'selected':'' }}>{{ $activitytype->activity_type_name }}</option>
                                        @endforeach
                                    @else
                                        @foreach ($activitytypes as $activitytype)
                                            <option value="{{ $activitytype->id }}">{{ $activitytype->activity_type_name}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Start Date</label>
                                <input type="text" class="form-control datepicker" name="start_date" value="{{ isset($formData)?$formData['start_date']:null }}" placeholder="Enter Start Date">
                            </div>
                            <div class="col-md-3">
                                <label>End Date</label>
                                <input type="text" class="form-control datepicker" name="end_date" value="{{ isset($formData)?$formData['end_date']:null }}" placeholder="Enter End Date">
                            </div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12">
								<div class="pull-right">
									<button class="btn btn-primary" type="submit"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
									<a href="{{ route('activitycalendar.list',encrypt($academic->academic_calendar_id)) }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
            <div class="box-body">
                <table id="result" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Academic Activity Name</th>
                            <th>Academic Activity Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Activity Action By</th>
                            <th>Text Color</th>
                            <th>Visible to Student</th>
                            <th>Scheduled</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activitycalendars as $activitycalendar)
                        <tr>
                            <td>{{ $activitycalendar->academic_calendar_activity_name }}</td>
                            <td>{{ optional($activitycalendar->activityType)->activity_type_name }}</td>
                            <td>{{ $activitycalendar->start_date->format('d-m-Y') }}</td>
                            <td>{{ $activitycalendar->end_date->format('d-m-Y') }}</td>
                            <td>{{ optional($activitycalendar->eventOwner)->event_owner_name }}</td>
                            <td><div style="border-style: solid; border-width: 10px; border-color: {{ $activitycalendar->text_color }}"></div></td>
                            <td>
                                @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
                                <input type="checkbox" id="student_visible"
                                    data-key="{{ encrypt($activitycalendar->academic_calendar_activity_id) }}"
                                    name="active_status" {{ $activitycalendar->student_visible=="Y"? 'checked':'' }}
                                    style="cursor:pointer"> Active
                                @endif
                            </td>
                            <td>
                                @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
                                <input type="checkbox" id="active_status"
                                    data-key="{{ encrypt($activitycalendar->academic_calendar_activity_id) }}"
                                    name="active_status" {{ $activitycalendar->isActive=="Y"? 'checked':'' }}
                                    style="cursor:pointer"> Active
                                @endif
                            </td>
                            <td>
                                @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
                                <a href="{{ route('activitycalendar.edit',encrypt($activitycalendar->academic_calendar_activity_id)) }}"
                                    class="btn btn-default btn-fill">
                                    <span class="btn-label">
                                        <i class="ti-pencil"></i>
                                        Edit
                                    </span>
                                </a>
                                @endif
                                @if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model))
                                <button class="btn btn-danger btn-fill deleteActivityCalendar"
                                    data-id="{{ encrypt($activitycalendar->academic_calendar_activity_id) }}"
                                    type="button">
                                    <span class="btn-label">
                                        <i class="ti-trash"></i>
                                        Delete
                                    </span>
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="box-footer">
                    <a href="{{ route('academiccalendar.list') }}" class="btn btn-primary btn-fill pull-right">
                        <span class="btn-label">
                            <i class="fa fa-arrow-left"></i>
                            Back
                        </span>
                    </a>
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
    $(document).ready(function() {
        if ($("#hidStatus").val()!="-"){
            toastr.success($("#hidStatus").val(), 'Success!');
            $("#hidStatus").val("-");
        }
        $('.datepicker').datepicker({
            autoclose: true,
            format: 'dd/mm/yyyy'
        });

        var table = $('#result').DataTable( {
            "aaSorting": [0, 'desc'],
            "paging":   true,
            "ordering": true,
            "info":     true,
            "searching" : false,
            "columnDefs": [
                { "orderable": false, "targets": [4] }
            ],
            "pagingType": "simple_numbers",
            "lengthMenu": [ 10, 25, 50, 75, 100 ] ,
            "lengthChange": true ,
            "pageLength" : 10 ,
            "language": {
                "paginate": {
                    "next": ">",
                    "previous" : "<"
                }
            }
        });

        $('.deleteActivityCalendar').click(function(event){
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
                    url: '{{ route('activitycalendar.delete') }}',
                    data: {
                        "id": id,
                    },
                    dataType:'JSON',
                    type:'POST',
                    success: function(response) {
                        window.location.href = '{{ route('activitycalendar.list',encrypt($academic->academic_calendar_id)) }}';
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
                filename: 'Calendar Holiday Information',
                orientation: 'portrait',
                pageSize: 'A4',
                title : 'Calendar Holiday Information Report'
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
        $(this).attr('disabled','disabled');
        var dataFrm = new FormData();
        dataFrm.append('id',id);
        dataFrm.append('status',status);
        dataFrm.append('_token',token);

        $.ajax({
            type : 'POST',
            url : '{{ route('activitycalendar.updatestatus') }}',
            processData : false ,
            contentType : false ,
            data : dataFrm,
            success : function(data){
                window.location.href = '{{ route('activitycalendar.list',encrypt($academic->academic_calendar_id)) }}';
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

    $('body').on('click','#student_visible',function () {
        var status = "";
        if (this.checked) {
          status = "Y";
        } else {
          status = "N";
        }

        var token = '{{ csrf_token() }}';
        var id = $(this).data('key');
        $(this).attr('disabled','disabled');
        var dataFrm = new FormData();
        dataFrm.append('id',id);
        dataFrm.append('status',status);
        dataFrm.append('_token',token);

        $.ajax({
            type : 'POST',
            url : '{{ route('activitycalendar.updatestudentvisible') }}',
            processData : false ,
            contentType : false ,
            data : dataFrm,
            success : function(data){
                window.location.href = '{{ route('activitycalendar.list',encrypt($academic->academic_calendar_id)) }}';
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
        display: block;
        position: absolute;
        top: 1.2em;
        left: 0;
        width: 12px;
        height: 12px;
        box-sizing: border-box;
    }

    .dt-button-collection a.buttons-columnVisibility:before {
        content: ' ';
        margin-top: -6px;
        margin-left: 10px;
        border: 1px solid black;
        border-radius: 3px;
    }

    .dt-button-collection a.buttons-columnVisibility.active span:before {
        color: red;
        content: '\2714';
        margin-top: -11px;
        margin-left: 12px;
        text-align: center;
        text-shadow: 1px 1px #DDD, -1px -1px #DDD, 1px -1px #DDD, -1px 1px #DDD;
    }

    .dt-button-collection a.buttons-columnVisibility span {
        margin-left: 20px;
    }

    .thcustom {
        text-align: center;
        vertical-align: top;
    }
</style>

@endsection
