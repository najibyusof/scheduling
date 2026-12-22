@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Academic Calendar</span></h1>
    <p class="hope-page-subtitle">Add an academic calendar with its year, session and remarks.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar"></i>Academic Calendar</span>
        <span><i class="fa fa-asterisk"></i>Required fields marked *</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-calendar"></i> Academic calendar details</h3>
                    <p class="hope-card-subtitle">Choose the year and session, then enter the calendar name and remarks.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New calendar</span>
            </div>
            <form role="form" id="createAcademicCalendarForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Calendar Name</label><span class="text-red">*</span>
                            <input type="text" class="form-control" placeholder="Academic Calendar Name" id="name" name="name" required>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Calendar Year</label><span class="text-red">*</span>
                            <select class="form-control" id="year" name="year" required>
                                <option value="" selected>Select Year</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year->id }}">{{ $year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Name</label><span class="text-red">*</span>
                            <select class="form-control" id="session" name="session" required>
                                <option value="" selected>Select Session</option>
                                @foreach ($academicSessions as $academicSession)
                                    <option value="{{$academicSession->id}}">{{$academicSession->academic_session_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label>Remarks</label><span class="text-red">*</span>
                            <textarea id="description" name="description" class="form-control" required></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createAcademicCalendar"> Save</button>
                                <a href="{{ route('academiccalendar.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('academiccalendar.list') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                            </div>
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

            $('.createAcademicCalendar').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createAcademicCalendarForm")[0]);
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
                            url: '{{ route('academiccalendar.store') }}',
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
                    toastr.error('Data not created.', 'Canceled!');
                })
            });
      });

    </script>

@endsection
