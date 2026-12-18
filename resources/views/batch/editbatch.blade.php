@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Batch</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editBatchForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Batch Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{$batch->name}}" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Batch Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required=""> {{$batch->description}} </textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editBatch"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('batch.edit',encrypt($batch->id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('batch.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
            $('.editBatch').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editBatchForm")[0]);             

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
                            url: '{{ route('batch.update',encrypt($batch->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('batch.view') }}';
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

@endsection