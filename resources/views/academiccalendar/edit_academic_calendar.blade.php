@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Academic Calendar for {{ $academic->year->year }}</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editAcademicCalendarForm">
            @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Calendar Name</label>
                            <input type="text" class="form-control" placeholder="Academic Calendar Name" id="name" name="name" required value="{{$academic->academic_calendar_name}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Calendar Year</label>
                            <select class="form-control" id="year" name="year" required>
                                <option selected>Select Year</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year->id }}" {{ $academic->academic_calendar_year_id==$year->id? 'selected':''}} required>{{ $year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Name</label>
                            <select class="form-control" id="session" name="session" required>
                                <option selected>Select Session</option>
                                @foreach ($academicSessions as $academicSession)
                                    <option value="{{$academicSession->id}}" {{ $academic->academic_session_id==$academicSession->id? 'selected':''}}>{{$academicSession->academic_session_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label>Remarks</label>
                            <textarea id="description" name="description" class="form-control">{{$academic->academic_calendar_description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editAcademicCalendar"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('academiccalendar.edit',encrypt($academic->academic_calendar_id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('academiccalendar.list') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

        {{-- <h4 style="margin-bottom: 15px;"">
            <i class="fa fa-users" style="margin-right: 10px; margin-left: 10px;"></i>List Batches
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addBatch"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Batch</button>
            </span>
        </h4>

        <div class="box box-warning">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="result" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Batch Name</th>
                                    <th>Batch Description</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> --}}

{{-- <div id="addMdl" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader">Search Batch</h4>
            </div>
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div> --}}

{{-- @include('adminLTE.partial.delModal') --}}
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        $(document).ready(function() {
            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            // $('body').on('click','.addBatch',function () {
            //     var id = "{{$academic->academic_calendar_id}}";
            //     $.get('/admin/academiccalendar/searchBatchModal/' + encodeURI(id),function (data) {
            //         $('#addMdl_body').html(data);
            //         $('#addMdl').modal('show');
            //     });
            // });

            $('body').on('click','#submitMdl',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);

                $.ajax({
                    type : 'POST',
                    url : '{{ route('academiccalendar.storebatch') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        toastr.success(data.message, 'Success!');
                        $('#addMdl').modal('hide');
                        $('#result').DataTable().ajax.reload( null, false );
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

            $('.editAcademicCalendar').click(function(event){
                event.preventDefault();

                var fd = new FormData($("#editAcademicCalendarForm")[0]);
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('academiccalendar.update' ,encrypt($academic->academic_calendar_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('academiccalendar.list') }}';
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
                    toastr.error('Data not updated.', 'Canceled!');
                })
            });

            var table = $('#result').DataTable( {
                "processing" : true,
                "serverSide" : true,
                "responsive" : true ,
                "ajax": {
                    "url": "{{ route('academiccalendar.viewBatch') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($academic->academic_calendar_id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {   "data": "batches.name" },
                    {   "data": "batches.description" },
                    {
                        "data": "id",
                        "render": function ( data, type, row, meta ) {
                            return '<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/academiccalendar/deleteBatch/' + data + '">&nbsp; Delete</button>' + "&nbsp" ;
                        }
                    }
                ],
                'ordering' : false,
                "paging":   false,
                "info":   false,
                "searching": false,
            });
      });

    </script>

@endsection
