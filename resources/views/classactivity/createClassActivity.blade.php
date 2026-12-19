@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Class Activity</span></h1>
    <p class="hope-page-subtitle">Add a class activity type with a short code, name and description.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-cogs"></i>Pre-settings</span>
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
                    <h3 class="box-title"><i class="fa fa-cogs"></i> Class activity details</h3>
                    <p class="hope-card-subtitle">Enter the activity information used across course and timetable setup.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New activity</span>
            </div>
            <form role="form" id="createClassActivityForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Class Activity Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" maxlength="3" />
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Activity Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Class Activity Description</label><span class="text-red">*</span>
                            <textarea id="description" name="description" required="true" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <input type="hidden" id="actionAfter" name="actionAfter" value="">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createClassActivity"> Save and Exit</button>
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createClassActivity"> Save and New</button>
                                <a href="{{ route('classactivity.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('classactivity.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

            $('.createClassActivity').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createClassActivityForm")[0]);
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
                            url: '{{ route('classactivity.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('classactivity.view') }}';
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