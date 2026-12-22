@extends('layouts.master')
@section('contentHeader')
@php
    $totalActivities = $activitycalendars->count();
    $activeActivities = $activitycalendars->filter(function ($item) { return strtoupper((string) $item->isActive) === 'Y'; })->count();
    $visibleActivities = $activitycalendars->filter(function ($item) { return strtoupper((string) $item->student_visible) === 'Y'; })->count();
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-calendar-minus-o"></i> Academic Calendar Activity</span></h1>
    <p class="hope-page-subtitle">Manage activities for {{ optional($academic)->academic_calendar_name ?? 'the selected academic calendar' }}.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-list"></i>{{ number_format($totalActivities) }} {{ $totalActivities === 1 ? 'activity' : 'activities' }}</span>
        <span><i class="fa fa-check-circle"></i>{{ number_format($activeActivities) }} active</span>
        <span><i class="fa fa-eye"></i>{{ number_format($visibleActivities) }} visible to student</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model))
<div class="hope-preset-page">
    @if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
    @else
    <input type="hidden" id="hidStatus" value="-">
    @endif
    @if(!$academic)
    <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-calendar"></i> Academic calendar not found</h3>
                <p class="hope-card-subtitle">The selected academic calendar does not exist.</p>
            </div>
        </div>
        <div class="box-body hope-preset-body">
            <p>This academic calendar may have been deleted. Choose another academic calendar to continue.</p>
            <a href="{{ route('academiccalendar.list') }}" class="btn btn-primary btn-fill"><i class="fa fa-arrow-left"></i> Back to Academic Calendar</a>
        </div>
    </div>
    @else
    <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-calendar"></i> Academic calendar information</h3>
                <p class="hope-card-subtitle">The parent calendar of these activities.</p>
            </div>
            <span class="hope-preset-badge"><i class="fa fa-info-circle"></i> {{ $academic->academic_calendar_name }}</span>
        </div>
        <div class="box-body hope-preset-body">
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

    <div class="box hope-preset-card">
        <div class="box-header row hope-card-head">
            <div class="col-md-6">
                <h3 class="box-title"><i class="fa fa-list"></i> List of academic calendar activities</h3>
                <p class="hope-card-subtitle">Search activities, change status and edit or delete a row.</p>
            </div>
            <div class="col-md-6">
                <div class="hope-head-actions hope-preset-actions">
                    @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
                    <a href="{{ route('activitycalendar.create',encrypt($academic->academic_calendar_id)) }}"
                        class="btn btn-primary btn-edt-add">
                        <i class="fa fa-plus"></i> Add
                    </a>
                    @endif
                    <a href="{{ route('activitycalendar.exportacademicactivity',encrypt($academic->academic_calendar_id)) }}"
                        class="btn btn-primary btn-edt-add">
                        <i class="fa fa-cloud-upload"></i> Export
                    </a>
                    <button id="act" class="btn btn-default" data-toggle="collapse" data-target="#searchBox" type="button">
                        <i class="fa fa-search"></i> Search
                    </button>
                    <div id="button" class="hope-export-actions"></div>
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
                            <select class="form-control" name="acttype">
                                <option value="" selected>Select Activity Type</option>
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
                                <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                                <a href="{{ route('activitycalendar.list',encrypt($academic->academic_calendar_id)) }}" role="button" class="btn btn-default"><i class="fa fa-repeat"></i> Reset</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="box-body hope-preset-body">
            <div class="hope-preset-table-wrap">
                <table id="result" class="table table-striped table-hover hope-preset-table">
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
                    
                </table>
            </div>
        </div>
        <div class="box-footer hope-preset-list-footer">
            <a href="{{ route('academiccalendar.list') }}" class="btn btn-primary btn-fill pull-right">
                <i class="fa fa-arrow-left"></i>
                Back
            </a>
        </div>
    </div>
    @endif
</div>
@endif
@endsection
@section('scripts')
@include('partials.dateRangeValidation')
<!-- SlimScroll -->
<script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

@if($academic)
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

        var $dateStart = $('input[name="start_date"]').first();
        var $dateEnd = $('input[name="end_date"]').first();
        $dateStart.add($dateEnd).on('changeDate change', function(){
            if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
                hopeWarnEndBeforeStart($dateEnd, true);
            }
        });

        $('#search-form').on('submit', function (event) {
            if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
                event.preventDefault();
                toastr.error('End date cannot be less than start date.', 'Failure!');
                return false;
            }
        });

        var table = $('#result').DataTable({
                "serverSide": true,
                "processing": true,
                "serverMethod": "post",
                "responsive": true,
                "ordering": true,
                "paging": true,
                "info": true,
                "searching": true,
                "pageLength": 10,
                "pagingType": "full_numbers",
                "lengthMenu": [ 10, 25, 50, 75, 100 ],
                "columnDefs": [{ "orderable": false, "targets": -1 }],
                "ajax": {
                    "url": "{{ route('datatable.data', ['module' => 'activitycalendar']) }}",
                    "data": function (d) {
                        var $scope = $('#search-form').length ? $('#search-form') : $('form').first();
                        $scope.find('input[name],select[name],textarea[name]').each(function () {
                            var name = $(this).attr('name') || this.id;
                            if (name && name !== '_token') { d[name] = $(this).val(); }
                        });
                        d.calendar_id = '{{ encrypt($academic->academic_calendar_id) }}';
                    },
                    "dataSrc": "data"
                }
            });

        $('body').on('click', '.deleteActivityCalendar', function(event){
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
@endif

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
