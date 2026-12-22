@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Academic Calendar</span></h1>
    <p class="hope-page-subtitle">Update calendar details and remarks for {{ optional($academic->year)->year }}.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar"></i>Academic Calendar</span>
        <span><i class="fa fa-pencil"></i>Edit existing calendar</span>
    </div>
</div>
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
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-calendar"></i> Academic calendar details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the academic calendar list.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit calendar</span>
            </div>
            <form role="form" id="editAcademicCalendarForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Calendar Name</label><span class="text-red">*</span>
                            <input type="text" class="form-control" placeholder="Academic Calendar Name" id="name" name="name" required value="{{$academic->academic_calendar_name}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Calendar Year</label><span class="text-red">*</span>
                            <select class="form-control" id="year" name="year" required>
                                <option value="" selected>Select Year</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year->id }}" {{ $academic->academic_calendar_year_id==$year->id? 'selected':''}} required>{{ $year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Name</label><span class="text-red">*</span>
                            <select class="form-control" id="session" name="session" required>
                                <option value="" selected>Select Session</option>
                                @foreach ($academicSessions as $academicSession)
                                    <option value="{{$academicSession->id}}" {{ $academic->academic_session_id==$academicSession->id? 'selected':''}}>{{$academicSession->academic_session_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label>Remarks</label><span class="text-red">*</span>
                            <textarea id="description" name="description" class="form-control" required>{{$academic->academic_calendar_description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editAcademicCalendar"> Save</button>
                                <a href="{{ route('academiccalendar.edit',encrypt($academic->academic_calendar_id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('academiccalendar.list') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
                "paging":   true,
                "pageLength": 10,
                "info":   false,
                "searching": false,
            });
      });

    </script>

@endsection
