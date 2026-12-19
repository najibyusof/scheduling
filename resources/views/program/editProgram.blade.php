@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Program</span></h1>
    <p class="hope-page-subtitle">Update the faculty, name or description for this program.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-sitemap"></i>Pre-settings</span>
        <span><i class="fa fa-pencil"></i>Edit existing program</span>
    </div>
</div>
@endsection
@section('customCssImport')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-sitemap"></i> Program details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the program directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit program</span>
            </div>
            <form role="form" id="editProgramForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Faculty</label>
                            <select class="form-control selecttwo" id="faculty" name="faculty">
                                <option selected value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}" {{$program->faculty_id==$faculty->id? 'selected':''}}>{{ $faculty->code .' - '. $faculty->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 form-group">
                            <label>Program Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{$program->program_code}}" readonly required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Program Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{$program->program_name}}" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Program Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required="">{{$program->program_description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editProgram"> Save</button>
                                <a href="{{ route('program.edit',encrypt($program->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('program.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
<script src="{{ asset('js/select2.js') }}"></script>
    
    <script type="text/javascript">
        $(document).ready(function() {  

            $('.selecttwo').select2();

            $('.editProgram').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editProgramForm")[0]);             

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
                            url: '{{ route('program.update',encrypt($program->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('program.view') }}';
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