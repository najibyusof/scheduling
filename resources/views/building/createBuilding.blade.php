@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Building</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="createBuildingForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        @include('campus.partial.campuslist')
                        @include('zone.partial.zonelist')
                        <div class="col-sm-6 form-group">
                            <label>Building Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Building Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Building Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required=""></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createBuilding"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('building.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('building.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
            var zone = '';
            $.ajax({
                type : 'GET',
                url : '{{ route('zone.campuszone') }}',
                data : {'id':0},
                success : function(data){
                    zone += '<option value="0">Select Department</option>';
                    for (var i=0; i<data.length; i++){
                        zone += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                    }

                    $('#zone').html('');
                    $('#zone').append(zone);
                },
                error : function(){
                    alert('Failed');
                }
            });

            $('.createBuilding').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createBuildingForm")[0]);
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
                            url: '{{ route('building.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('building.view') }}';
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
