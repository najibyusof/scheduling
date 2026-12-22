@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Examination Timetable</span>
    </h1>
@endsection
@section('content')
@php
    $formatPreferRoom = function ($value) use ($roomNames) {
        if ($value === null || trim((string) $value) === '') {
            return '';
        }
        $names = array();
        foreach (explode(',', (string) $value) as $roomId) {
            $roomId = trim($roomId);
            if ($roomId === '') {
                continue;
            }
            $names[] = $roomNames[$roomId] ?? $roomId;
        }
        return implode(', ', $names);
    };
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="editExamTimetableForm">
        	@csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" value="{{$exam->name}}" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Description</label><span class="text-red">*</span>
                        <textarea id="description" name="description" required="true" class="form-control">{{$exam->description}}</textarea>
                    </div>
                </div>                    
            </div>    		
        </div>

        <div class="box box-warning">
            <div class="box-body">
                <h4 style="background-color:#f7f7f7; font-size: 18px; padding: 7px 10px; margin-top: 0;">
                    TIMETABLE DETAILS                        
                </h4>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Program</label><span class="text-red">*</span>
                        <select class="form-control" id="program" name="program">
                            <option>Select Program</option>
                            @foreach($programs as $program)
                            <option value="{{$program->id}}" {{$exam->program_id==$program->id? 'selected':''}}>{{$program->program_code}} -  {{$program->program_name}} </option>
                            @endforeach
                        </select>   
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Calendar</label><span class="text-red">*</span>
                        <select class="form-control" id="academic" name="academic">
                            <option>Select Academic Calendar</option>
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Start Date</label><span class="text-red">*</span>
                        <input class="form-control datepicker" type="text" id="start_date" name="start_date" value="{{$exam->start_date->format('d/m/Y')}}" placeholder="dd/mm/yyyy" autocomplete="off" required />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Date</label><span class="text-red">*</span>
                        <input class="form-control datepicker" type="text" id="end_date" name="end_date" value="{{$exam->end_date->format('d/m/Y')}}" placeholder="dd/mm/yyyy" autocomplete="off" required />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus</label><span class="text-red">*</span>
                        <select class="form-control" id="campus" name="campus" required>
                            <option selected>Select Campus</option>
                            @foreach ($campus as $campus)
                            <option value="{{$campus->id}}" {{$exam->campus_id==$campus->id? 'selected':''}}>{{$campus->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Time Slot</label><span class="text-red">*</span>
                        <select class="form-control" id="timeslot" name="timeslot" required>
                            <option value="" selected> Select Time Slot</option>
                            @foreach ($timeslots as $timeslot)
                            <option value="{{$timeslot->id}}"  {{$exam->exam_time_slot_id==$timeslot->id? 'selected':''}}> {{$timeslot->name}} </option>
                            @endforeach
                        </select>   
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Maximum Back to Back</label><span class="text-red">*</span>
                        <select class="form-control" id="backtoback" name="backtoback" required>
                            <option value="" selected> Select Back to Back</option>
                            @for ($b=1;$b<11;$b++)
                            <option value="{{$b}}"> {{$b}} </option>
                            @endfor
                        </select>   
                    </div>
                </div>
                <div class="row" id="devCourse">
                </div>
            </div>
        </div>

        <div class="box box-success">
            <div class="box-body">
                <h4 style="background-color:#f7f7f7; font-size: 18px; padding: 7px 10px; margin-top: 0;">
                    CONSTRAINT DETAILS
                    <span class="pull-right">
                        <div style="font-size: 13px !important;">
                            <input type="checkbox" id="chkUnslot" name="chkUnslot" style="margin-right: 10px; cursor: pointer;">View Unsloted Exam Paper
                        </div>
                    </span>                        
                </h4>
                <div class="row" id="divConstraint">
                    <div class="col-md-12">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Exam Paper Details</th>
                                    <th class="text-center">Start Time</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Priority</th>
                                    <th class="text-center">Venue</th>
                                    <th class="text-center">Invigilator</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($examcourses as $examcourse)
                                <tr>
                                    <td>
                                        <b>Subject :</b> {{$examcourse->subject_code}} - {{$examcourse->subject_name}} <br/>
                                        <b>Paper Code :</b> {{$examcourse->paper_code}} <br/>
                                        <b>Paper Name :</b> {{$examcourse->paper_name}} <br/>
                                        <b>Duration :</b> {{$examcourse->duration}} minutes<br/>
                                    </td>
                                    <td class="text-center">
                                        <select class="form-control input-sm pSlot" data-id="{{ $examcourse->examination_course_id }}" {{$examcourse->status==0? '':'disabled'}}>
                                            <option>-</option>
                                            @foreach ($slots as $slot)
                                                <option value="{{$slot->start_time}}" {{$examcourse->prefer_start_time==$slot->start_time? 'selected':''}}>{{$slot->start_time}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <input class="form-control datepickerConstraint" type="text" data-id="{{ $examcourse->examination_course_id }}" value="{{$examcourse->prefer_date==null? '':\Carbon\Carbon::parse($examcourse->prefer_date)->format('d/m/Y')}}"  {{$examcourse->status==0? '':'disabled'}} />
                                    </td>
                                    <td class="text-center">
                                        <select id="priority" name="priority" class="form-control input-sm sPriority" data-id="{{ $examcourse->examination_course_id }}" {{$examcourse->status==1? 'disabled':''}}>
                                            {{$examcourse->priority==999? $priority=20:$priority=$examcourse->priority}}
                                            @for ($p=1;$p<21;$p++)
                                            <option value="{{$p}}" {{$priority==$p? 'selected':''}}>{{$p}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        @if ($examcourse->status==0)
                                            -
                                        @else
                                            {{ $formatPreferRoom($examcourse->prefer_room) }}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($examcourse->status==0)
                                            -
                                        @else
                                            {{$examcourse->invigilator}}
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        {{$examcourse->status==0? 'Unsloted':'Sloted'}}
                                    </td>                                    
                                    <td class="text-right">
                                        @if ($examcourse->status==0)
                                        <button type="button" class="btn btn-danger btn-sm removePaper" data-id="{{ $examcourse->examination_course_id }}" style="margin-bottom: 5px">Remove</button>
                                        @else
                                        <button type="button" class="btn btn-warning btn-sm setVenue" data-id="{{ $examcourse->examination_course_id }}" style="margin-bottom: 5px">Set Venue</button>&nbsp;<button type="button" class="btn btn-info btn-sm setInvigilator" data-id="{{ $examcourse->examination_course_id }}" style="margin-bottom: 5px">Set Invigilator</button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save editExamTimetable"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('examinationschedule.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('examinationschedule.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>

<div id="addMdl" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader">Search Space</h4>
            </div>
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                <h4 class="modal-title" id="addMdlHeader">Search invigilator</h4>
            </div>
            <div class="modal-body" id="addMdl_body2">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl2" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

@endsection
@section('scripts')
    <script type="text/javascript">
        var slots = {!! json_encode($slots->toArray(), JSON_HEX_TAG) !!};
        var arrCourse = {!! json_encode($examcourses->toArray(), JSON_HEX_TAG) !!};
        var roomNames = {!! json_encode($roomNames, JSON_HEX_TAG) !!};

        function formatPreferRoom(value) {
            if (value === null || value === undefined) {
                return '';
            }
            return String(value).split(',').map(function (roomId) {
                return roomId.trim();
            }).filter(function (roomId) {
                return roomId !== '';
            }).map(function (roomId) {
                return roomNames[roomId] !== undefined ? roomNames[roomId] : roomId;
            }).join(', ');
        }

        var academicRange = { start: null, end: null };
        var dateWarningOpen = false;

        function parseDateValue(pDate){
            if (pDate === null || pDate === undefined || pDate === '') {
                return null;
            }
            var value = String(pDate);
            var dmy = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
            if (dmy) {
                return new Date(parseInt(dmy[3], 10), parseInt(dmy[2], 10) - 1, parseInt(dmy[1], 10));
            }
            var ymd = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (ymd) {
                return new Date(parseInt(ymd[1], 10), parseInt(ymd[2], 10) - 1, parseInt(ymd[3], 10));
            }
            var parsed = new Date(value);
            return isNaN(parsed.getTime()) ? null : new Date(parsed.getFullYear(), parsed.getMonth(), parsed.getDate());
        }

        function formatDisplayDate(pDate){
            if (!pDate) {
                return '';
            }
            var day = ('0' + pDate.getDate()).slice(-2);
            var month = ('0' + (pDate.getMonth() + 1)).slice(-2);
            return day + '/' + month + '/' + pDate.getFullYear();
        }

        function setAcademicRange(pStart, pEnd){
            academicRange.start = parseDateValue(pStart);
            academicRange.end = parseDateValue(pEnd);
        }

        function isWithinAcademicSession(pDate){
            var selected = parseDateValue(pDate);
            if (!selected || !academicRange.start || !academicRange.end) {
                return false;
            }
            return selected.getTime() >= academicRange.start.getTime() && selected.getTime() <= academicRange.end.getTime();
        }

        var dateOrderOpen = false;

        function isEndBeforeStart(){
            var start = parseDateValue($('#start_date').val());
            var end = parseDateValue($('#end_date').val());
            return !!(start && end && end.getTime() < start.getTime());
        }

        function validateDateOrder(input){
            if (dateOrderOpen || !isEndBeforeStart()) {
                return false;
            }
            dateOrderOpen = true;
            $('#end_date').val('');
            swal({
                title: 'Invalid date range',
                text: 'End date cannot be less than start date. Please choose a new end date.',
                type: 'error',
                confirmButtonText: 'OK'
            }).then(function(){
                dateOrderOpen = false;
                $('#end_date').datepicker('show');
            }).catch(function(){
                dateOrderOpen = false;
                $('#end_date').datepicker('show');
            });
            return true;
        }

        function warnIfWithinAcademicSession(input){
            var $input = $(input);
            if (dateWarningOpen || !isWithinAcademicSession($input.val())) {
                return;
            }
            dateWarningOpen = true;
            var rangeText = formatDisplayDate(academicRange.start) + ' - ' + formatDisplayDate(academicRange.end);
            swal({
                title: 'Date within academic session',
                text: 'The date selected is within the academic session (' + rangeText + '). Do you want to proceed with the selected date?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Proceed with selected date',
                cancelButtonText: 'Cancel and choose new date'
            }).then(function(result){
                dateWarningOpen = false;
                if (result.value == true) {
                    return;
                }
                $input.val('');
                $input.datepicker('show');
                toastr.info('Choose a new date.', 'Canceled!');
            }).catch(function(){
                dateWarningOpen = false;
                $input.val('');
                $input.datepicker('show');
                toastr.info('Choose a new date.', 'Canceled!');
            });
        }

        $('#start_date, #end_date').datepicker({
            autoclose: true,
            format: 'dd/mm/yyyy',
            todayHighlight: true
        });

        $('#start_date, #end_date').on('changeDate', function(){
            if (validateDateOrder(this)) {
                return;
            }
            warnIfWithinAcademicSession(this);
        });

        $(document).on('change', '#start_date, #end_date', function(){
            if (validateDateOrder(this)) {
                return;
            }
            warnIfWithinAcademicSession(this);
        });

        $('.datepickerConstraint').datepicker({
          autoclose: true,
          format: 'dd/mm/yyyy',
          startDate : "{{$exam->start_date->format('d/m/Y')}}",
          endDate : "{{$exam->end_date->format('d/m/Y')}}"
        });

        $(document).on('click','.addAllSubject', function(){
            $("input:checkbox[name=lstSubject]").each(function(){
                if(!$(this).prop('checked')){
                    $(this).prop('checked',true);
                    addPaper(this);                        
                } 
            });
        });

        $(document).on('click','.delAllSubject', function(){
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove all!'
            }).then((result) => {
                if (result.value == true) {
                    $("input:checkbox[name=lstSubject]").each(function(){
                        if($(this).prop('checked')){
                            $(this).prop('checked',false);
                            addPaper(this);                        
                        }
                    });
                    toastr.success('Successfully remove all paper!.', 'Success!');
                }
            }).catch(function(){
                toastr.error('Paper not removed.', 'Canceled!');
            });
        });

        $('.editExamTimetable').click(function(event){
            event.preventDefault();
            if (isEndBeforeStart()) {
                toastr.error('End date cannot be less than start date.', 'Failure!');
                return;
            }
            var fd = new FormData($("#editExamTimetableForm")[0]);
            $("input:checkbox[name=lstSubject]").each(function(){
                if($(this).prop('checked')){
                    fd.append('lstSubject[]', $(this).val());
                }
            });

            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: '{{ route('examinationschedule.update',encrypt($exam->examinations_id)) }}',
                        data: fd,
                        dataType:'JSON',
                        type:'POST',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            window.location.href = '{{ route('examinationschedule.view') }}';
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
            });
        });

        $(document).on('change','.pSlot', function(){
            var id = $(this).data("id");
            changeSlot($(this).val(),id);
        });

        function changeSlot(x,id){
            $.ajax({
                url: '{{ route('examinationschedule.changeSlot') }}',
                data: {"id": id, "start_time":x},
                dataType:'JSON',
                type:'POST',
                success: function(data) {                            
                    toastr.success('Successfully change paper slot!', 'Success');
                    populatePaper(data);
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

        $(document).on('change','.sPriority', function(){
            var id = $(this).data("id");
            changePriority($(this).val(),id);
        });

        function changePriority(x,id){
            $.ajax({
                url: '{{ route('examinationschedule.changePriority') }}',
                data: {"id": id, "priority":x},
                dataType:'JSON',
                type:'POST',
                success: function(data) {                            
                    toastr.success('Successfully change paper priority!', 'Success');
                    populatePaper(data);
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

        $(document).on('change','.datepickerConstraint', function(){
            var id = $(this).data("id");
            changeDate($(this).val(),id);
        });

        function changeDate(x,id){
            $.ajax({
                url: '{{ route('examinationschedule.changeDate') }}',
                data: {"id": id, "preferDate":x},
                dataType:'JSON',
                type:'POST',
                success: function(data) {                            
                    toastr.success('Successfully change paper prefer date!', 'Success');
                    populatePaper(data);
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
        
        $('body').on('click','.setVenue', function(){
            var id = $(this).data("id");
            $.get('/admin/examinationschedule/addSpaceModal/' + encodeURI(id),function (data) {
                $('#addMdl_body').html(data);
                $('#addMdl').modal('show');
            });
        });

        $('body').on('click','.setInvigilator', function(){
            var id = $(this).data("id");
            $.get('/admin/examinationschedule/addInvigilatorModal/' + encodeURI(id),function (data) {
                $('#addMdl_body2').html(data);
               $('#addMdl2').modal('show');
            });
        });

        $('body').on('click','#submitMdl',function () {
            var rooms = '';
            $("#addMdl input:checkbox[name=lstRoom]").each(function(){
                if($(this).prop('checked')){
                    if (rooms == '') {
                        rooms = $(this).val();
                    } else {
                        rooms += ',' + $(this).val();
                    }
                }
            });
            
            var dataFrm = new FormData($('#sessionForm')[0]);
            dataFrm.append('roomlist', rooms);

            console.log(dataFrm);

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
                        url : '{{ route('examinationschedule.updateVenue') }}',
                        processData : false ,
                        contentType : false ,
                        data : dataFrm,
                        success : function(data){
                            $('#addMdl_body').html('');
                            $('#addMdl').modal('hide');
                            populatePaper(data);
                            toastr.success('Successfully set venue', 'Success!');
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
                toastr.error('Venue not set.', 'Cancelled!');
            });
        });

        $('body').on('click','#submitMdl2',function () {
            var lecs = '';
            $("input:checkbox[name=lstLecturer]").each(function(){
                if($(this).prop('checked')){
                    if (lecs==''){
                        lecs = $(this).val();
                    } else {
                        lecs += ',' + $(this).val();
                    }
                }
            });

            var dataFrm = new FormData($('#sessionForm')[0]);
            dataFrm.append('invigilator', lecs);

            console.log(dataFrm);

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
                        url : '{{ route('examinationschedule.updateInvigilator') }}',
                        processData : false ,
                        contentType : false ,
                        data : dataFrm,
                        success : function(data){
                            $('#addMdl_body2').html('');
                            $('#addMdl2').modal('hide');
                            populatePaper(data);
                            toastr.success('Successfully set invigilator', 'Success!');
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
                toastr.error('Venue not set.', 'Cancelled!');
            });
        });

        $(document).on('click','.removePaper', function(){
            var id = $(this).data("id");
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: '{{ route('examinationschedule.removePaper') }}',
                        data: {"id": id},
                        dataType:'JSON',
                        type:'POST',
                        success: function(data) {                            
                            toastr.success('Successfully remove paper!', 'Success');
                            populatePaper(data);
                            populateSubject($("#program").val());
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
                toastr.error('Paper not removed.', 'Canceled!');
            });
        });

        function addPaper(obj){
            var subjectID = $(obj).val();
            var status = 1;
            
            if ($(obj).prop('checked')){
                status = 1;
            }else{
                status = 0;
            }

            param = {'status':status,'subject':subjectID, 'examinations':'{{$exam->examinations_id}}'};

            
            $.ajax({
                url: '{{ route('examinationschedule.storePaper') }}',
                data: param,
                type:'GET',
                success: function(data) {                    
                    populatePaper(data);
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

        function populatePaper(data){
            var status = 'Unsloted';
            var op = '<div class="col-md-12"><table class="table table-striped">';
            op += '<thead><tr>';
            op += '<th>Exam Paper Details</th><th class="text-center">Start Time</th>';
            op += '<th class="text-center">Date</th><th class="text-center">Priority</th><th class="text-center">Venue</th><th class="text-center">Invigilator</th><th class="text-center">Status</th>';
            op += '<th class="text-right">Action</th></thead><tbody>';

            for (var i=0; i<data.length; i++){
                if (parseInt(data[i].status)==0){
                    status = 'Unsloted';
                } else {
                    status = 'Sloted';
                }

                op += '<tr><td><b>Subject :</b> ' +  data[i].subject_code + ' - ' +  data[i].subject_name + '<br/>';
                op += '<b>Paper Code :</b> ' +  data[i].paper_code + '<br/>';
                op += '<b>Paper Name :</b> ' +  data[i].paper_name + '<br/>';
                op += '<b>Duration :</b>' +  data[i].duration + ' minutes<br/></td>';
                op += '<td class="text-center">';
                op += populateSlot(data[i].examination_course_id, data[i].prefer_start_time) + '</td>';
                op += '<td class="text-center">';
                op += '<input class="form-control datepickerConstraint" type="text" data-id="' +  data[i].examination_course_id + '" value="' + properDateDisplay(data[i].prefer_date) + '" />';
                op += '</td><td class="text-center">' + populatePriority(data[i].examination_course_id, data[i].priority) + '</td>';
                if (data[i].status==0) {
                    op += '<td class="text-center">-</td>';
                } else {
                    var venue = formatPreferRoom(data[i].prefer_room);
                    if (venue === ''){
                        op += '<td class="text-center">&nbsp;</td>';
                    } else {
                        op += '<td class="text-center">' + $('<div>').text(venue).html() + '</td>';
                    }
                }
                if (data[i].status==0) {
                    op += '<td class="text-center">-</td>';
                } else {
                    if (data[i].invigilator==null){
                        op += '<td class="text-center">&nbsp;</td>';
                    } else {
                        op += '<td class="text-center">' + data[i].invigilator + '</td>';
                    }
                }
                op += '<td class="text-center">' + status + '</td>';
                op += '<td class="text-right">';
                if (data[i].status==0){
                    op += '<button type="button" class="btn btn-danger btn-sm removePaper"'; 
                    op += 'data-id="' +  data[i].examination_course_id + '" style="margin-bottom: 5px">Remove</button>';
                } else {
                    op += '<button type="button" class="btn btn-warning btn-sm setVenue" data-id="' +  data[i].examination_course_id + '" style="margin-bottom: 5px">Set Venue</button>&nbsp;<button type="button" class="btn btn-info btn-sm setInvigilator" data-id="' +  data[i].examination_course_id + '" style="margin-bottom: 5px">Set Invigilator</button>';
                }
                op += '</td></tr>';
            }

            op += '</tbody></table></div>';
            $('#divConstraint').html('');
            $('#divConstraint').append(op);

            $('.datepickerConstraint').datepicker({
              autoclose: true,
              format: 'dd/mm/yyyy',
              startDate : "{{$exam->start_date->format('d/m/Y')}}",
              endDate : "{{$exam->end_date->format('d/m/Y')}}"
            });
        }

        function populatePriority(id,spriority){
            var sel = '';
            var op = '<select class="form-control input-sm sPriority" data-id="' +  id + '">';
            for (var i=1; i<21; i++){
                if (parseInt(i)==parseInt(spriority)){
                    sel = 'selected';
                } else {
                    if (parseInt(i)===20 && parseInt(spriority)===999){
                        sel = 'selected';
                    } else {
                        sel = '';
                    }
                }
                op += '<option value="' + i + '" ' + sel + '>' + i + '</option>';
            }
            op += '</select>';
            return op;
        }

        function populateSlot(id,startTime){
            var slot = '';
            var op = '<select class="form-control input-sm pSlot" data-id="' +  id + '">';
            op += '<option>-</option>';
            for (var i=0; i<slots.length; i++){
                if (slots[i].start_time==startTime){
                    slot = 'selected';
                } else {
                    slot = '';
                }
                op += '<option value="' + slots[i].start_time + '" ' + slot + '>' + slots[i].start_time + '</option>';
            }
            op += '</select>';
            return op;
        }

        function properDateDisplay(pDate){
            if (pDate==null || pDate==='') {
                return "";
            }

            var value = String(pDate);
            var plain = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (plain) {
                return plain[3] + '/' + plain[2] + '/' + plain[1];
            }

            var parsed = new Date(value);
            if (!isNaN(parsed.getTime())) {
                var day = ('0' + parsed.getDate()).slice(-2);
                var month = ('0' + (parsed.getMonth() + 1)).slice(-2);
                return day + '/' + month + '/' + parsed.getFullYear();
            }

            var leading = value.match(/^(\d{4})-(\d{2})-(\d{2})/);
            if (leading) {
                return leading[3] + '/' + leading[2] + '/' + leading[1];
            }

            return value;
        }

        function properDateDisplay2(pDate){
            return properDateDisplay(pDate);
        }

        $(document).on('change','#program', function(){
            changeProgram($(this).val());
        });

        changeProgram('{{$exam->program_id}}','{{$exam->academic_calendar_activity_id}}');

        function changeProgram(programID,activityID){
            var op = '';
            populateSubject(programID);
            $.ajax({
                type : 'GET',
                url : '{{ route('activitycalendar.programCalendarActivity') }}',
                data : {'program':programID},
                    success : function(data){
                        op += '<option value="0">Select Academic Calendar</option>';
                        var sel = '';
                        for (var i=0; i<data.length; i++){
                            if (data[i].academic_calendar_activity_id==activityID) {sel='selected';} else {sel='';}
                            op += '<option value="' + data[i].academic_calendar_activity_id + '" ' + sel + ' data-start="' + data[i].start_date + '" data-end="' + data[i].end_date + '">' + data[i].academic_calendar_activity_name + ' [' + properDateDisplay2(data[i].start_date) + ' - ' + properDateDisplay2(data[i].end_date) + ']</option>';
                        }

                        $('#academic').html('');
                        $('#academic').append(op);

                        if (activityID) {
                            var $selected = $('#academic option:selected');
                            setAcademicRange($selected.attr('data-start'), $selected.attr('data-end'));
                        }
                    },
                    error : function(jqXhr, json, errorThrown){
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

        $(document).on('change','#academic', function(){
            changeAcademicCalendar($(this).val());
        });

        function changeAcademicCalendar(id){
            var op = '';

            $.ajax({
                type : 'GET',
                url : '{{ route('activitycalendar.getStartEndDate') }}',
                data : {'id':id},
                    success : function(data){
                        console.log(data);
                        setAcademicRange(data.start_date, data.end_date);
                        $('#start_date').val(properDateDisplay2(data.start_date));
                        $('#end_date').val(properDateDisplay2(data.end_date));
                    },
                    error : function(jqXhr, json, errorThrown){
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

        function populateSubject(programID){
            var op = '';

            $.ajax({
                type : 'GET',
                url : '{{ route('studyplan.programsubject') }}',
                data : {'id':programID},
                success : function(data){
                    console.log(data);
                    op += '<div class="col-sm-12 form-group">';
                    op += '<label>List of Subjects</label>&nbsp;&nbsp;<span class="text-red">*</span>&nbsp;&nbsp;<span><button type="button" class="btn btn-primary btn-sm addAllSubject"><i class="fa fa-plus" style="margin-right: 10px;"></i>Select All Subject</button></span>&nbsp;&nbsp;<span><button type="button" class="btn btn-danger btn-sm delAllSubject"><i class="fa fa-minus" style="margin-right: 10px;"></i>Deselect All Subject</button></span><br/>';
                    op += '<ul class="col-sm-4">';
                    for (var i=0; i<data.length; i++){
                        if (i%5==0 && i>=5){
                            op += '</ul><ul class="col-sm-4">';
                        }
                        op += '<li><input type="checkbox" name="lstSubject" onclick="addPaper(this)" ' + checkSubject(data[i].subject_id) + ' value="' + data[i].subject_id + '" style="margin-right : 10px;" />' + data[i].subject.subject_code + ' - ' + data[i].subject.subject_name + '</li>';                            
                    }
                    op += '</ul></div>';

                    $('#devCourse').html('');
                    $('#devCourse').append(op);
                },
                error : function(jqXhr, json, errorThrown){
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

        function checkSubject(subjectID){
            for (var i=0; i<arrCourse.length; i++){
                if (arrCourse[i].subject_id==subjectID){
                    return 'checked';
                }
            }
        }

    </script>
@endsection