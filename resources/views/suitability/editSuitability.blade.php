@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Room Suitability',
    'subtitle' => 'Update the name or description for this room suitability.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Edit existing suitability' => 'fa fa-pencil',
    ],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-check-square-o"></i> Room suitability details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the room suitability directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit suitability</span>
            </div>
            <form role="form" id="editSuitabilityForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Room Suitability Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $suitability->name }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Room Suitability Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required="">{{ $suitability->description }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save editSuitability"> Save</button>
                                <a href="{{ route('suitability.edit', encrypt($suitability->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('suitability.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
            $('.editSuitability').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editSuitabilityForm")[0]);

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
                            url: '{{ route('suitability.update',encrypt($suitability->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('suitability.view') }}';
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