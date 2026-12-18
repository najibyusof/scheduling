@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Room</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="createRoomForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    @include('campus.partial.campuslist')
                    @include('building.partial.buildinglist')
                    <div class="col-sm-6 form-group">
                        <label>Level</label><span class="text-red">*</span>
                        <select class="form-control" id="level" name="level" required="required">
                            <option value="" selected>Select Level</option>
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Code</label><span class="text-red">*</span>
                        <input type="text" id="code" name="code" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Description</label>
                        <textarea class="form-control" type="text" name="description" required=""></textarea>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Type</label><span class="text-red">*</span>
                        <select class="form-control" id="room_type" name="room_type" required="required">
                            <option selected>Select Room Type</option>
                            @foreach ($room_types as $room_type)
                            <option value="{{ $room_type->id }}">{{ $room_type->room_type_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Own By</label>
                        <select class="form-control" id="faculty" name="faculty" required="required">
                            <option value="" selected>Select Faculty</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 form-group">
                        <div class="pull-right">
                            <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createRoom"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                            <a href="{{ route('room.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                            <a href="{{ route('room.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        if ($('#campus').val()!='0'){
            getBuilding($('#campus').val(),$('#campus').parent());
        }

        function getBuilding(campusID,div){
            var op = '';

            $.ajax({
                type : 'GET',
                url : '{{ route('building.campusbuilding') }}',
                data : {'id':campusID},
                success : function(data){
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
        }

        $(document).ready(function() {
            $('.datepicker').datepicker({
                autoclose: true,
                format: 'dd/mm/yyyy'
            });

            $('.wrap').wrap('<div id="hide" style="display:none"/>');

            $(document).on('change','.availability', function(){
                var value = $('.availability').val();
                if(value == 'N') {
                    $('#hide').css( 'display', 'block' );
                } else {
                    $('.wrap').find('input:text').val('');
                    $('#hide').css( 'display', 'none' );
                }
            });

            $(document).on('change','#campus', function(){
                getBuilding($(this).val(),$(this).parent());
            });

            $(document).on('change','#building', function(){
                var buildingID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('level.buildinglevel') }}',
                    data : {'id':buildingID},
                    success : function(response){
                        var data = response.data;
                        op += '<option value="0">Select Level</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                        }

                        $('#level').html('');
                        $('#level').append(op);

                        var faculty = response.faculty;
                        var selected = '';
                        if (faculty.length==1){
                            selected = 'selected';
                        }
                        op = '<option value="">Select Faculty</option>';
                        for (var i=0; i<faculty.length; i++){
                            op += '<option value="' + faculty[i].id + '" '+ selected + '>' + faculty[i].code + ' - ' + faculty[i].name + '</option>';
                        }

                        $('#faculty').html('');
                        $('#faculty').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });

                $.ajax({
                    type : 'GET',
                    url : '{{ route('building.zonebuilding') }}',
                    data : {'id':buildingID},
                    success : function(data){
                        $('#zone').val(' - ');
                        if(data.zone) {
                            $('#zone').val(data.zone.code + ' - ' + data.zone.name)
                        }
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $('.createRoom').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createRoomForm")[0]);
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
                            url: '{{ route('room.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('room.view') }}';
                            },
                            error: function(jqXhr, json, errorThrown){
                                var errors = jqXhr.responseJSON;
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
