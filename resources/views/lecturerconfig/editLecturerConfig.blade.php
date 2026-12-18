@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Lecturer Configuration</span>
    </h1>
@endsection
@section('customCssImport')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editLecturerConfigForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Lecturer Name</label><span class="text-red">*</span>
                        <input type="type" name="lecturer-display" class="form-control" value="{{$lecturerconfigs->lecturer->name}} ({{$lecturerconfigs->lecturer->username}})" readonly>
                        <input type="hidden" name="lecturer" class="form-control" value="{{$lecturerconfigs->lecturer->name}}">
                    </div>
                    <div class="col-sm-3 form-group">
                        <label>Grade</label></span>
                        <input type="text" name="grade" id="grade" class="form-control" value="{{ $lecturerconfigs->lecturer->grade }}" readonly>
                    </div>
                    <div class="col-sm-3 form-group">
                        <label>Campus</label></span>
                        <input type="text" name="campus" id="campus" class="form-control selecttwo" value="{{ $cmpsfclty['campus'] }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Faculty</label></span>
                        <input type="text" name="faculty" id="faculty" class="form-control" value="{{ $cmpsfclty['faculty'] }}" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Teaching Hour Limit</label><span class="text-red">*</span>
                        <div class="row">
                            <div class="col-sm-2 text-left">Daily :</div>
                            <div class="col-sm-4">
                                <input type="text" name="dailyhour" id="dailyhour" class="form-control" placeholder="Daily Hour" value="{{ $lecturerconfigs->max_hour_day }}">
                            </div>
                            <div class="col-sm-2 text-left">Weekly :</div>
                            <div class="col-sm-4">
                                <input type="text" name="weeklyhour" id="weeklyhour" class="form-control" placeholder="Weekly Hour" value="{{ $lecturerconfigs->max_hour_week }}">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Class Activity</label><span class="text-red">*</span>
                        <div class="row">
                            @foreach ($activities as $activity)
                                <input type="checkbox" name="classactivity[]" style="margin-right: 10px; margin-left: 15px;" value="{{ $activity->id }}" @foreach ($lectureractivities as $lectureractivity) {{ $lectureractivity->class_activity_id==$activity->id? 'checked' : '' }} @endforeach>{{ $activity->name }}
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Lecturer Track
        </h4>

        <div class="box box-success">
            <div class="box-body">
                <div class="row" id="chkTracks">
                @if( count($tracks) == 0)
                    <div class="col-sm-12">
                        <p>
                            No lecturer track assigned to this grade. <br>
                            Please register the new lecturer track for this grade at Pre-settings (Lecturer Track).
                        </p>
                    </div>
                @else
                        @foreach($tracks as $track)
                        <div class="col-sm-3">
                            <input type="radio" name="lecturertracks[]" style="margin-right: 10px; margin-left: 15px;" value="{{ $track->id }}"
                            {{ in_array($track->id, $configtracks)? 'checked':'' }}>{{ $track->lecturer_track_code .' - '. $track->lecturer_track_name }}
                        </div>
                        @endforeach
                @endif
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Block Slot Time
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addBlockSlot"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Block Slot</button>
            </span>
        </h4>

        <div class="box box-success">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="result" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th class="text-center">All Day</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12 form-group">
                        <input type="checkbox" name="chkbacktoback" style="margin-right: 10px; cursor: pointer;" {{ $lecturerconfigs->backtoback=='Y'? 'checked':'' }}>&nbsp; <label>Can have back to back classes ? </label>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-book" style="margin-right: 10px; margin-left: 10px;"></i>Course List
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addSubject"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Course</button>
            </span>
        </h4>

        <div class="box box-danger">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="result2" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Class Activity</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-bookmark" style="margin-right: 10px; margin-left: 10px;"></i>Request to have specific room
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addRoom"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Room</button>
            </span>
        </h4>

        <div class="box box-warning">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="result1" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Room</th>
                                    <th>Reason</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-calendar" style="margin-right: 10px; margin-left: 10px;"></i>Lecturer Timetable
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm exportTimetable"><i class="fa fa-plus" style="margin-right: 10px;"></i>Export to PDF</button>
            </span>
        </h4>

        <div class="box box-warning">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save editLecturerConfig"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('lecturerconfig.edit',encrypt($lecturerconfigs->lecturer_configs_id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('lecturerconfig.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div id="addMdl" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader">Choose Room</h4>
            </div>
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info btn-lg fa fa-save">&nbsp; Save</button>
                <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
            </div>
        </div>
    </div>
