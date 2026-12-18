@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Class Activity</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
            <form role="form" id="editClassActivityForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Class Activity Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" value="{{$classactivity->code}}" class="form-control" maxlength="3" />
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Activity Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" value="{{$classactivity->name}}" class="form-control" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Class Activity Description</label><span class="text-red">*</span>
                            <textarea id="description" name="description" required="true" class="form-control">{{$classactivity->description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editClassActivity"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('classactivity.edit',encrypt($classactivity->id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('classactivity.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
            $('.editClassActivity').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editClassActivityForm")[0]);             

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
                            url: '{{ route('classactivity.update',encrypt($classactivity->id)) }}',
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
                    toastr.error('Data not updated.', 'Canceled!');
                })
            });
        });
    </script>

@endsection