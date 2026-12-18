@extends('layouts.master')

@section('content')
<div class="col-md-12">
    <div class="card">
    	<form id="editCourseForm" class="form-horizontal">
        	@csrf
            <div class="card-content">
                <h4 class="card-title">Edit Course</h4>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Code <star>*</star></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" name="code" value="{{$course->code}}" required/>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Name <star>*</label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" name="name" value="{{$course->name}}" required/>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Description <star>*</star> </label>
                        <div class="col-sm-10">
                            <textarea class="form-control" type="text" name="description"> {{$course->description}} </textarea>
                        </div>
                    </div>
                </fieldset>
            </div>
			<div class="card-footer">
                <div class="pull-right">
                    <button type="submit" class="btn btn-success btn-fill editcourse">
                        <span>
                            <i class="ti-save"> Update </i>
                        </span>
                    </button>
        			<a href="{{ route('course.view') }}">
                        <button type="button" class="btn btn-danger btn-fill">
                            <span>
                                <i class="ti-angle-left"> Back </i>
                            </span>
                        </button>
                    </a>
                </div>
				<div class="clearfix"></div>
			</div>
		</form>
    </div>
</div>
@endsection
@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {

            if(localStorage.getItem("stupdatedSuccess"))
            {
                swal({
                    title: 'Done!',
                    text: 'Data has been edited.',
                    type:'success',
                    showConfirmButton: false,
                    timer: 1500,
                })
                localStorage.clear();
            }

            $('.editcourse').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editCourseForm")[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result == true) {
                        $.ajax({
                            url: '{{ route('course.update',encrypt($course->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                localStorage.setItem("stupdatedSuccess",response.OperationStatus);
                                window.location.href = '{{ route('course.edit',encrypt($course->id)) }}';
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
                    swal({
                        title: 'Canceled!',
                        text: 'Data not edited.',
                        type:'error',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                })
            });
        });
    </script>

@endpush
