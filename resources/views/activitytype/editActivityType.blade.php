@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Academic Activity Type</span></h1>
    <p class="hope-page-subtitle">Update the academic activity type details for {{ $activitytype->activity_type_name }}.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-tags"></i>Academic Calendar</span>
        <span><i class="fa fa-pencil"></i>Edit existing activity type</span>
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
                    <h3 class="box-title"><i class="fa fa-tags"></i> Academic activity type details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the academic activity type directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit activity type</span>
            </div>
            <form role="form" id="editActivityTypeForm">
                @csrf
                <div class="box-body hope-preset-body">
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
                            <div class="hope-preset-form-footer">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save editActivityType"> Save</button>
                                <a href="{{ route('editacttype', encrypt($activitytype->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('viewacttype') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
