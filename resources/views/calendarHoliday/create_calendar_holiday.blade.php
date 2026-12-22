@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Calendar Holiday for {{ $year->year }}</span></h1>
    <p class="hope-page-subtitle">Add a holiday to {{ $year->year }} with its dates and affected states.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar-check-o"></i>Calendar Holiday</span>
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
                    <h3 class="box-title"><i class="fa fa-calendar-check-o"></i> Calendar holiday details</h3>
                    <p class="hope-card-subtitle">Choose the holiday, year, start and end dates, then select the affected states.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New calendar holiday</span>
            </div>
            <form role="form" id="createCalendarHolidayForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Holiday Name</label><span class="text-red">*</span>
                            <select class="form-control" id="holidayid" name="holidayid" required="required">
                                <option value="" selected>Select Holiday</option>
                                @foreach($holidays as $holiday)
                                <option value="{{ $holiday->id }}">{{$holiday->holiday_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Year</label>
                            <input type="text" class="form-control" id="displayholidayyear" name="displayholidayyear" value="{{$year->year}}" disabled>
                            <input type="hidden" class="form-control" id="holidayyear" name="holidayyear" value="{{$year->id}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Start date</label><span class="text-red">*</span>
                            <input type="text" class="form-control datepicker1" placeholder="Select Date Here" id="startdate" name="startdate" required="required">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>End date</label><span class="text-red">*</span>
                            <input type="text" class="form-control datepicker1" placeholder="Select Date Here" id="enddate" name="enddate" required="required">
                        </div>
                    </div>
                    <div class="hope-preset-section">
                        <div class="hope-preset-section-head">
                            <div>
                                <h4><i class="fa fa-map-marker"></i> State</h4>
                                <p>Select the states that this holiday applies to.</p>
                            </div>
                            <label class="hope-preset-check"><input type="checkbox" class="toggleState"/> SELECT ALL</label>
                        </div>
                        <div class="row">
                            @foreach($states->chunk(4) as $stateChunk)
                            <div class="col-sm-3">
                                <div class="hope-preset-check-list">
                                    @foreach($stateChunk as $state)
                                    <label class="hope-preset-check">
                                        <input type="checkbox" class="checkAllState" name="stateid[]" value="{{$state->state_code}}"> {{$state->state_name}}
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createCalendarHoliday"> Save</button>
                                <a href="{{ route('calendarholiday.create', encrypt($year->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('calendarholiday.detail', encrypt($year->id)) }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
$( document ).ready(function() {

    var allStateChecked = $('.checkAllState:checked').length;
    var allState = $('.checkAllState').length;

    if(allStateChecked == allState){
        $('.toggleState').prop('checked', true);
    }

    // check all state
    $('.toggleState').click(function(event) {
        if(this.checked) {
            // Iterate each checkbox
            $('.checkAllState').each(function() {
                this.checked = true;
            });
        }
        else {
            $('.checkAllState').each(function() {
                this.checked = false;
            });
        }
    });

    $('.datepicker1').datepicker({
        autoclose: true,
        format: 'dd/mm/yyyy'
    });

    var $dateStart = $('input[name="startdate"]').first();
    var $dateEnd = $('input[name="enddate"]').first();
    $dateStart.add($dateEnd).on('changeDate change', function(){
        if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
            hopeWarnEndBeforeStart($dateEnd, true);
        }
    });

    $('.createCalendarHoliday').click(function(event){
        event.preventDefault();
        if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
            toastr.error('End date cannot be less than start date.', 'Failure!');
            return;
        }
        var action = $(this).attr('data-action');

        var fd = new FormData($("#createCalendarHolidayForm")[0]);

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
                    url: '{{ route('calendarholiday.store') }}',
                    data: fd,
                    dataType:'JSON',
                    type:'POST',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if(action == 'exit')
                        window.location.href = '{{ route('calendarholiday.detail', encrypt($year->id)) }}';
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
