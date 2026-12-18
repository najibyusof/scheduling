@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Academic Activity Type</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editActivityTypeForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" class="form-control" value="{{ $activitytype->activity_type_name }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required>{{ $activitytype->activity_type_description }}</textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type Display Order</label><span class="text-red">*</span>
                            <select class="form-control" id="display_order" name="display_order">
                                @for($index=1;$index<21;$index++)
                                    <option value="{{ $index }}" {{ $activitytype->activity_type_display_order==$index?"selected":"" }}>{{ $index }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save editActivityType"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('editacttype', encrypt($activitytype->id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('viewacttype') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
            $('.editActivityType').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editActivityTypeForm")[0]);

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
                            url: '{{ route('updateacttype',encrypt($activitytype->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('viewacttype') }}';
                            },
                            error: function(jqXhr, json, errorThrown){
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value) {
                                    $.notify({
                                        icon: "ti-close",
                                        message: value

                                    },{
                                        type: 'danger',
                                        timer: 3000,
                                        placement: {
                                            from: 'top',
                                            align: 'right'
                                        }
                                    });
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
