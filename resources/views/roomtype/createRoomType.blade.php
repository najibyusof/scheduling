@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Room Type',
    'subtitle' => 'Add a new room type and optional description.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Required fields marked *' => 'fa fa-asterisk',
    ],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-th-large"></i> Room type details</h3>
                    <p class="hope-card-subtitle">Enter the room type name and description.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New room type</span>
            </div>
            <form role="form" id="createRoomTypeForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Room Type Name<span style="color:red">*</span></label>
                                <input class="form-control" type="text" name="name" required/>
                            </div>
                            <div class="form-group">
                                <label>Room Type Description</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="exit" class="btn btn-primary btn-lg fa fa-save createRoomType"> Save</button>
                                <a href="{{ route('roomtype.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('roomtype.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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


    $('body').on('click','.createRoomType', function(event){
        console.log('asdasdas');
        event.preventDefault();

        var fd = new FormData($("#createRoomTypeForm")[0]);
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
                    url: '{{ route('roomtype.store') }}',
                    data: fd,
                    dataType:'JSON',
                    type:'POST',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        window.location.href = '{{ route('roomtype.view') }}';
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
