@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Department',
    'subtitle' => 'Update the campus, code, name or description for this department.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Edit existing department' => 'fa fa-pencil',
    ],
])
@endsection
@section('content')
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-sitemap"></i> Department details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the department directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit department</span>
            </div>
            <form role="form" id="editDepartmentForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label>Campus Name</label><span class="text-red">*</span>
                            <div class="row">
                                @foreach ($campuses as $campus)
                                    <div class="col-md-4" style="margin-bottom: 8px;">
                                        <label style="font-weight: 500; cursor: pointer;">
                                            <input type="checkbox" name="campus[]" value="{{$campus->id}}" style="margin-right: 6px;" {{ $departments->zonecampus->contains('campus_id', $campus->id) ? 'checked' : '' }}>
                                            {{$campus->name}}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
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
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editDepartment"> Save</button>
                                <a href="{{ route('department.edit',encrypt($departments->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('department.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

                var campusCount = $("#editDepartmentForm input[name='campus[]']:checked").length;
                if (campusCount < 1) {
                    toastr.error('Please select at least one campus!', 'Warning!');
                    return;
                }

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