</div>

<div id="addMdl1" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader1">Choose Course</h4>
            </div>
            <div class="modal-body" id="addMdl_body1">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl1" class="btn btn-info btn-lg fa fa-save">&nbsp; Save</button>
                <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
            </div>
        </div>
    </div>
</div>

<div id="addMdl2" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader1">Choose Block Slot Time</h4>
            </div>
            <div class="modal-body" id="addMdl_body2">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl2" class="btn btn-info btn-lg fa fa-save">&nbsp; Save</button>
                <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
            </div>
        </div>
    </div>
</div>

<div id="addMdl3" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader3">Edit Block Slot</h4>
            </div>
            <div class="modal-body" id="addMdl_body3">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl3" class="btn btn-info btn-lg fa fa-save">&nbsp; Save</button>
                <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
            </div>
        </div>
    </div>
</div>

@include('adminLTE.partial.delModal')
@endif
@endsection
@section('scripts')
    <script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.full.min.js"></script>

    <script type="text/javascript">
        var arrEvent = {!! json_encode($datas) !!};

        $('#calendar').fullCalendar({
            defaultView: 'agendaWeek',
            header: {
              left: 'month,agendaWeek,agendaDay custom1',
              center: 'title',
              right: 'custom2 prevYear,prev,next,nextYear'
            },
            events: arrEvent,

            eventRender: function(eventObj, $el) {
              $el.popover({
                html:true,
                title: eventObj.title,
                content: eventObj.description,
                trigger: 'hover',
                placement: 'top',
                container: 'body'
              });
            },
        });

        $(document).ready(function() {

            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            $('body').on('click','.addRoom',function () {
                var id = "{{ $lecturerconfigs->lecturer_configs_id }}" ;
                $.get('/admin/lecturerconfig/searchRoomModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                });
            });

            $('body').on('click','.addSubject',function () {
                var id = "{{ $lecturerconfigs->lecturer_configs_id }}" ;
                $.get('/admin/lecturerconfig/searchSubjectModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body1').html(data);
                    $('#addMdl1').modal('show');
                    $('#subject').select2({dropdownParent: $('#addMdl_body1')});
                });
            });

            $('body').on('click','.addBlockSlot',function () {
                var id = "{{ $lecturerconfigs->lecturer_configs_id }}" ;
                $.get('/admin/lecturerconfig/searchBlockSlotModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body2').html(data);
                    $('#addMdl2').modal('show');
                });
            });

            $('body').on('click','#submitMdl2',function () {
                var dataFrm = new FormData($('#sessionForm1')[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('lecturerconfig.storeBlockSlot') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#addMdl2').modal('hide');
                                $('#result').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
                                $('#addMdl2').modal('hide');
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value)
                                {
                                    setTimeout(function() {
                                        toastr.options = {
                                        closeButton: true,
                                        progressBar: true,
                                        showMethod: 'slideDown',
                                        positionClass : 'toast-top-right',
                                        timeOut: 4000
                                        };
                                    toastr.error(value);
                                    }, 100);
                                });
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Block slot not added.', 'Canceled!');
                });
            });

            $('body').on('click','#submitMdl',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('lecturerconfig.storeRoom') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#addMdl').modal('hide');
                                $('#result1').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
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
                    toastr.error('Lecturer not added.', 'Canceled!');
                });
            });

            $('#result').on('click','.editBlockSlot',function () {
                var id = $(this).data("id");
                $.get('/admin/lecturerconfig/editBlockSlot/' + encodeURI(id),function (data) {
                    $('#addMdl_body3').html(data);
                    $('#addMdl3').modal('show');
                });
            });

            $('body').on('click','#submitMdl1',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('lecturerconfig.storeSubject') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#addMdl1').modal('hide');
                                $('#result2').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
                                $('#addMdl1').modal('hide');
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value)
                                {
                                    setTimeout(function() {
                                        toastr.options = {
                                        closeButton: true,
                                        progressBar: true,
                                        showMethod: 'slideDown',
                                        positionClass : 'toast-top-right',
                                        timeOut: 4000
                                        };
                                    toastr.error(value);
                                    }, 100);
                                });
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Lecturer not added.', 'Canceled!');
                });
            });

            $('body').on('click','#submitMdl3',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('lecturerconfig.updateBlockSlot') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#addMdl3').modal('hide');
                                $('#result').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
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
                    toastr.error('Lecturer not added.', 'Canceled!');
                });
            });


            $('.editLecturerConfig').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editLecturerConfigForm")[0]);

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
                            url: '{{ route('lecturerconfig.update',encrypt($lecturerconfigs->lecturer_configs_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('lecturerconfig.view') }}';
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

            var table = $('#result').DataTable( {
                "processing" : true,
                "serverSide" : true,
                "responsive" : true ,
                "ajax": {
                    "url": "{{ route('lecturerconfig.viewBlockSlot') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($lecturerconfigs->lecturer_configs_id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": function(response){
                        console.log(response);
                        return response.data;
                    }
                },
                "columns": [
                    {   "data": "tday.name" },
                    {   "data": "start_time",
                        "render": function ( data, type, row, meta ) {
                            if (data==null){
                                return "-";
                            } else {
                                return data;
                            }
                        }
                    },
                    {   "data": "end_time",
                        "render": function ( data, type, row, meta ) {
                            if (data==null){
                                return "-";
                            } else {
                                return data;
                            }
                        }
                    },
                    {   "data": "allday",
                        "class": "text-center",
                        "render": function ( data, type, row, meta ) {
                            if (data=="Y"){
                                return "YES";
                            } else {
                                return "NO";
                            }
                        }
                    },
                    {   "data": "lecturer_block_slots_id",
                        "class": "text-right",
                        "render": function ( data, type, row, meta ) {
                            return '<button type="button" class="btn btn-default btn-sm editBlockSlot" data-id="' + data + '">Edit</button>&nbsp;<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/lecturerconfig/deleteBlockSlot/' + data + '">Delete</button>' + "&nbsp" ;
                        }
                    }
                ],
                'ordering' : false,
                "paging":   false,
                "info":   false,
                "searching": false,
            });

            var table1 = $('#result1').DataTable( {
                "processing" : true,
                "serverSide" : true,
                "responsive" : true ,
                "ajax": {
                    "url": "{{ route('lecturerconfig.viewRoom') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($lecturerconfigs->lecturer_configs_id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {   "data": "room.name", 
                        "render": function ( data, type, row, meta ) {
                            return  row['room']['code'] + ' - ' + row['room']['name'];
                        }
                    },
                    {   "data": "reason" },
                    {
                        "data": "id",
                        "class": "text-right",
                        "render": function ( data, type, row, meta ) {
                            return '<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/lecturerconfig/deleteRoom/' + data + '">&nbsp; Delete</button>' + "&nbsp" ;
                        }
                    }
                ],
                'ordering' : false,
                "paging":   false,
                "info":   false,
                "searching": false,
            });

            var table2 = $('#result2').DataTable( {
                "processing" : true,
                "serverSide" : true,
                "responsive" : true ,
                "ajax": {
                    "url": "{{ route('lecturerconfig.viewSubject') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($lecturerconfigs->lecturer_id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {   "data": "subject.subject_name",
                        "render": function ( data, type, row, meta ) {
                            return row.subject.subject_code + ' - ' + row.subject.subject_name;
                        }
                    },
                    {   "data": "teachinglearning.name" },
                    {
                        "data": "id",
                        "class": "text-right",
                        "render": function ( data, type, row, meta ) {
                            return '<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/lecturerconfig/deleteSubject/' + data + '">&nbsp; Delete</button>' + "&nbsp" ;
                        }
                    }
                ],
                'ordering' : false,
                "paging":   false,
                "info":   false,
                "searching": false,
            });
        });
    </script>

@endsection
