@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-history',
    'title' => 'Audit Log',
    'subtitle' => 'Review activity logs across all modules.',
    'chips' => ['Report Management' => 'fa fa-tasks'],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
{{-- @if(auth()->user()->rolesession->hasPermissionTo('view-'.$model)) --}}
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box hope-preset-card">
            <div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <i class="fa fa-history"></i> Audit log directory
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="hope-preset-actions"></div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="post" action="{{route('audittrail.list')}}">
                {{csrf_field()}}
                <input type="hidden" id="search">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Module</label>
                            <select class="form-control" id="module" name="module">
                                <option value="" selected>Please select</option>
                                @foreach($modulelists as $modulelist)
                                    <option value="{{ $modulelist }}">{{ $modulelist }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Component</label>
                            <select class="form-control" id="component" name="component">
                                <option value="" selected>Please select</option>
                                @foreach($componentlists as $componentlist)
                                    <option value="{{ $componentlist }}">{{ $componentlist }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Action</label>
                            <select class="form-control" id="action" name="action">
                                <option value="" selected>Please select</option>
                                @foreach($actionlists as $actionlist)
                                    <option value="{{ $actionlist }}">{{ $actionlist }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Action At</label>
                            <input type="text" class="form-control datepicker" id="actionat" name="actionat" placeholder="Select Date">
                        </div>
                        <div class="col-md-4">
                            <label>Action By</label>
                            <input type="text" class="form-control" id="actionby" name="actionby" placeholder="Enter Action By">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="Enter Description">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('audittrail.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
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
{{-- @endif --}}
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

    $('.select2').select2();
    $('.datepicker').datepicker({
        autoclose: true,
        format: 'dd/mm/yyyy'
    });

    $('#search').val('0');

    $('.goSearch').click(function(){
        $('#searchBox').show();
        $('#search').val('1');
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
        "searching": false,
        "pageLength": 10,
        "pagingType": "full_numbers",
        "lengthMenu": [ 10, 25, 50, 75, 100 ],
        "ajax": {
            "url": "{{ route('audittrail.list') }}",
            "data": function(data) {
                data.module = $("#module").val();
                data.component = $("#component").val();
                data.action = $("#action").val();
                data.actionby = $("#actionby").val();
                data.actionat = $("#actionat").val();
                data.description = $("#description").val();
                data.search = $("#search").val();
            },
            "dataSrc": function(data){
                return data.data;
            }
        },
        "columns": [
            {   "data": "audit_trail_module", "title":"Module" },
            {   "data": "audit_trail_component", "title":"Component" },
            {   "data": "audit_trail_action", "title":"Action" },
            {
                "data": "users_id", "title":"Action By",
                "render": function ( data, type, row, meta ) {
                    return row["user"]["name"] + ' (' + row["user"]["username"] + ')';
                }
            },
            {
                "data": "created_at", "title":"Action At",
                "render": function(date) {
                    return moment(date).format("DD-MMM-YYYY HH:mm");
                },

            },
            {   "data": "audit_trail_desc", "title":"Description", "width":"550px" },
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
                filename: 'Class Information',
                orientation: 'landscape',
                pageSize: 'A4',
                title : 'Class Information Report'
            },
            'colvis'
        ]

    }).container().appendTo($('#button'));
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
