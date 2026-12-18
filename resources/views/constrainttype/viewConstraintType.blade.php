@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Constraint Type</span>
    </h1>
@endsection
@section('content')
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
                        <div class="fa fa-reorder"></div>&nbsp;List of Constraint Type
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="pull-right">
                        <a href="{{ route('constrainttype.create') }}" class="btn btn-primary pull-right btn-edt-add">
                            <span><i class="fa fa-plus"></i>Add</span>
                        </a>
                    </div>
                </div>
            </div>        
            <div class="box-body">
                <table id="result" class="table table-striped">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach($constrainttypes as $constrainttype)
                        <tr>
                            <td>{{ $constrainttype->constraint_type_name }}</td>
                            <td>{{ $constrainttype->constraint_type_description }}</td>
                            <td>
                                <input type="checkbox" id="active_status" data-key="{{ encrypt($constrainttype->id) }}" name="active_status" {{ $constrainttype->isActive=="Y"? 'checked':'' }} style="cursor:pointer"> Active
                            </td>
                            <td>
                                <a href="{{ route('constrainttype.edit',encrypt($constrainttype->id)) }}" class="btn btn-default">
                                    <span class="btn-label">
                                        <i class="ti-pencil"></i>
                                    </span>Edit
                                </a>
                                <button class="btn btn-danger deleteConstraintType" data-id="{{ encrypt($constrainttype->id) }}" type="button">
                                    <span class="btn-label">
                                        <i class="ti-trash"></i>
                                    </span>Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
     </div>
 </div>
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

            var table = $('#result').DataTable( {
                "aaSorting": [0, 'desc'],
                "paging":   true,
                "ordering": true,
                "info":     true,
                "searching" : true,
                "columnDefs": [
                    { "orderable": false, "targets": [3] }
                ],
                "pagingType": "simple_numbers",
                "lengthMenu": [ 10, 25, 50, 75, 100 ] ,
                "lengthChange": true ,
                "pageLength" : 10 ,
                "dom": '<"top"<"pull-left"i>p>rt<"bottom"<"pull-left"l>p>',
                "language": {
                    "paginate": {
                        "next": ">",
                        "previous" : "<"
                    }
                }
            });

            $('.deleteConstraintType').click(function(event){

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
                            url: '{{ route('constrainttype.delete') }}',
                            data: {
                                "id": id,
                            },
                            dataType:'JSON',
                            type:'POST',
                            success: function(response) {
                                window.location.href = '{{ route('constrainttype.view') }}';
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
                filename: 'Contsraint Type Information',
                orientation: 'portrait',
                pageSize: 'A4',
                title : 'Contsraint Type Information Report'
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
                    url : '{{ route('constrainttype.updatestatus') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        window.location.href = '{{ route('constrainttype.view') }}';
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

