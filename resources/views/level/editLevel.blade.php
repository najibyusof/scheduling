@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Level</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editLevelForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Campus Name</label><span class="text-red">*</span>
                            <select class="form-control" id="campus" name="campus" required>
                                <option selected>Select Campus</option>
                                @foreach ($campuses as $campus)
                                <option value="{{ $campus->id }}" {{ optional(optional($level->building)->campus)->id==$campus->id? 'selected':'' }}>{{ $campus->code .' - '. $campus->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Department Name</label><span class="text-red"></span>
                            <select class="form-control" id="zone" name="zone" required>
                                <option selected>Select Zone</option>
                                @foreach ($zones as $zone)
                                <option value="{{ $zone->id }}" {{ optional(optional($level->building)->zone)->id==$zone->id? 'selected':'' }}>{{ $zone->code .' - '. $zone->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Building Name</label><span class="text-red"></span>
                            <select class="form-control" id="building" name="building" required>
                                <option selected>Select Building</option>
                                @foreach ($buildings as $building)
                                <option value="{{ $building->id }}" {{ $level->building_id==$building->id? 'selected':'' }}>{{ $building->code .' - '. $building->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Level Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $level->code }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Level Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $level->name }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required="">{{ $level->name }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editLevel"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('level.edit',encrypt($level->id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('level.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
            $("#campus").prop('disabled', true);
            $("#zone").prop('disabled', true);
            $(document).on('change','#campus', function(){
                var campusID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('zone.campuszone') }}',
                    data : {'id':campusID},
                    success : function(data){
                        console.log(data);
                        op += '<option value="0">Select Zone</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                        }

                        $('#zone').html('');
                        $('#zone').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $(document).on('change','#zone', function(){
                var zoneID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('building.zonebuilding') }}',
                    data : {'id':zoneID},
                    success : function(data){
                        console.log(data);
                        op += '<option value="0">Select Building</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                        }

                        $('#building').html('');
                        $('#building').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $('.editLevel').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editLevelForm")[0]);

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
                            url: '{{ route('level.update',encrypt($level->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('level.view') }}';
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
