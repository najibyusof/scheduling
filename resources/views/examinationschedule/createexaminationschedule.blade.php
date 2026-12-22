@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Examination Timetable</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="createExamTimetableForm">
        	@csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Description</label><span class="text-red">*</span>
                        <textarea id="description" name="description" required="true" class="form-control"></textarea>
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
                            <option value="{{$program->id}}"> {{$program->program_code}} -  {{$program->program_name}} </option>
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
                        <input class="form-control datepicker" type="text" id="start_date" name="start_date" placeholder="dd/mm/yyyy" autocomplete="off" required />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Date</label><span class="text-red">*</span>
                        <input class="form-control datepicker" type="text" id="end_date" name="end_date" placeholder="dd/mm/yyyy" autocomplete="off" required />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus</label><span class="text-red">*</span>
                        <select class="form-control" id="campus" name="campus" required>
                            <option selected>Select Campus</option>
                            @foreach ($campus as $campus)
                            <option value="{{$campus->id}}">{{$campus->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Time Slot</label><span class="text-red">*</span>
                        <select class="form-control" id="timeslot" name="timeslot" required>
                            <option value="" selected> Select Time Slot</option>
                            @foreach ($timeslots as $timeslot)
                            <option value="{{$timeslot->id}}"> {{$timeslot->name}} </option>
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
                <div class="row" id="devCourse"></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save createExamTimetable"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('examinationschedule.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('examinationschedule.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection
@section('scripts')
	<script type="text/javascript">
		$(document).ready(function() {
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

            $(document).on('click','.addAllSubject', function(){
                $("input:checkbox[name=lstSubject]").each(function(){
                    $(this).prop('checked',true);
                });
            });

            $(document).on('click','.delAllSubject', function(){
                $("input:checkbox[name=lstSubject]").each(function(){
                    $(this).prop('checked',false);
                });
            });

            $('.createExamTimetable').click(function(event){
            	event.preventDefault();
                if (isEndBeforeStart()) {
                    toastr.error('End date cannot be less than start date.', 'Failure!');
                    return;
                }
                var fd = new FormData($("#createExamTimetableForm")[0]);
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
                            url: '{{ route('examinationschedule.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                var id = response['examID'];
                                window.location.href = '/admin/examinationschedule/edit/' + id;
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

            $(document).on('change','#program', function(){
                changeProgram($(this).val());
            });

            function changeProgram(programID){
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
                                op += '<option value="' + data[i].academic_calendar_activity_id + '" data-start="' + data[i].start_date + '" data-end="' + data[i].end_date + '">' + data[i].academic_calendar_activity_name + ' [' + properDateDisplay(data[i].start_date) + ' - ' + properDateDisplay(data[i].end_date) + ']</option>';
                            }

                            $('#academic').html('');
                            $('#academic').append(op);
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
                            $('#start_date').val(properDateDisplay(data.start_date));
                            $('#end_date').val(properDateDisplay(data.end_date));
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
                        op += '<div class="col-sm-12 form-group">';
                        op += '<label>List of Subjects</label>&nbsp;&nbsp;<span class="text-red">*</span>&nbsp;&nbsp;<span><button type="button" class="btn btn-primary btn-sm addAllSubject"><i class="fa fa-plus" style="margin-right: 10px;"></i>Select All Subject</button></span>&nbsp;&nbsp;<span><button type="button" class="btn btn-danger btn-sm delAllSubject"><i class="fa fa-minus" style="margin-right: 10px;"></i>Deselect All Subject</button></span><br/>';
                        op += '<ul class="col-sm-4">';
                        for (var i=0; i<data.length; i++){
                            if (i%5==0 && i>=5){
                                op += '</ul><ul class="col-sm-4">';
                            }
                            op += '<li><input type="checkbox" name="lstSubject" onclick="addSubject(this)" value="' + data[i].subject_id + '" style="margin-right : 10px;" />' + data[i].subject.subject_code + ' - ' + data[i].subject.subject_name + '</li>';                            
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
		});
	</script>
@endsection