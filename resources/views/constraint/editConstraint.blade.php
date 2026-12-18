@extends('layouts.master')

@section('content')
<div class="col-md-12">
    <div class="card">
        <!-- Breadcrumbs::render('editsubject',$subject->id) -->
    	<form id="editConstraintForm" class="form-horizontal">
        	@csrf
            <div class="card-content">
                <h4 class="card-title">Edit Constraint</h4>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Name <star>*</label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" name="name" value="{{$constraints->constraint_name}}" required/>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Description </label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="description"> {{$constraints->constraint_description}} </textarea>  
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Function Name <star>*</label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" name="functionName" value="{{$constraints->constraint_function_name}}" required/>
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Constraint Type <star>*</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="constraintType" name="constraintType" required="required">
                                <option selected>Select Constraint Type</option>
                               @foreach($constraintTypes as $constrainttype)
                                    <option value="{{$constrainttype->id}}" {{( $constraints->constraint_type_id==$constrainttype->id)? 'selected':''}}>{{$constrainttype->constraint_type_name}}</option>
                                @endforeach
                            </select>
                         </div>
                    </div>
                </fieldset>                
                <label class="col-sm-2"></label>
				<div class="category col-sm-10"><star>*</star> Required fields</div>
            </div>
			<div class="card-footer">
                <div class="pull-right">
                    <button type="submit" class="btn btn-info btn-fill editConstraint">
                        <span>
                            <i class="ti-save"> Update </i>
                        </span>
                    </button>
        			<a href="{{ route('constraint.view') }}">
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

            if(localStorage.getItem("sjupdatedSuccess"))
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
            $('.editConstraint').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editConstraintForm")[0]);             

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
                            url: '{{ route('constraint.update',encrypt($constraints->constraint_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                localStorage.setItem("sjupdatedSuccess",response.OperationStatus);
                                window.location.href = '{{ route('constraint.edit',encrypt($constraints->constraint_id)) }}';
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