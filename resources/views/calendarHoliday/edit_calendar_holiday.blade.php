@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Calendar Holiday for {{ $year->year }}</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editCalendarHolidayForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Holiday Name</label><span class="text-red">*</span>
                            <!-- <select class="form-control" id="holidayid" name="holidayid" required="required">
                                <option selected>Select Holiday</option>
                                @foreach($holiday as $holidays)
                                    <option value="{{$holidays->id}}" {{( $calholiday->holiday_id==$holidays->id)? 'selected':''}}>{{$holidays->holiday_name}}</option>
                                @endforeach
                            </select> -->
                            <input type="text" class="form-control" id="displayholidayid" name="displayholidayid" value="{{ $calholiday->holiday->holiday_name}}" disabled>
                            <input type="hidden" class="form-control" id="holidayid" name="holidayid" value="{{$calholiday->holiday_id}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Year</label>
                            <input type="text" class="form-control" id="displayholidayyear" name="displayholidayyear" value="{{$year->year}}" disabled>
                            <input type="hidden" class="form-control" id="holidayyear" name="holidayyear" value="{{$year->id}}">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Start date</label>
                            <input type="text" class="form-control datepicker1" placeholder="Select Date Here" id="startdate" name="startdate" value="{{$calholiday->holiday_start_date->format('d/m/Y')}}" required="required">
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>End date</label>
                            <input type="text" class="form-control datepicker1" placeholder="Select Date Here" id="enddate" name="enddate" value="{{$calholiday->holiday_end_date->format('d/m/Y')}}" required="required">
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>State</label>
                            <ul>
                                <label class="checkbox-inline"><input type="checkbox" class="toggleState"/>SELECT ALL</label>
                            </ul>
                            <div class="row">
                                <div class="col-sm-3">
                                    <ul>
                                    @php $i = 0; @endphp
                                    @foreach($state as $states)
                                        <li>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" class="checkAllState" name="stateid[]" value="{{$states->state_code}}"
                                            @foreach($calholidaystate as $calholidaystates)
                                                @if ($states->state_code== $calholidaystates->state_code)
                                                    checked
                                                @endif
                                            @endforeach
                                            >{{$states->state_name}}
                                        </label>
                                        </li>
                                        @php $i++; @endphp
                                        @php if ($i==4 || $i==8 || $i==12)
                                            echo '</ul></div><div class="col-sm-3"><ul>'
                                        @endphp
                                    @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editCalendarHoliday"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('calendarholiday.edit',encrypt($calholiday->calendar_holiday_id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('calendarholiday.detail', encrypt($calholiday->holiday_year_id)) }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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

        $('.yearpicker').datepicker({
            autoclose: true,
            viewMode: 'years',
            minViewMode: 'years',
            format: 'yyyy'
        });

        $('.editCalendarHoliday').click(function(event){

            event.preventDefault();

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
                            window.location.href = '{{ route('calendarholiday.detail', encrypt($calholiday->holiday_year_id)) }}';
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
