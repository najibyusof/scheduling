@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Calendar Holiday for {{ $year->year }}</span></h1>
    <p class="hope-page-subtitle">Update the dates or affected states for {{ $calholiday->holiday->holiday_name }}.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar-check-o"></i>Calendar Holiday</span>
        <span><i class="fa fa-pencil"></i>Edit existing calendar holiday</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-calendar-check-o"></i> Calendar holiday details</h3>
                    <p class="hope-card-subtitle">Update the dates and states shown in the calendar holiday list.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit calendar holiday</span>
            </div>
            <form role="form" id="editCalendarHolidayForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Holiday Name</label><span class="text-red">*</span>
                            <input type="text" class="form-control" id="displayholidayid" name="displayholidayid" value="{{ $calholiday->holiday->holiday_name}}" disabled>
                            <input type="hidden" class="form-control" id="holidayid" name="holidayid" value="{{$calholiday->holiday_id}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Year</label>
                            <input type="text" class="form-control" id="displayholidayyear" name="displayholidayyear" value="{{$year->year}}" disabled>
                            <input type="hidden" class="form-control" id="holidayyear" name="holidayyear" value="{{$year->id}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Start date</label><span class="text-red">*</span>
                            <input type="text" class="form-control datepicker1" placeholder="Select Date Here" id="startdate" name="startdate" value="{{$calholiday->holiday_start_date->format('d/m/Y')}}" required="required">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>End date</label><span class="text-red">*</span>
                            <input type="text" class="form-control datepicker1" placeholder="Select Date Here" id="enddate" name="enddate" value="{{$calholiday->holiday_end_date->format('d/m/Y')}}" required="required">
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
                            @foreach($state->chunk(4) as $stateChunk)
                            <div class="col-sm-3">
                                <div class="hope-preset-check-list">
                                    @foreach($stateChunk as $states)
                                    <label class="hope-preset-check">
                                        <input type="checkbox" class="checkAllState" name="stateid[]" value="{{$states->state_code}}"
                                        @foreach($calholidaystate as $calholidaystates)
                                            @if ($states->state_code== $calholidaystates->state_code)
                                                checked
                                            @endif
                                        @endforeach
                                        >{{$states->state_name}}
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
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editCalendarHoliday"> Save</button>
                                <a href="{{ route('calendarholiday.edit',encrypt($calholiday->calendar_holiday_id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('calendarholiday.detail', encrypt($calholiday->holiday_year_id)) }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

        $('.yearpicker').datepicker({
            autoclose: true,
            viewMode: 'years',
            minViewMode: 'years',
            format: 'yyyy'
        });

        $('.editCalendarHoliday').click(function(event){

            event.preventDefault();

            if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
                toastr.error('End date cannot be less than start date.', 'Failure!');
                return;
            }

            var fd = new FormData($("#editCalendarHolidayForm")[0]);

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
                        url: '{{ route('calendarholiday.update',encrypt($calholiday->calendar_holiday_id)) }}',
                        data: fd,
                        dataType:'JSON',
                        type:'POST',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            window.location.href = '{{ route('calendarholiday.detail', encrypt($calholiday->holiday_year_id)) }}';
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
