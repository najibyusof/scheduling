@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Academic Session</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
        <form role="form" id="createAcademicSessionForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Code</label><span class="text-red">*</span>
                        <input type="text" id="code" name="code" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Academic Session Group</label>
                        <select class="form-control" name="group">
                            <option value="" selected>Select Status</option>
                            @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->academic_session_group_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Start Date</label>
                        <input class="form-control datepicker" type="text" name="start_date" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Description</label><span class="text-red">*</span>
                        <textarea class="form-control" type="text" name="description" required=""></textarea>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session End Date</label>
                        <input class="form-control datepicker" type="text" name="end_date" required/>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-building-o" style="margin-right: 10px; margin-left: 10px;"></i>Academic Session Lecturer Week
        </h4>
        <div class="box box-warning">
            <div class="box-body">
                <div class="row">
                   <div class="col-sm-12">
                        <table id="result" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Lecturer Week Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i=1;$i<=14;$i++)
                                <tr>
                                    <td>Week {{ $i }}</td><input type="hidden" name="week_{{ $i }}" value="Week {{ $i }}">
                                    <td><input class="form-control datepicker" type="text" name="start_date_week[{{ $i }}]"/></td>
                                    <td><input class="form-control datepicker" type="text" name="end_date_week[{{ $i }}]"/></td>
                                </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createAcademicSession"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('academicsession.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('academicsession.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
        </form>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        $(document).ready(function() {
            $('.datepicker').datepicker({
              autoclose: true,
              format: 'dd/mm/yyyy'
            });

            $('.createAcademicSession').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createAcademicSessionForm")[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, create it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('academicsession.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('academicsession.view') }}';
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
                    toastr.error('Data not created.', 'Canceled!');
                })
            });
      });

    </script>

@endsection
