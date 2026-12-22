@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Holiday</span></h1>
    <p class="hope-page-subtitle">Add a holiday name and description for use in calendar holidays.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-sun-o"></i>Academic Calendar</span>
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
                    <h3 class="box-title"><i class="fa fa-sun-o"></i> Holiday details</h3>
                    <p class="hope-card-subtitle">Enter the holiday name and a clear description.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New holiday</span>
            </div>
            <form role="form" id="createHolidayForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Holiday Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Holiday Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <input type="hidden" id="actionAfter" name="actionAfter" value="">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createHoliday"> Save and Exit</button>
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createHoliday"> Save and New</button>
                                <a href="{{ route('createholiday') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('viewholiday') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

            $('.createHoliday').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createHolidayForm")[0]);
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
                            url: '{{ route('storeholiday') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('viewholiday') }}';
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
