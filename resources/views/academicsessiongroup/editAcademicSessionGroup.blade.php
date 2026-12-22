@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Academic Session Group</span></h1>
    <p class="hope-page-subtitle">Update the session group name or description.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-users"></i>Academic Calendar</span>
        <span><i class="fa fa-pencil"></i>Edit existing session group</span>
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
                    <h3 class="box-title"><i class="fa fa-users"></i> Academic session group details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the session group directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit session group</span>
            </div>
            <form role="form" id="editAcademicSessionGroupForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Group Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" value="{{ $academicsessiongroup->academic_session_group_name }}" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Group Description</label>
                            <textarea class="form-control" type="text" name="description">{{ $academicsessiongroup->academic_session_group_desc }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save editAcademicSessionGroup"> Save</button>
                                <a href="{{ route('academicsessiongroup.edit',encrypt($academicsessiongroup->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('academicsessiongroup.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

            $('.editAcademicSessionGroup').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editAcademicSessionGroupForm")[0]);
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
                            url: '{{ route('academicsessiongroup.update',encrypt($academicsessiongroup->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('academicsessiongroup.view') }}';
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
