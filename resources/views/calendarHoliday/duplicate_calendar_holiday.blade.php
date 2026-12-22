@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-copy"></i> Duplicate Calendar Holiday</span></h1>
    <p class="hope-page-subtitle">Copy calendar holidays from one year to another year.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar-check-o"></i>Calendar Holiday</span>
        <span><i class="fa fa-asterisk"></i>Required fields marked *</span>
    </div>
</div>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-copy"></i> Duplicate calendar holiday</h3>
                    <p class="hope-card-subtitle">Choose the source year and the destination year for the copy.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-copy"></i> Duplicate</span>
            </div>
            <form role="form" id="createCalendarHolidayForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-4 form-group">
                            <label>From Year</label><span class="text-red">*</span>
                            <select class="form-control" id="fromyear" name="fromyear" required="required">
                                <option value="" disabled selected>Select Year</option>
                                @foreach($years as $year)
                                <option value="{{$year->id}}">{{$year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-4 form-group">
                            <label>To Year</label><span class="text-red">*</span>
                            <select class="form-control" id="toyear" name="toyear" required="required">
                                <option value="" disabled selected>Select Year</option>
                                @foreach($years as $year)
                                <option value="{{$year->id}}">{{$year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createCalendarHoliday"> Save</button>
                                <a href="{{ route('calendarholiday.duplicate') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('calendarholiday.list') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
$( document ).ready(function() {
    $('.createCalendarHoliday').click(function(event){
        event.preventDefault();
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
                    url: '{{ route('calendarholiday.storeduplicate') }}',
                    data: fd,
                    dataType:'JSON',
                    type:'POST',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if(action == 'exit')
                        window.location.href = '{{ route('calendarholiday.list') }}';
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
