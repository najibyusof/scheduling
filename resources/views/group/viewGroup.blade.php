@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-users"></i> Student Groups</span></h1>
    <p class="hope-page-subtitle">Manage student groups, capacity, study mode and the programs linked to each group.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-users"></i>Pre-settings</span>
        <span><i class="fa fa-building"></i>Campus and faculty groups</span>
        <span><i class="fa fa-check-circle"></i>Status control</span>
    </div>
</div>
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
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
    <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-list"></i> Student group directory</h3>
                <p class="hope-card-subtitle">Search groups by course, campus, faculty, code and status.</p>
            </div>
            <div class="hope-head-actions hope-preset-actions">
                @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
                    <a href="{{ route('group.create') }}" class="btn btn-primary btn-edt-add">
                        <i class="fa fa-plus"></i> Add group
                    </a>
                @endif
                <button type="button" class="btn btn-default" data-toggle="collapse" data-target="#presetFilters" aria-controls="presetFilters" aria-expanded="false"><i class="fa fa-sliders"></i> Filters</button>
                <div id="button" class="hope-export-actions"></div>
            </div>
        </div>
        <div id="presetFilters" class="hope-preset-filters collapse">
            <form id="search-form" name="search-form" method="post" action="{{ route('group.view') }}">
                {{ csrf_field() }}
                <div class="hope-preset-filter-grid">
                    <div class="form-group">
                        <label for="subject">Course</label>
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Course code or name">
                    </div>
                    <div class="form-group">
                        <label for="campus">Campus</label>
                        <select id="campus" class="form-control" name="campus">
                            @if(auth()->user()->rolesession->id == 1)
                                <option value="">All campuses</option>
                            @endif
                            @foreach($campuses as $campus)
                                <option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="faculty">Faculty</label>
                        <select id="faculty" class="form-control" name="faculty">
                            @if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                <option value="">All faculties</option>
                            @endif
                            @foreach($facultys as $faculty)
                                <option value="{{ $faculty->id }}">{{ $faculty->code }} - {{ $faculty->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select class="form-control" id="status" name="status">
                            <option value="" selected>All statuses</option>
                            <option value="Y">Active</option>
                            <option value="N">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Student group code</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter student group code">
                    </div>
                    <div class="form-group">
                        <label for="description">Student group description</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Enter student group description">
                    </div>
                    <div class="hope-preset-filter-actions">
                        <button class="btn btn-primary goSearch" type="button"><i class="fa fa-search"></i> Search</button>
                        <a href="{{ route('group.view') }}" class="btn btn-default"><i class="fa fa-repeat"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
        <div class="box-body hope-preset-body">
            <div class="hope-preset-table-wrap">
                <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact"></table>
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

    <script type="text/javascript">
    $(document).ready(function() {

        $(document).on('change','#campus', function(){
                var campusID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('zone.campuszone') }}',
                    data : {'id':campusID},
                    success : function(data){
                        console.log(data);
                        op += '<option value="0">Select Faculty</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                        }

                        $('#faculty').html('');
                        $('#faculty').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

        if ($("#hidStatus").val()!="-"){
            toastr.success($("#hidStatus").val(), 'Success!');
            $("#hidStatus").val("-");
        }

        $('.select2').select2();

        var table = $('#result').DataTable({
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
            "serverMethod": "post",
            "ajax": {
                "url": "{{ route('group.listgroup') }}",
                "data": function ( d ) {
                    d.src = "datatable" ;
                    d.subject = $("#subject").val();
                    d.name = $("#name").val();
                    d.campus = $("#campus").val();
                    d.faculty = $("#faculty").val();
                    d.description = $("#description").val();
                    d.status = $("#status").val();
                },
                "dataSrc": "data"
            },
            "columns": [
                {
                    "data": "subject", "title":"Course",
                    "render":  function ( data, type, row, meta ) {
                        if (data) {
                            return data.subject_code + " - " + data.subject_name;
                        } else {
                            return 'N/A';
                        }
                    },
                },
                {   "data": "group_name", "title":"Student Groups Code" },
                {
                    "data": "campus", "title":"Campus",
                    "render":  function ( data, type, row, meta ) {
                        if(data) {
                            return data.code + " - " + data.name;
                        } else {
                            return 'N/A';
                        }
                    },
                },
                {
                    "data": "faculty", "title":"Faculty",
                    "render":  function ( data, type, row, meta ) {
                        if(data) {
                            return data.code + " - " + data.name;
                        } else {
                            return 'N/A';
                        }
                    },
                },
                {   "data": "studymode.study_mode_name", "title":"Study Mode" },
                {   "data": "capacity", "title":"Capacity" },
                {   "data": "isActive", "title":"Status",
                    "render":  function ( data, type, row, meta ) {
                        var status = 'checked';
                        if (data=='N'){
                            status='';
                        }
                        $row = '';
                        if(row["update_permission"] == true)
                            $row += '<label class="hope-status-switch"><input type="checkbox" class="active-status" id="active_status" data-key="' + row["encrypt_id"] + '" ' + status + '><span>' + (data == 'N' ? 'Inactive' : 'Active') + '</span></label>';

                        return $row;
                    }
                },
                {
                    "data": "id", "title": "Action", "orderable": false,
                    "render": function ( data, type, row, meta ) {
                        $row = '';
                        if(row["update_permission"] == true || row["delete_permission"] == true)
                            $row += '<div class="hope-row-actions">';
                        if(row["update_permission"] == true)
                            $row += '<button type="button" class="btn btn-default btn-sm editGroup" data-id="' + row["encrypt_id"] + '"><i class="fa fa-pencil"></i> Edit</button>';
                        if(row["delete_permission"] == true)
                            $row += '<button type="button" class="btn btn-danger btn-sm deleteGroup"  data-id="'+ row["encrypt_id"] + '"><i class="fa fa-trash"></i> Delete</button>';
                        if(row["update_permission"] == true || row["delete_permission"] == true)
                            $row += '</div>';
                        return $row;
                    }, "width": "100px",
                }
            ]
        });

        $('.goSearch').click(function(){
            $('#searchBox').show();
            table.draw();
        });

        $('body').on('click','.editGroup',function (event) {
            var id = $(this).data("id");
            window.location.href = "/admin/group/edit/" + id;
        });

        $('body').on('click', '.deleteGroup', function(event){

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
                        url: '{{ route('group.delete') }}',
                        data: {
                            "id": id,
                        },
                        dataType:'JSON',
                        type:'POST',
                        success: function(response) {
                            window.location.href = '{{ route('group.view') }}';
                        },
                        error: function(jqXhr, json, errorThrown) {
                            var errors = jqXhr.responseJSON;
                            toastr.error((errors && errors.message) ? errors.message : 'Data not deleted.', 'Failure!');
                        }
                    });
                }
            }).catch(function(){
                toastr.error('Data not deleted.', 'Canceled!');
            })
        });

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
                url : '{{ route('group.updatestatus') }}',
                processData : false ,
                contentType : false ,
                data : dataFrm,
                success : function(data){
                    window.location.href = '{{ route('group.view') }}';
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
                    filename: 'Group Information',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title : 'Group Information Report'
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
