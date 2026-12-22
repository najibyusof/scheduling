@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Class',
    'subtitle' => 'Update the class details, groups, rooms and lecturers.',
    'chips' => [
        'Timetable Management' => 'fa fa-calendar-o',
        'Edit existing class' => 'fa fa-pencil',
    ],
])
@endsection
@section('customCssImport')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/adminLTE/plugins/duallistbox/bootstrap-duallistbox.min.css') }}">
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
    <div class="col-md-12 hope-preset-page">
        <form role="form" id="editClassForm">
            <div class="box box-primary hope-preset-card">
                <div class="box-header hope-card-head">
                    <div>
                        <h3 class="box-title"><i class="fa fa-users"></i> Class details</h3>
                        <p class="hope-card-subtitle">Update the information shown in the class directory.</p>
                    </div>
                    <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit class</span>
                </div>
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Course</label><span class="text-red">*</span>
                            <select class="form-control selecttwo" id="subject" name="subject" required="required">
                                <option value="">Select Course</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id}}" {{ $subject->id==$classes->subject_id? 'selected':''}}>{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Study Mode</label><span class="text-red">*</span>
                            <select class="form-control" id="studymode" name="studymode" required="required">
                                <option value="">Select Study Mode</option>
                                @foreach ($modes as $mode)
                                    <option value="{{ $mode->id}}" {{ $classes->study_mode_id==$mode->id? 'selected':'' }}>{{ $mode->study_mode_code}} - {{ $mode->study_mode_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session</label><span class="text-red">*</span>
                            <select id="academicsession" name="academicsession" class="form-control" required="required">
                                <option value="">Select Academic Session</option>
                                @foreach ($academicsessions as $academicsession)
                                    <option value="{{ $academicsession->id }}" {{ $academicsession->id==$classes->academicsession_id? 'selected':''}}>{{ $academicsession->academic_session_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Teaching & Learning Type</label><span class="text-red">*</span>
                            <select class="form-control" id="teachinglearning" name="teachinglearning" required="required">
                                <option value="">Select Teaching & Learning Type</option>
                                @foreach ($teachinglearnings as $teachinglearning)
                                    <option value="{{ $teachinglearning->id}}" {{ $teachinglearning->id==$classes->teaching_learning_id? 'selected':''}}>{{ $teachinglearning->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $classes->classes_code}}"/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $classes->classes_name}}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus</label><span class="text-red">*</span>
                            <select class="form-control" id="campus" name="campus">
                                <option selected value="">Select Campus</option>
                                @foreach($campuses as $campus)
                                    <option value="{{ $campus->id }}" {{$classes->campus_id==$campus->id? 'selected':''}}>{{ $campus->code .' - '. $campus->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Faculty</label>
                            <select class="form-control" id="faculty" name="faculty">
                                <option selected value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" {{$classes->faculty_id==$faculty->id? 'selected':''}}>{{ $faculty->code}} - {{$faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Student Group</label><span class="text-red">*</span>
                            <select class="form-control duallistbox" id="group" name="group[]" required="required" multiple>
                                @foreach ($groups as $group)
                                    @php $gselected=""; @endphp
                                    @foreach ($groupselected as $groupsel)
                                        @if ($group->id==$groupsel->group_id)
                                            @php $gselected="selected"; @endphp
                                        @endif
                                    @endforeach
                                    <option value="{{ $group->id }}" {{$gselected}}>{{ $group->group_name .' - '. $group->capacity }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Capacity</label><span class="text-red">*</span>
                            <input type="text" id="capacity" name="capacity" required="true" class="form-control" value="{{ $classes->capacity}}" maxlength="3" readonly required />
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Frequency</label><span class="text-red">*</span>
                            <input type="text" id="frequency" name="frequency" required="true" class="form-control" value="{{ $classes->frequency}}" readonly required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Description</label>
                            <textarea id="description" name="description" required="true" class="form-control">{{ $classes->classes_description}}</textarea>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Room Suitability</label><br/>
                            <select class="form-control duallistbox" id="suitablerooms" name="suitablerooms[]" required="required" multiple>
                                @foreach ($roomsuitabilities as $roomsuitability)
                                    @php $selected=""; @endphp
                                    @foreach ($roomsuitabilityselected as $roomselected)
                                        @if ($roomsuitability->id==$roomselected->suitabilities_id)
                                            @php $selected="selected"; @endphp
                                        @endif
                                    @endforeach
                                    <option value="{{ $roomsuitability->id }}" {{ $selected }}>{{ $roomsuitability->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Status</label>
                            <label class="hope-status-switch"><input type="checkbox" id="active_status" class="active-status" data-key="{{ encrypt($classes->id) }}" name="active_status" {{ $classes->isActive=="Y"? 'checked':'' }}><span>{{ $classes->isActive=="Y" ? 'Active' : 'Inactive' }}</span></label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hope-preset-section-head">
                <div>
                    <h4><i class="fa fa-user"></i> List of Lecturers</h4>
                    <p>Manage lecturers for this class.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm addLecturer"><i class="fa fa-plus"></i> Add Lecturer</button>
            </div>

            <div class="box box-primary hope-preset-card">
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <table id="lecturerlist" class="table table-striped table-hover hope-preset-table"></table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hope-preset-form-footer">
                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editClass"> Save</button>
                <a href="{{ route('class.edit',encrypt($classes->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                <a href="{{ route('class.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
            </div>
        </form>

            <div class="hope-preset-section-head">
                <div>
                    <h4><i class="fa fa-minus-circle"></i> Constraint Information</h4>
                    <p>This setting saves automatically when changed.</p>
                </div>
            </div>

            <div class="box box-primary hope-preset-card">
                <div class="box-body hope-preset-body">
                    <div class="row" id="divConstraint">
                        <div class="col-md-12">
                            <table class="table table-striped table-hover hope-preset-table">
                                <tr>
                                    <th>Space</th>
                                    <th class="text-center">Time Slot</th>
                                    <th class="text-center">Day</th>
                                    <th class="text-center">Hard Constraint</th>
                                    <th class="text-center">Priority</th>
                                </tr>
                                @foreach($classconstraints as $cc)
                                <tr>
                                    <td>
                                        @if ($cc->status==0)
                                        <button type="button" class="btn bg-maroon addSpace" data-id="{{$cc->id}}" style="margin-top: : 10px; margin-bottom: 10px;">Space</button><br/>
                                        @endif
                                        <ul style="padding:0px">
                                        @php $arr1 = explode(',',$cc->prefer_room); @endphp
                                        @for ($b=0;$b<sizeof($arr1);$b++)
                                            @foreach ($rooms as $room)
                                                @if ($room->id==$arr1[$b])
                                                    <li style="white-space: nowrap;">{{$room->name}}</li>
                                                @endif
                                            @endforeach
                                        @endfor
                                        </ul>
                                    </td>
                                    <td class="text-center">
                                        <select class="input-sm pstart" data-id="{{ $cc->id }}" {{$cc->status==1? 'disabled':''}}>
                                            <option>-</option>
                                            @foreach ($slots as $slot)
                                            <option value="{{$slot->start_time}}" {{$cc->prefer_start_time==$slot->start_time? 'selected':''}}>
                                                {{$slot->start_time}}
                                            </option>
                                            @endforeach
                                        </select> to
                                        <select class="input-sm pend" data-id="{{ $cc->id }}" {{$cc->status==1? 'disabled':''}}>
                                            <option>-</option>
                                            @foreach ($slots as $slot)
                                            <option value="{{$slot->start_time}}" {{$cc->prefer_end_time==$slot->start_time? 'selected':''}}>
                                                {{$slot->start_time}}
                                            </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <!-- DAYS -->
                                        <ul>
                                        @php $arr = explode(',',$cc->prefer_day); @endphp
                                        @foreach ($cdays as $cday)
                                        <li style="white-space: nowrap;">
                                            <input type="checkbox" name="lstDay{{$cc->id}}" {{$cc->status==1? 'disabled':''}} value="{{$cday->id}}" onclick="setDay({{$cc->id}})"
                                            @for ($a=0;$a<sizeof($arr);$a++)
                                                {{$arr[$a]==$cday->id? 'checked':''}}
                                            @endfor>&nbsp;&nbsp;{{$cday->name}}
                                        </li>
                                        @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <ul style="padding:0px">
                                            <li style="white-space: nowrap;">
                                                <input type="checkbox" name="blockslot[]" data-id="{{$cc->id}}" {{$cc->status==1? 'disabled':''}} class="blockslot" {{$cc->block_slot=='Y'? 'checked':''}}>&nbsp;&nbsp;Blocked Slot
                                            </li>
                                            <li style="white-space: nowrap;">
                                                <input type="checkbox" name="sameday[]" data-id="{{$cc->id}}" {{$cc->status==1? 'disabled':''}} class="sameday" {{$cc->same_day=='Y'? 'checked':''}}>&nbsp;&nbsp;Same Day
                                            </li>
                                        </ul>
                                    </td>
                                    <td>
                                        <b>Priority :</b><br/>
                                        <select id="priority" name="priority" class="input-sm spriority" data-id="{{ $cc->id }}" {{$cc->status==1? 'disabled':''}}>
                                            @for ($p=1;$p<21;$p++)
                                            <option value="{{$p}}" {{$cc->priority==$p? 'selected':''}}>{{$p}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

<div id="addMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-user-plus', 'titleId' => 'addMdlHeader', 'title' => 'Add Lecturer', 'subtitle' => 'Assign a lecturer and weekly load for this class.'])
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

<div id="addMdl2" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-search', 'titleId' => 'addMdlHeader', 'title' => 'Search Space', 'subtitle' => 'Choose a preferred room for this class.'])
            <div class="modal-body" id="addMdl_body2">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl2" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
@section('scripts')
<script src="{{ asset('js/select2.js') }}"></script>
<script src="{{ asset('/adminLTE/plugins/duallistbox/jquery.bootstrap-duallistbox.min.js') }}"></script>
<script type="text/javascript">
    var slot = {!! json_encode($slots->toArray(), JSON_HEX_TAG) !!};
    var cday = {!! json_encode($cdays->toArray(), JSON_HEX_TAG) !!};
    var arrRoom = {!! json_encode($rooms->toArray(), JSON_HEX_TAG) !!};
    var cc = {!! json_encode($classconstraints->toArray(), JSON_HEX_TAG) !!};
    console.log(cc);

    var duallistbox = $('.duallistbox').bootstrapDualListbox({
        moveOnSelect: false,
    });
    $('.selecttwo').select2();

    $(document).on('change','#group', function(){
        var capacity = 0;
        $('#group option:selected').each(function(){
            tmp = $(this).text().split(' - ');
            capacity += eval(tmp[1]);
        });
        $("#capacity").val(capacity);
    });

    $('body').on('click','#active_status',function () {
        var status = "";
        if (this.checked) {
            status = "Y";
        } else {
            status = "N";
        }

        var token = '{{ csrf_token() }}';
        var id = $(this).data('key');
        var dataFrm = new FormData();
        dataFrm.append('id',id);
        dataFrm.append('status',status);
        dataFrm.append('_token',token);

        $.ajax({
            type : 'POST',
            url : '{{ route('class.updatestatus') }}',
            processData : false ,
            contentType : false ,
            data : dataFrm,
            success : function(data){
                window.location.href = '{{ route('class.edit',encrypt($classes->id)) }}';
            },
            error: function(jqXhr, json, errorThrown)
            {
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
    });

    $(document).ready(function() {
        if ($("#hidStatus").val()!="-"){
            toastr.success($("#hidStatus").val(), 'Success!');
            $("#hidStatus").val("-");
        }

        //setFrequency($('#subject').val(),$('#studymode').val(),$('#teachinglearning').val());

        $('body').on('click','.addLecturer',function () {
            $.ajax({
                url: '{{ route('class.addlecturer',encrypt($classes->id)) }}',
                type:'GET',
                success: function(data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                    $('.selecttwo').select2();
                },
                error: function(jqXhr, json, errorThrown)
                {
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
        });

        var table = $('#lecturerlist').DataTable({
            "serverSide" : true,
            "responsive" : true,
            "info":   true,
            "ajax": {
                "url": "{{ route('class.listlecturer') }}",
                "data": function ( d ) {
                    d.id = "{{ encrypt($classes->id) }}"
                    d.src = "datatable" ;
                },
                "dataSrc": "data"
            },
            "columns": [
                {
                    "data": "lecturer",
                    "title":"Lecturer Name",
                    "render": function ( data, type, row, meta ) {
                        return data.name + " (" + data.username + ")";
                    }
                },
                {   "data": "startlecturerweek.lecturer_week_name", "title":"Start Week" },
                {   "data": "endlecturerweek.lecturer_week_name", "title":"End Week" },
                {   "data": "weightage",
                    "render" : function (data, type, full) {
                        return data.toString().match(/\d+(\.\d{1,2})?/g)[0];
                    }, "title":"Weightage(%)", "width": "150px",
                },
                {
                    "data": "id",
                    "render": function ( data, type, row, meta ) {
                        return '<button type="button" class="btn btn-default btn-sm editLecturer" data-id='+ data + '">&nbsp; Edit</button>' + "&nbsp" +
                        '<button type="button" class="btn btn-danger btn-sm deleteLecturer"  data-id='+ data + '">&nbsp; Delete</button>' + "&nbsp" ;
                    }, "width": "100px",
                }
            ],
            'ordering' : false,
            "paging":   true,
            "pageLength": 10,
            "info":   false,
            "searching": false,
        });

        $('body').on('click','#submitMdl',function () {
            var dataFrm = new FormData($('#sessionForm')[0]);

            $.ajax({
                type : 'POST',
                url : '{{ route('class.storelecturer') }}',
                processData : false ,
                contentType : false ,
                data : dataFrm,
                success : function(data){
                    toastr.success(data.message, 'Success!');
                    $('#addMdl').modal('hide');
                    table.ajax.reload(null, false);
                },
                error: function(jqXhr, json, errorThrown)
                {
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
        });

        // $('body').on('keypress', '#weightage', function (evt) {
        //     if (evt.which < 48 || evt.which > 57)
        //         evt.preventDefault();
        // });

        $('body').on('click', '.deleteLecturer', function(event){
            event.preventDefault();
            var id = $(this).data("id");

            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: '{{ route('class.deletelecturer') }}',
                        data: {
                            "id": id,
                        },
                        dataType:'JSON',
                        type:'POST',
                        success: function(response) {
                            if (response.success){
                                toastr.success(response.message, 'Success!');
                                table.ajax.reload(null, false);
                            } else {
                                toastr.error(response.message, 'Failed!');
                            }

                        },
                        error: function(response) {
                            toastr.error('Data not deleted. Please contact administrator for further assistance.', 'Error!');
                        }
                    });
                }
            }).catch(function(){
                toastr.error('Data not deleted.', 'Canceled!');
            })
        });

        $('#lecturerlist').on('click', '.editLecturer', function(event){
            event.preventDefault();
            const id = $(this).data("id");
            $.ajax({
                url: '/admin/class/editLecturer/'+id,
                type:'GET',
                success: function(data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                }
            });
        });

        $('body').on('click','.editClass', function(event){
            event.preventDefault();

            var totalRecords = $("#lecturerlist").DataTable().page.info().recordsDisplay;
            if(totalRecords==0){
                toastr.error("Please add at least 1 lecturer", 'Failure!');
                return;
            }

            if ($('#frequency').val()==0){
                toastr.error("Frequency must be more than 0", 'Failure!');
                return;
            }

            var fd = new FormData($("#editClassForm")[0]);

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
                        url: '{{ route('class.update',encrypt($classes->id)) }}',
                        data: fd,
                        dataType:'JSON',
                        type:'POST',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            window.location.href = '{{ route('class.view') }}';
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
                toastr.error('Data not updated.', 'Canceled!');
            })
        });

        $(document).on('change','#subject', function(){
            changeSubject($(this).val(),$('#campus').val(),$('#faculty').val());
        });
        $(document).on('change','#campus', function(){
            changeSubject($('#subject').val(),$(this).val(),$('#faculty').val());
        });
        $(document).on('change','#faculty', function(){
            changeSubject($('#subject').val(),$('#campus').val(),$(this).val());
        });

        $(document).on('change','#studymode', function(){
            if ($("#subject").val()!=""){
                populateActivity($("#subject").val(),$("#studymode").val());
            }
        });

        function changeSubject(subject_id,campus_id,zone_id){
            var op = '';
            $('#group').empty();
            $.ajax({
                type : 'GET',
                url : '{{ route('group.getsubjectgroup') }}',
                data : {
                    'subject':subject_id,
                    'campus':campus_id,
                    'zone':zone_id,
                },
                success : function(data){
                    var op;
                    for (var i=0; i<data.length; i++){
                        op += '<option value="' + data[i].id + '">' + data[i].group_name + ' - ' + data[i].capacity + '</option>';
                    }

                    $('#group').append(op);
                    $('#group').bootstrapDualListbox('refresh',true);
                    // if ($("#studymode").val()!=""){
                    //     populateActivity(subject_id,$("#studymode").val());
                    // }

                },
                error : function(){
                    toastr.error("No student group found for this course", 'Failure!');
                }
            });
        }

        function populateActivity(subjectID,studymodeID){
            $("#teachinglearning").html('');

            $.ajax({
                type : 'GET',
                url : '{{ route('subject.getsubjectactivity') }}',
                data : {'subject':subjectID, 'studymode':studymodeID},
                success : function(data){
                    var op = '<option value="">Select Teaching & Learning Type</option>';
                    for (var i=0; i<data.length; i++){
                        op += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }

                    $('#teachinglearning').append(op);
                },
                error : function(){
                    toastr.error("No activity found for this course", 'Failure!');
                }
            });
        }

        $(document).on('change','#teachinglearning', function(){
            setFrequency($('#subject').val(),$('#studymode').val(),$('#teachinglearning').val());
        });

        function setFrequency(subjectID,studymodeID,activity){
            $('#frequency').val('0');
            $.ajax({
                type : 'GET',
                url : '{{ route('subject.getfrequency') }}',
                data : {'subject':subjectID, 'studymode':studymodeID, 'activity':activity},
                success : function(data){
                    $('#frequency').val(data[0].frequency);
                },
                error : function(){
                    toastr.error("No frequency found for this course", 'Failure!');
                }
            });
        }
    });

    $('body').on('click','.addSpace',function () {
        var id = $(this).data("id");
        $.get('/admin/class/addSpaceModal/' + encodeURI(id),function (data) {
            $('#addMdl_body2').html(data);
            $('#addMdl2').modal('show');
        });
    });

    function populateRoom(room){
        op = '';
        if (room==null){
            return op;
        }
        var arr = room.split(",");

        op = '<ul style="padding:5px">';
        for (var x=0;x<arr.length;x++){
            for (var y=0;y<arrRoom.length;y++){
                if (parseInt(arrRoom[y].id)==parseInt(arr[x])){
                    op += '<li style="white-space: nowrap;">' + arrRoom[y].name + '</li>';
                }
            }
        }
        op += '</ul>';

        return op;
    }

    function populateSlot(id,stime,etime){
        var ptime = '';
        var chk = '';
        if (stime!=null){
            ptime = stime;
        }
        var op = '<select class="form-control input-sm pstart" data-id="' + id + '">';
        op += '<option>-</option>';
        for (var i=0; i<slot.length; i++){
            chk = '';
            if (ptime==slot[i].start_time){
                chk = 'selected';
            }
            op += '<option value="' + slot[i].start_time + '" '+ chk +'>' + slot[i].start_time + '</option>';
        }

        ptime = '';
        if (etime!=null){
            ptime = etime;
        }

        op += '</select> to <select class="form-control input-sm pend" data-id="' + id + '">';
        op += '<option>-</option>';
        for (var i=0; i<slot.length; i++){
            chk = '';
            if (ptime==slot[i].start_time){
                chk = 'selected';
            }
            op += '<option value="' + slot[i].start_time + '" '+ chk +'>' + slot[i].start_time + '</option>';
        }
        op += '</select>';
        return op;
    }

    function populateDay(id,sday){
        var arr='';
        if (sday!=null){
            arr = sday.split(',');
        }
        var op = '<ul>';
        var chk = '';
        for (var i=0; i<cday.length; i++){
            chk = '';
            for (var x=0;x<arr.length;x++){
                if (parseInt(arr[x])===parseInt(cday[i].id)){
                    chk = 'checked';
                }
            }
            op += '<li style="white-space: nowrap;"><input type="checkbox" name="lstDay' + id + '" onclick="setDay(' + id + ')" value="' + cday[i].id + '"  ' + chk + '>&nbsp;&nbsp;' + cday[i].name + '</li>';
        }
        op += '</ul>';
        return op;
    }

    function populateConstraint(id,a,b){
        var op = '<ul style="padding:0px">';
        var chk1 = '';
        var chk2 = '';
        if (a=="Y") { chk1 = 'checked'; }
        if (b=="Y") { chk2 = 'checked'; }
        op += '<li style="white-space: nowrap;"><input type="checkbox" name="blockslot[]" ' + chk1 + ' data-id="' + id + '" class="blockslot">&nbsp;&nbsp;Blocked Slot</li>';
        op += '<li style="white-space: nowrap;"><input type="checkbox" name="sameday[]" ' + chk2 + ' data-id="' + id + '" class="sameday">&nbsp;&nbsp;Same Day</li>';
        op += '</ul>';
        return op;
    }


    $('body').on('click','#submitMdl2',function () {
        var rooms = '';
        $("input:checkbox[name=lstRoom]").each(function(){
            if($(this).prop('checked')){
                rooms = $(this).val();
            }
        });

        var dataFrm = new FormData($('#sessionForm')[0]);
        dataFrm.append('room', rooms);

        $('#addMdl2').modal('hide');
    });

    $('body').on('click','#submitMdl2',function () {
        var rooms = '';
        $("input:checkbox[name=lstRoom]").each(function(){
            if($(this).prop('checked')){
                if (rooms==''){
                    rooms = $(this).val();
                } else {
                    rooms += ',' + $(this).val();
                }
            }
        });

        var dataFrm = new FormData($('#sessionForm')[0]);
        dataFrm.append('classID',{{$classes->id}});
        dataFrm.append('roomlist', rooms);

        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes update it'
        }).then((result) => {
            if (result.value == true) {
                $.ajax({
                    type : 'POST',
                    url : '{{ route('class.preferroom') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        $('#addMdl_body2').html('');
                        $('#addMdl2').modal('hide');
                        populateTable(data,0);
                        toastr.success('Successfully add prefer room', 'Success!');
                    },
                    error: function(jqXhr, json, errorThrown)
                    {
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
            toastr.error('Room not added.', 'Canceled!');
        });
    });

    $(document).on('change','.pstart', function(){
        var id = $(this).data("id");
        $.ajax({
            url: '{{ route('class.preferStart') }}',
            data: {"id": id, "start":$(this).val()},
            dataType:'JSON',
            type:'POST',
            success: function(data) {
                toastr.success('Successfully set prefer start time!', 'Success');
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
    });

    $(document).on('change','.pend', function(){
        var id = $(this).data("id");
        $.ajax({
            url: '{{ route('class.preferEnd') }}',
            data: {"id": id, "end":$(this).val()},
            dataType:'JSON',
            type:'POST',
            success: function(data) {
                toastr.success('Successfully set prefer end time!', 'Success');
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
    });

    function populatePriority(id,priority){
        console.log(id);
        var chk;
        op = '<b>Priority :</b><br/>'
        op += '<select id="priority" name="priority" class="form-control input-sm spriority"  data-id="' + id + '">';
        for (var p=1;p<21;p++){
            chk = '';
            if (p==priority){
                chk = 'selected';
            }
            op += '<option value="' + p + '" ' + chk + '>' + p + '</option>';
        }
        op += '</select>';

        return op;
    }

    $(document).on('change','.spriority', function(){
        var id = $(this).data("id");
        console.log(id);
        $.ajax({
            url: '{{ route('class.setpriority') }}',
            data: {"id": id, "spriority":$(this).val()},
            dataType:'JSON',
            type:'POST',
            success: function(data) {
                toastr.success('Successfully set priority!', 'Success');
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
    });

    function setDay(id){
        var sDay = '';
        $("input:checkbox[name=lstDay" + id + "]").each(function(){
            if($(this).prop('checked')){
                if (sDay==''){
                    sDay += $(this).val();
                } else {
                    sDay += ',' + $(this).val();
                }
            }
        });

        $.ajax({
            url: '{{ route('class.preferDay') }}',
            data: {"id": id, "sday":sDay},
            dataType:'JSON',
            type:'POST',
            success: function(data) {
                toastr.success('Successfully set prefer day!', 'Success');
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

    $(document).on('change','.sameday', function(){
        var id = $(this).data("id");
        var daysame = 'N';
        if($(this).prop('checked')){
            daysame = 'Y';
        }
        $.ajax({
            url: '{{ route('class.sameday') }}',
            data: {"id": id, "sameday":daysame},
            dataType:'JSON',
            type:'POST',
            success: function(data) {
                toastr.success('Successfully overide same day constraint!', 'Success');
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
    });

    $(document).on('change','.blockslot', function(){
        var id = $(this).data("id");
        var bs = 'N';
        if($(this).prop('checked')){
            bs = 'Y';
        }
        $.ajax({
            url: '{{ route('class.blockslot') }}',
            data: {"id": id, "blockslot":bs},
            dataType:'JSON',
            type:'POST',
            success: function(data) {
                toastr.success('Successfully overide block slot constraint!', 'Success');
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
    });

    function populateTable(data, slot){
        console.log(data);
        var status = '';
        var btn = '';
        var disable = '';
        var viewAll = '';
        var reason = '';
        var op = '<div class="col-md-12">';
        op += '<table class="table table-striped">';
        op += '<thead>';
        op += '<tr>';
        op += '<th>Space</th>';
        op += '<th class="text-center">Time Slot</th>';
        op += '<th class="text-center">Day</th>';
        op += '<th>Hard Constraint</th>';
        op += '<th>Priority</th>';
        op += '</thead>';
        op += '<tbody>';

        for (var i=0; i<data.length; i++){
            op += '<td>';
            op += '<button type="button" class="btn bg-maroon addSpace" data-id="' + data[i].id + '" style="margin-top: : 10px; margin-bottom: 10px;">Space</button><br/>';
            op += populateRoom(data[i].prefer_room) + '</td>';
            op += '<td class="text-center">' + populateSlot(data[i].id,data[i].prefer_start_time,data[i].prefer_end_time) + '</td>';
            op += '<td>' + populateDay(data[i].id,data[i].prefer_day) + '</td>';
            op += '<td>' + populateConstraint(data[i].id,data[i].block_slot,data[i].same_day)+'</td>';
            op += '<td>' + populatePriority(data[i].id,data[i].priority) + '</td>';
            op += '</tr>';
        }

        op += '</tbody>';
        op += '</table>';
        op += '</div>';
        $('#divConstraint').html(op);

    }
    </script>

@endsection
