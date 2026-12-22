@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Campus',
    'subtitle' => 'Update the state, code, name or description for this campus.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Edit existing campus' => 'fa fa-pencil',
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
                    <h3 class="box-title"><i class="fa fa-building"></i> Campus details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the campus directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit campus</span>
            </div>
            <form role="form" id="editCampusForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>State</label><span class="text-red">*</span>
                            <select class="form-control" id="state" name="state" required="required">
                                <option selected>Select Campus State</option>
                                @foreach ($states as $state)
                                <option value="{{$state->id}}" {{$state->id==$campuses->state_id? 'selected':''}}>{{$state->state_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{$campuses->code}}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{$campuses->name}}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required="">{{$campuses->description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editCampus"> Save</button>
                                <a href="{{ route('campus.edit',encrypt($campuses->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('campus.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

            $('.editCampus').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editCampusForm")[0]);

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
                            url: '{{ route('campus.update',encrypt($campuses->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('campus.view') }}';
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
