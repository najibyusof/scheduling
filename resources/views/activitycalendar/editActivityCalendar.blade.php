@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Academic Activity</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editActivityCalendarForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type</label>
                            <select class="form-control" name="acttype" required="required">
                                <option selected>Select Activity Type</option>
                                @foreach ($activitytypes as $activitytype)
                                <option value="{{ $activitytype->id}}" {{ $activitytype->id==$activitycalendar->activity_type_id? 'selected':''}} >{{ $activitytype->activity_type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Name</label>
                            <input type="text" class="form-control" placeholder="Activity Name" id="name" name="name" value="{{ $activitycalendar->academic_calendar_activity_name }}" required="required">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Activity Action By</label>
                            <select class="form-control" name="eventowner" required="required">
                                <option selected>Select Action By</option>
                                @foreach ($eventowners as $eventowner)
                                <option value="{{ $eventowner->id}}" {{ $eventowner->id==$activitycalendar->event_owner_id? 'selected':''}} >{{ $eventowner->event_owner_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Start Date</label>
                            <input class="form-control datepicker" type="text" name="start_date" value="{{ $activitycalendar->start_date->format('d/m/Y') }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" id="description" name="description">{{ $activitycalendar->academic_calendar_activity_description }}</textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>End Date</label>
                            <input class="form-control datepicker" type="text" name="end_date" value="{{ $activitycalendar->end_date->format('d/m/Y') }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Text Color</label>
                            <select class="form-control" name="text_color">
                                <option value="" selected>Select Color</option>
                                <option value="#000000" {{ $activitycalendar->text_color=='#000000'?'selected':'' }}>Black</option>
                                <option value="red" {{ $activitycalendar->text_color=='red'?'selected':'' }}>Red</option>
                                <option value="blue" {{ $activitycalendar->text_color=='blue'?'selected':'' }}>Blue</option>
                                <option value="green" {{ $activitycalendar->text_color=='green'?'selected':'' }}>Green</option>
                            </select>
                        </div>
                        <input type="hidden" name="academic_calendar" value="{{ encrypt($activitycalendar->academic_calendar_id) }}">
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save editActivityCalendar"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('activitycalendar.edit',encrypt($activitycalendar->academic_calendar_activity_id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('activitycalendar.list',encrypt($activitycalendar->academic_calendar_id)) }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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

            $('.datepicker').datepicker({
              autoclose: true,
              format: 'dd/mm/yyyy'
            });

            $('.editActivityCalendar').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editActivityCalendarForm")[0]);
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
                            url: '{{ route('activitycalendar.update',encrypt($activitycalendar->academic_calendar_activity_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('activitycalendar.list',encrypt($activitycalendar->academic_calendar_id)) }}';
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
      });

    </script>

@endsection
