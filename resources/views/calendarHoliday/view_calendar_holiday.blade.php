@extends('layouts.master')
@section('contentHeader')
@php
    $totalHolidays = $calendarholiday->count();
    $activeHolidays = $calendarholiday->filter(function ($item) { return strtoupper((string) $item->isActive) === 'Y'; })->count();
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-calendar-check-o"></i> Calendar Holiday for {{ $year->year }}</span></h1>
    <p class="hope-page-subtitle">Manage calendar holidays for the {{ $year->year }} academic year.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-list"></i>{{ number_format($totalHolidays) }} {{ $totalHolidays === 1 ? 'holiday' : 'holidays' }}</span>
        <span><i class="fa fa-check-circle"></i>{{ number_format($activeHolidays) }} active</span>
        <span><i class="fa fa-ban"></i>{{ number_format($totalHolidays - $activeHolidays) }} inactive</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="hope-preset-page">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="box hope-preset-card">
        <div class="box-header row hope-card-head">
            <div class="col-md-6">
                <h3 class="box-title"><i class="fa fa-list"></i> List of calendar holidays for {{ $year->year }}</h3>
                <p class="hope-card-subtitle">Search holidays, update status and edit a calendar holiday.</p>
            </div>
            <div class="col-md-6">
                <div class="hope-head-actions hope-preset-actions">
                    @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
                    <a href="{{ route('calendarholiday.create',encrypt($holidayyearid)) }}" class="btn btn-primary btn-edt-add">
                        <i class="fa fa-plus"></i> Add
                    </a>
                    @endif
                    <a href="{{ route('calendarholiday.export') }}" class="btn btn-primary btn-edt-add">
                        <i class="fa fa-cloud-upload"></i> Export
                    </a>
                    <button id="act" type="button" class="btn btn-default" data-toggle="collapse" data-target="#searchBox"><i class="fa fa-sliders"></i> Filters</button>
                    <div id="button" class="hope-export-actions"></div>
                </div>
            </div>
        </div>
        @if(isset($formData))
        <div id="searchBox" class="hope-preset-filters collapse in">
        @else
        <div id="searchBox" class="hope-preset-filters collapse">
        @endif
            <form id="search-form" name="search-form" method="post" action="{{ route('calendarholiday.detail',encrypt($holidayyearid)) }}">
                {{csrf_field()}}
                <div class="hope-preset-filter-grid">
                    <div class="form-group">
                        <label>Holiday Name</label>
                        <input type="text" class="form-control" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Holiday Name">
                    </div>
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="text" class="form-control datepicker1" name="start_date" value="{{ isset($formData)?$formData['start_date']:null }}" placeholder="Enter Start Date">
                    </div>
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="text" class="form-control datepicker1" name="end_date" value="{{ isset($formData)?$formData['end_date']:null }}" placeholder="Enter End Date">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status">
                            <option value="" selected>Select Status</option>
                            @if(isset($formData))
                            <option value="Y" {{ $formData['status']=="Y"?"selected":"" }}>Active</option>
                            <option value="N" {{ $formData['status']=="N"?"selected":"" }}>Inactive</option>
                            @else
                            <option value="Y">Active</option>
                            <option value="N">Inactive</option>
                            @endif
                        </select>
                    </div>
                    <input type="hidden" name="holidayyearid" value="{{ $holidayyearid }}">
                    <div class="hope-preset-filter-actions">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                        <a href="{{ route('calendarholiday.detail',encrypt($holidayyearid)) }}" role="button" class="btn btn-default"><i class="fa fa-repeat"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
        <div class="box-body hope-preset-body">
            <div class="hope-preset-table-wrap">
                <table id="result" class="table table-striped table-hover hope-preset-table">
                    <thead>
                        <tr>
                            <th>Holiday Name</th>
                            <th>Year</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                                <th>Status</th>
                            @endif
                            <th>Action</th>
                        </tr>
                    </thead>
                    
                </table>
            </div>
        </div>
        <div class="box-footer hope-preset-list-footer">
            <a href="{{ route('calendarholiday.list') }}" class="btn btn-default btn-fill pull-right">
                <i class="fa fa-arrow-left"></i>
                Back
            </a>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
@include('partials.dateRangeValidation')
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
    $('.datepicker1').datepicker({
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
                    "url": "{{ route('datatable.data', ['module' => 'calendarholiday']) }}",
                    "data": function (d) {
                        var $scope = $('#search-form').length ? $('#search-form') : $('form').first();
                        $scope.find('input[name],select[name],textarea[name]').each(function () {
                            var name = $(this).attr('name') || this.id;
                            if (name && name !== '_token') { d[name] = $(this).val(); }
                        });
                        d.calendar_id = '{{ encrypt($holidayyearid) }}';
                    },
                    "dataSrc": "data"
                }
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
                orientation: 'landscape',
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
        var dataFrm = new FormData();
        dataFrm.append('id',id);
        dataFrm.append('status',status);
        dataFrm.append('_token',token);

        $.ajax({
            type : 'POST',
            url : '{{ route('calendarholiday.updatestatus') }}',
            processData : false ,
            contentType : false ,
            data : dataFrm,
            success : function(data){
                window.location.href = '{{ route('calendarholiday.detail',encrypt($holidayyearid)) }}';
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
