@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Department</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editDepartmentForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Campus Name</label><span class="text-red">*</span>
                            <select id="campus" name="campus" class="form-control" required>
                                <option>Please Select</option>
                                @foreach ($campuses as $campus)
                                    <option value="{{$campus->id}}" {{$departments->campus_id==$campus->id? 'selected':''}}>{{$campus->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Department Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{$departments->code}}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Department Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{$departments->name}}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Department Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required="">{{$departments->description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editDepartment"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('department.edit',encrypt($departments->id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('department.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
        $(document).ready(function() {
               
            $('.editDepartment').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editDepartmentForm")[0]);             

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
                            url: '{{ route('department.update',encrypt($departments->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('department.view') }}';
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