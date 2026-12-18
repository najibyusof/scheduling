@extends('layouts.master')
@section('contentHeader')
<h1>
    <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Duplicate Calendar Holiday</span>
</h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="createCalendarHolidayForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-4 form-group">
                            <label>From Year</label><span class="text-red">*</span>
                            <select class="form-control" id="fromyear" name="fromyear" required="required">
                                <option disabled selected>Select Year</option>
                                @foreach($years as $year)
                                <option value="{{$year->id}}">{{$year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 form-group">
                            <label>To Year</label><span class="text-red">*</span>
                            <select class="form-control" id="toyear" name="toyear" required="required">
                                <option disabled selected>Select Year</option>
                                @foreach($years as $year)
                                <option value="{{$year->id}}">{{$year->year}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createCalendarHoliday"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('calendarholiday.duplicate') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('calendarholiday.list') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
