@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Academic Activity</span></h1>
    <p class="hope-page-subtitle">Add an activity to {{ $academics->academic_calendar_name }}.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar-minus-o"></i>Academic Activity</span>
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
                    <h3 class="box-title"><i class="fa fa-calendar-minus-o"></i> Academic activity details</h3>
                    <p class="hope-card-subtitle">Choose the activity type and action by, then enter the name, dates and remarks.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New activity</span>
            </div>
            <form role="form" id="createActivityCalendarForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type</label><span class="text-red">*</span>
                            <select class="form-control" name="acttype" required="required">
                                <option value="" selected>Select Activity Type</option>
                                @foreach ($activitytypes as $activitytype)
                                <option value="{{ $activitytype->id }}">{{ $activitytype->activity_type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Name</label><span class="text-red">*</span>
                            <input type="text" class="form-control" placeholder="Activity Name" id="name" name="name" required="required">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Activity Action By</label><span class="text-red">*</span>
                            <select class="form-control" name="eventowner" required="required">
                                <option value="" selected>Select Action By</option>
                                @foreach ($eventowners as $eventowner)
                                <option value="{{ $eventowner->id }}">{{ $eventowner->event_owner_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Start Date</label><span class="text-red">*</span>
                            <input class="form-control datepicker" type="text" name="start_date" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Remarks</label>
                            <textarea class="form-control" id="description" name="description"></textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>End Date</label><span class="text-red">*</span>
                            <input class="form-control datepicker" type="text" name="end_date" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Text Color</label>
                            <select class="form-control" name="text_color">
                                <option value="" selected>Select Color</option>
                                <option value="#000000">Black</option>
                                <option value="red">Red</option>
                                <option value="blue">Blue</option>
                                <option value="green">Green</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save createActivityCalendar"> Save</button>
                                <a href="{{ route('activitycalendar.create',encrypt($academics->academic_calendar_id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('activitycalendar.list',encrypt($academics->academic_calendar_id)) }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
@include('partials.dateRangeValidation')

    <script type="text/javascript">
        $(document).ready(function() {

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

            $('.createActivityCalendar').click(function(event){

                event.preventDefault();

                if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
                    toastr.error('End date cannot be less than start date.', 'Failure!');
                    return;
                }

                var fd = new FormData($("#createActivityCalendarForm")[0]);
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
                            url: '{{ route('activitycalendar.store',encrypt($academics->academic_calendar_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('activitycalendar.list',encrypt($academics->academic_calendar_id)) }}';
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
