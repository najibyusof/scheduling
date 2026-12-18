@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Academic Activity Type</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="createActivityTypeForm">
                @csrf
                <div class="box-body">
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
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createActivityType"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('createacttype') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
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
