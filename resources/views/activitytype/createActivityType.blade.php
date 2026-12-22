@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Academic Activity Type</span></h1>
    <p class="hope-page-subtitle">Add an academic activity type with its description and display order.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-tags"></i>Academic Calendar</span>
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
                    <h3 class="box-title"><i class="fa fa-tags"></i> Academic activity type details</h3>
                    <p class="hope-card-subtitle">Enter the name, description and display order for this activity type.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New activity type</span>
            </div>
            <form role="form" id="createActivityTypeForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Type Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required></textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Activity Display Order</label><span class="text-red">*</span>
                            <select class="form-control" id="display_order" name="display_order">
                                @for($index=1;$index<21;$index++)
                                    <option value="{{ $index }}">{{ $index }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createActivityType"> Save</button>
                                <a href="{{ route('createacttype') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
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

            $('.createActivityType').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createActivityTypeForm")[0]);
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
                            url: '{{ route('storeacttype') }}',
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
