@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Domain</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="createDomainForm">
            	@csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Description</label><span class="text-red">*</span>
                            <input type="text" id="description" name="description" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Parent Domain</label><span class="text-red">*</span>
                            <select class="form-control" id="parent" name="parent">
                                <option value="" selected> Select Domain</option>
                                @foreach($parentDomains as $parentDomain)
                                <option value="{{$parentDomain->id}}"> {{$parentDomain->domain_name}} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <input type="hidden" id="actionAfter" name="actionAfter" value="">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createDomain"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('createdomain') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('viewdomain') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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

            $('.createDomain').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createDomainForm")[0]);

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
                            url: '{{ route('storedomain') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                localStorage.setItem("atcreatedSuccess",response.OperationStatus);
                                window.location.href = '{{ route('viewdomain') }}';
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