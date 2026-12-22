@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-calendar',
    'title' => 'Generate Timetable',
    'subtitle' => 'Generate, edit and publish timetables by campus, faculty and academic session.',
    'chips' => ['Timetable Management' => 'fa fa-calendar-o'],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="row">
    @if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
    @else
    <input type="hidden" id="hidStatus" value="-">
    @endif
    @if( session('errorStatus') )
    <input type="hidden" id="hidErrorStatus" value="{{ session('errorStatus') }}">
    {{ session()->forget('errorStatus') }}
    @else
    <input type="hidden" id="hidErrorStatus" value="-">
    @endif
    <div class="col-md-12 hope-preset-page">
        <div class="box hope-preset-card">
            <div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <i class="fa fa-list"></i> Timetable directory
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="hope-preset-actions">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
                        <a href="{{ route('timetable.create') }}" class="btn btn-primary pull-right btn-edt-add">
                            <span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a>
                        @endif
<!--                         <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse" data-target="#searchBox" style="height: 32px; padding: 5px 12px; font-size: 14px; border-radius: 1px"><span><i class="fa fa-search"></i>  Search</span></button> -->
                    </div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="post" action="{{ route('timetable.view') }}">
                {{csrf_field()}}
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Campus</label>
                            <select class="form-control campus" id="campus" name="campus" style="width: 100%">
                                @if(auth()->user()->rolesession->id == 1)
                                <option value="">Please Select</option>
                                @endif
                                @if(isset($formData))
                                @foreach($campuses as $campus)
                                <option value="{{$campus->id}}" {{$formData['campus'] == $campus->id  ? "selected" : ""}}>{{ $campus->code.' - '.$campus->name }}</option>
                                @endforeach
                                @else
                                @foreach($campuses as $campus)
                                <option value="{{$campus->id}}">{{ $campus->code.' - '.$campus->name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Faculty</label>
                            <select class="form-control faculty" id="faculty" name="faculty" style="width: 100%">
                                @if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                <option value="" selected>Please select</option>
                                @endif
                                @if(isset($formData))
                                @foreach($facultys as $faculty)
                                <option value="{{ $faculty->id}}" {{$formData['faculty'] == $faculty->id  ? "selected" : ""}}>{{ $faculty->code.' - '.$faculty->name }}</option>
                                @endforeach
                                @else
                                @foreach($facultys as $faculty)
                                <option value="{{$faculty->id}}">{{ $faculty->code.' - '.$faculty->name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Academic Session</label>
                            <select class="form-control academicsession" id="academicsession" name="academicsession" style="width: 100%">
                                <option value="" selected>Please select</option>
                                @if(isset($formData))
                                @foreach($academicsessions as $session)
                                <option value="{{$session->id}}" {{$formData['academicsession'] == $session->id  ? "selected" : ""}}>{{ $session->academic_session_name }}</option>
                                @endforeach
                                @else
                                @foreach($academicsessions as $session)
                                <option value="{{$session->id}}">{{ $session->academic_session_name }}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Timetable Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Timetable Name">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('timetable.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="hope-display-note">
                <i class="fa fa-eye" aria-hidden="true"></i>
                <span><strong>iClass Display</strong> controls the public student timetable view. When display is off, students cannot see the timetable on the public student timetable page. You can set it only for a published timetable.</span>
            </div>
            @if(isset($formData))
            <div id="searchBox" class="box-body collapse in">
                @else
                <div id="searchBox" class="box-body collapse">
                    <div class="col-xs-12 text-center" id="divRedirect">
                        <button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting" style= "font-size: 150%; color: white; background-color: green">
                            <i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Redirecting to edit page in progress, please wait  ...
                        </button>
                    </div>
                    <div class="col-xs-12 text-center" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax" title="Processing" style= "font-size: 150%; color: white; background-color: green">
                            <i class="fa fa-spin fa-refresh"></i>&nbsp; Processing...
                        </button>
                    </div>
                    <div class="col-xs-12 text-center" id="divTotalProcess"></div>
                    <div class="hope-preset-table-wrap"><table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact"></table></div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<div id="addMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-body" id="addMdl_body">
                <div class="row">
                    <div class="col-xs-12 text-center hope-modal-loader" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax hope-modal-loader-btn">
                            <i class="fa fa-spin fa-refresh" style="font-size: 36px"></i><br>&nbsp; Processing timetable generation. <br>Please wait, this process will take some <br>time to complete ...
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-center" id="generateProgressWrap" style="display: none; padding: 0 25px 20px 25px;">
                        <div class="progress" style="height: 22px; margin-bottom: 8px; background-color: #e9ecef; border-radius: 4px; overflow: hidden;">
                            <div id="generateProgressBar" class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%; line-height: 22px; background-color: #742b88; color: #fff; font-weight: 600; transition: width 0.2s ease;">0%</div>
                        </div>
                        <div id="generateProgressText" style="color: #555; font-size: 14px;">Preparing timetable generation...</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12" id="generateSummaryWrap" style="display: none; padding: 0 25px 25px 25px; text-align: left;">
                        <h4 style="margin-top: 0; font-weight: 600;">Timetable generation summary</h4>
                        <p id="generateSummaryMessage" style="margin-bottom: 12px;"></p>
                        <div id="generateSummaryAlreadyScheduled" class="alert alert-info" style="display: none; margin-bottom: 12px;">All classes were already scheduled. No pending classes needed processing.</div>
                        <table class="table table-bordered" style="margin-bottom: 12px;">
                            <tbody>
                                <tr id="generateSummaryProcessedRow"><th style="width: 55%;">Data processed</th><td id="generateSummaryProcessed">0</td></tr>
                                <tr><th>Total classes</th><td id="generateSummaryTotal">0</td></tr>
                                <tr><th id="generateSummarySuccessfulLabel">Successful slots</th><td id="generateSummarySuccessful">0</td></tr>
                                <tr><th>Unsuccessful slots</th><td id="generateSummaryUnsuccessful">0</td></tr>
                                <tr><th>Time taken</th><td id="generateSummaryDuration">-</td></tr>
                            </tbody>
                        </table>
                        <div id="generateSummaryReasonsWrap" style="display: none; margin-bottom: 12px;">
                            <strong>Unscheduled reasons</strong>
                            <ul id="generateSummaryReasons" style="margin: 6px 0 0 18px; padding: 0;"></ul>
                        </div>
                        <div id="generateSummaryUnscheduledWrap" style="display: none; margin-bottom: 12px;">
                            <strong>Unscheduled classes</strong>
                            <ul id="generateSummaryUnscheduled" style="margin: 6px 0 0 18px; padding: 0;"></ul>
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary" id="generateSummaryContinueBtn">View timetable</button>
                            <button type="button" class="btn btn-warning" id="generateSummaryRetryBtn" style="display: none;">Retry unscheduled</button>
                            <button type="button" class="btn btn-default" id="generateSummaryCloseBtn" style="display: none;">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
<!-- SlimScroll -->
<script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

<script type="text/javascript">
$("#divRedirect").hide();
$("#divLoader").hide();
$("#divTotalProcess").hide();

var TIMETABLE_SESSION_TIMEOUT_ACCEPT = 'application/json, application/x-ndjson';
function isSessionTimeoutResponse(response) {
    return (response.redirected && response.url.replace(/\/+$/, '').endsWith('/login')) || response.status === 401 || response.status === 419;
}

function duplicateTimetable(id){
    swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, duplicate it!'
    }).then((result) => {

        if (result.value == true) {
            $.ajax({
                url: '{{ route('timetable.duplicate') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                success: function(response) {
                    window.location.href = '{{ route('timetable.view') }}';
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
        toastr.error('Data not duplicated.', 'Canceled!');
    })
}

function deleteTimetable(id){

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
                url: '{{ route('timetable.delete') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                beforeSend: function(){
                    $("#divLoader").show();
                },
                success: function(response) {
                    $("#divLoader").hide();
                    window.location.href = '{{ route('timetable.view') }}';
                },
                error: function(jqXhr, json, errorThrown){
                    $("#divLoader").hide();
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
        toastr.error('Data not deleted.', 'Canceled!');
    })
}

function editTimetable(id){
    $("#divRedirect").show();
    window.location.href = '/admin/timetable/edit/' + id;
}
var generateStartedAt = null;

function formatGenerateDuration(seconds){
    if (seconds === null || seconds === undefined || !isFinite(seconds) || seconds < 0) {
        return '-';
    }
    if (seconds < 60) {
        return seconds.toFixed(1) + ' s';
    }
    var minutes = Math.floor(seconds / 60);
    var remaining = Math.round(seconds % 60);
    return minutes + ' min ' + remaining + ' s';
}

function resetGenerateProgress(){
    $('#addMdl .hope-modal-loader').hide();
    $('#generateProgressBar').css('width', '0%').attr('aria-valuenow', 0).text('0%');
    $('#generateProgressText').text('Preparing timetable generation...');
    $('#generateSummaryWrap').hide();
    $('#generateProgressWrap').show();
}

function updateGenerateProgress(processed, total){
    processed = parseInt(processed, 10) || 0;
    total = parseInt(total, 10) || 0;
    var percent = total > 0 ? Math.min(100, Math.round((processed / total) * 100)) : 0;
    $('#generateProgressBar').css('width', percent + '%').attr('aria-valuenow', percent).text(percent + '%');
    if (total > 0) {
        var shown = Math.min(processed, total);
        $('#generateProgressText').text('Processing course ' + shown + ' of ' + total + ' (' + percent + '%)');
    }
}

function closeGenerateDialog(){
    $('#generateProgressWrap').hide();
    $('#generateSummaryWrap').hide();
    $('#addMdl').modal('hide');
    $(".dropdown-toggle").attr('disabled', false);
}

function showGenerateSummary(response, durationSeconds){
    response = response || {success: false, remark: 'Error generating timetable.'};
    var success = response.success === true;
    var summary = response.summary || {};
    var total = parseInt(summary.total, 10) || 0;
    var processed = parseInt(summary.processed, 10) || 0;
    var successful = parseInt(summary.successful, 10) || 0;
    var unsuccessful = parseInt(summary.unsuccessful, 10) || 0;
    var reasons = Array.isArray(summary.reasons) ? summary.reasons : [];
    var alreadyScheduled = summary.already_scheduled === true;
    var message = response.remark ? response.remark : (success ? 'Timetable generation completed.' : 'Error generating timetable.');

    $('#generateSummaryMessage').removeClass('text-success text-danger').addClass(success ? 'text-success' : 'text-danger').text(message);
    $('#generateSummaryAlreadyScheduled').toggle(alreadyScheduled);
    $('#generateSummaryProcessedRow').toggle(!alreadyScheduled);
    $('#generateSummaryProcessed').text(processed);
    $('#generateSummaryTotal').text(total);
    $('#generateSummarySuccessfulLabel').text(alreadyScheduled ? 'Already scheduled slots' : 'Successful slots');
    $('#generateSummarySuccessful').text(successful);
    $('#generateSummaryUnsuccessful').text(unsuccessful);
    $('#generateSummaryDuration').text(formatGenerateDuration(durationSeconds));

    $('#generateSummaryReasons').empty();
    if (reasons.length > 0) {
        $.each(reasons, function(index, item){
            var label = (item && item.reason) ? item.reason : 'Unknown reason';
            var count = parseInt(item && item.count, 10) || 0;
            $('#generateSummaryReasons').append($('<li></li>').text(count + ' - ' + label));
        });
        $('#generateSummaryReasonsWrap').show();
    } else {
        $('#generateSummaryReasonsWrap').hide();
    }

    var unscheduled = Array.isArray(summary.unscheduled) ? summary.unscheduled : [];
    $('#generateSummaryUnscheduled').empty();
    if (unscheduled.length > 0) {
        $.each(unscheduled, function(index, group){
            var reason = (group && group.reason) ? group.reason : 'No reason recorded';
            var names = (group && Array.isArray(group.names)) ? group.names : [];
            var $group = $('<li></li>').text(reason + ' (' + names.length + ')');
            var $names = $('<ul style="margin: 4px 0 6px 18px; padding: 0;"></ul>');
            $.each(names, function(nameIndex, name){
                $names.append($('<li></li>').text(name));
            });
            $group.append($names);
            $('#generateSummaryUnscheduled').append($group);
        });
        $('#generateSummaryUnscheduledWrap').show();
    } else {
        $('#generateSummaryUnscheduledWrap').hide();
    }

    $('#generateSummaryContinueBtn').toggle(success).off('click').on('click', function(){
        closeGenerateDialog();
        window.location.href = '{{ route('timetable.view') }}';
    });
    $('#generateSummaryCloseBtn').toggle(!success).off('click').on('click', function(){
        closeGenerateDialog();
    });
    $('#generateSummaryRetryBtn').toggle(unscheduled.length > 0).off('click').on('click', function(){
        if (currentTimetableGenerateId) {
            startTimetableGenerate(currentTimetableGenerateId, true);
        }
    });

    $('#addMdl .hope-modal-loader').hide();
    $('#generateProgressWrap').hide();
    $('#generateSummaryWrap').show();
}

function finishGenerate(response){
    var elapsed = generateStartedAt ? (Date.now() - generateStartedAt) / 1000 : null;
    showGenerateSummary(response, elapsed);
}

var currentTimetableGenerateId = null;

function startTimetableGenerate(id, isRetry){
            resetGenerateProgress();
            generateStartedAt = Date.now();
            $(".dropdown-toggle").attr('disabled', true);
            $('#addMdl').modal('show');
            var body = new URLSearchParams();
            body.append('id', id);
            body.append('stream', '1');
            if (isRetry) {
                body.append('retry', '1');
            }
            fetch('{{ route('timetable.generate') }}', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': TIMETABLE_SESSION_TIMEOUT_ACCEPT
                },
                body: body.toString()
            }).then(function(response){
                if (isSessionTimeoutResponse(response)) {
                    window.redirectToLogin();
                    return;
                }
                if (!response.ok) {
                    throw new Error('Request failed with status ' + response.status);
                }
                var reader = response.body.getReader();
                var decoder = new TextDecoder('utf-8');
                var buffer = '';
                var finished = false;
                function handleLine(line){
                    line = line.trim();
                    if (!line || finished) {
                        return;
                    }
                    var message;
                    try {
                        message = JSON.parse(line);
                    } catch (e) {
                        return;
                    }
                    if (message.type === 'progress') {
                        updateGenerateProgress(message.total_process, message.total_data);
                    } else if (message.type === 'done') {
                        finished = true;
                        finishGenerate(message);
                    }
                }
                function readChunk(){
                    return reader.read().then(function(chunk){
                        if (chunk.done) {
                            buffer += decoder.decode();
                            if (buffer.trim()) {
                                handleLine(buffer);
                            }
                            if (!finished) {
                                finishGenerate({success: false, remark: 'Generation stream ended unexpectedly.'});
                            }
                            return;
                        }
                        buffer += decoder.decode(chunk.value, {stream: true});
                        var lines = buffer.split('\n');
                        buffer = lines.pop();
                        lines.forEach(handleLine);
                        if (!finished) {
                            return readChunk();
                        }
                    });
                }
                return readChunk();
            }).catch(function(error){
                closeGenerateDialog();
                toastr.error('Error generating timetable.', 'Error!');
            });
}

function generateTimeSlot(id){
    currentTimetableGenerateId = id;
    swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, generate it!'
    }).then((result) => {
        if (result.value == true) {
            startTimetableGenerate(id, false);
        }
    }).catch(function(error){
        closeGenerateDialog();
        toastr.error('Data not generated.', 'Canceled!');
    })
}

function dropTimeSlot($id){
    var id = $id;
    swal({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, drop it!'
    }).then((result) => {
        if (result.value == true) {
            $.ajax({
                url: '{{ route('timetable.dropSchedular') }}',
                data: {
                    "id": id,
                },
                dataType:'JSON',
                type:'POST',
                beforeSend: function(){
                    $("#divLoader").show();
                },
                success: function(response) {
                    $("#divLoader").hide();
                    window.location.href = '{{ route('timetable.view') }}';
                },
                error: function(jqXhr, json, errorThrown){
                    $("#divLoader").hide();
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
    }).catch(function(error){
        toastr.error('Data not droped.', 'Canceled!');
    })
}

$(document).ready(function() {
    if ($("#hidStatus").val()!="-"){
        toastr.success($("#hidStatus").val(), 'Success!');
        $("#hidStatus").val("-");
    }
    if ($("#hidErrorStatus").val()!="-"){
        toastr.error($("#hidErrorStatus").val(), 'Cannot edit timetable');
        $("#hidErrorStatus").val("-");
    }

    $('.goSearch').click(function(){
        $('#searchBox').show();
        table.draw();
    });

    var table = $('#result').DataTable( {
        "serverMethod": "post",
        "serverSide" : true,
        "processing": true,
        "responsive" : true,
        'ordering' : true,
        "paging":   true,
        "info":   true,
        "searching": true,
        "pageLength": 10,
        "pagingType": "full_numbers",
        "lengthMenu": [ 10, 25, 50, 75, 100 ],
        "ajax": {
            "url": "{{ route('timetable.listTimetable') }}",
            "data": function ( d ) {
                d.src = "datatable" ;
                d.campus = $("#campus").val();
                d.faculty = $("#faculty").val();
                d.academicsession = $("#academicsession").val();
                d.name = $("#name").val();
            },
            "dataSrc": "data"
        },
        "columns": [
            {
                "data": "name",
                "title":"Timetable Name",
                "render": function ( data, type, row, meta ) {
                    return data;
                },
                "defaultContent":"N/A"
            },
            {
                "data": "description",
                "title":"Timetable Description",
                "render": function ( data, type, row, meta ) {
                    return data;
                },
                "defaultContent":"N/A"
            },
            {
                "data": "campus_id",
                "title":"Campus",
                "render": function ( data, type, row, meta ) {
                    return row["campus"]["code"] + ' - ' + row["campus"]["name"];
                },
                "defaultContent":"N/A"
            },
            {
                "data": "faculty_id",
                "title":"Faculty",
                "render": function ( data, type, row, meta ) {
                    if(row["faculty"]) {
                        return row["faculty"]["code"] + ' - ' + row["faculty"]["name"];
                    } else {
                        return 'N/A';
                    }
                },
                "defaultContent":"N/A"
            },
            {
                "data": "academicsession_id",
                "title":"Academic Session",
                "render": function ( data, type, row, meta ) {
                    return row["academicsession"]["academic_session_name"];
                },
                "defaultContent":"N/A"
            },
            {
                "data": "publish_status",
                "title":"Publish Status",
                "render": function ( data, type, row, meta ) {
                    if(data=='Y'){
                        return '<span class="hope-status-pill is-active"><i class="fa fa-check-circle"></i> YES</span>';
                    }else{
                        return '<span class="hope-status-pill is-inactive"><i class="fa fa-minus-circle"></i> NO</span>';
                    }
                },
                "defaultContent":"N/A"
            },
            {   
                "data": "isdisplay", 
                "title":"iClass Display",
                "defaultContent":"N/A",
                "render":  function ( data, type, row, meta ) {
                    if(row['publish_status']!='Y'){
                        return '<span class="hope-display-state is-muted"><i class="fa fa-eye-slash"></i> Publish this timetable first</span>';
                    }
                    var status = 'checked';
                    if (data=='N'){
                        status='';
                    }
                    var stateClass = (data=='N') ? 'is-hidden' : 'is-shown';
                    var stateIcon = (data=='N') ? 'fa-eye-slash' : 'fa-eye';
                    var stateText = (data=='N') ? 'Off - hidden from students' : 'On - shown to students';
                    return '<div class="hope-display-control">' +
                        '<label class="hope-status-switch"><input type="checkbox" class="active-status" id="isdisplay" data-key="' + row["encrypt_id"] + '" name="isdisplay" ' + status + '><span>' + (data=='N' ? 'Off' : 'On') + '</span></label>' +
                        '<span class="hope-display-state ' + stateClass + '"><i class="fa ' + stateIcon + '"></i> ' + stateText + '</span>' +
                        '</div>';
                }
            },
            {
                "data": "timetables_id",
                "title": "Visible to Students",
                "orderable": false,
                "render": function ( data, type, row, meta ) {
                    var published = row['publish_status'] == 'Y';
                    var displayOn = row['isdisplay'] == 'Y';
                    var sessionActive = row['academicsession'] && row['academicsession']['isActive'] == 'Y';
                    var visible = published && displayOn && sessionActive;
                    var checks = [
                        { ok: published, label: published ? 'Published' : 'Not published' },
                        { ok: displayOn, label: displayOn ? 'iClass Display on' : 'iClass Display off' },
                        { ok: sessionActive, label: sessionActive ? 'Academic session active' : 'Academic session not active' }
                    ];
                    var html = '<div class="hope-visibility">' +
                        '<span class="hope-status-pill ' + (visible ? 'is-active' : 'is-inactive') + '"><i class="fa ' + (visible ? 'fa-eye' : 'fa-eye-slash') + '"></i> ' + (visible ? 'Visible to students' : 'Not visible to students') + '</span>' +
                        '<ul class="hope-visibility-checks">';
                    $.each(checks, function (index, check) {
                        html += '<li class="' + (check.ok ? 'is-ok' : 'is-no') + '"><i class="fa ' + (check.ok ? 'fa-check' : 'fa-times') + '"></i> ' + check.label + '</li>';
                    });
                    html += '</ul></div>';
                    return html;
                },
                "defaultContent": "N/A"
            },
            {
                "data": "timetables_id",
                "title": "Action",
                "render": function ( data, type, row, meta ) {
                    @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                    if(row['publish_status']=='N'){
                        var strurl=`<div class = "btn-group">
                        <button type = "button" class = "btn btn-default dropdown-toggle" data-toggle = "dropdown">
                        Action
                        <span class = "caret"></span>
                        </button>

                        <ul class = "dropdown-menu" role = "menu">
                        <li>
                        <a href="#" onclick="generateTimeSlot('`+row['encrypt_id']+`')">Generate</a>
                        </li>
                        <li>
                        <a href="#" onclick="dropTimeSlot('`+row['encrypt_id']+`')">Drop</a>
                        </li>
                        <li>
                        <a href = "{{ route('timetable.viewfullcalendar', ':id') }}">Calendar</a>
                        </li>
                        <li>
                        <a href = "{{ route('timetable.viewResult',':id') }}">Result</a>
                        </li>
                        <li>
                        <a href="{{ route('timetable.publishTimetable',':id') }}">Publish</a>
                        </li>
                        <li>
                        <a href="#" onclick="editTimetable('`+row['encrypt_id']+`')">Edit</a>
                        </li>
                        @if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))
                        <li>
                        <a href="#" onclick="deleteTimetable('`+row['encrypt_id']+`')">Delete</a>
                        </li>
                        @endif
                        </ul>
                        </div>`;
                        // <li>
                        // <a href="#" onclick="duplicateTimetable('`+row['encrypt_id']+`')">Duplicate</a>
                        // </li>
                        strurl = strurl.replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']);
                    }else{
                        var strurl=`<div class = "btn-group">
                        <button type = "button" class = "btn btn-default dropdown-toggle" data-toggle = "dropdown">
                        Action
                        <span class = "caret"></span>
                        </button>

                        <ul class = "dropdown-menu" role = "menu">
                        <li>
                        <a href = "{{ route('timetable.viewfullcalendar', ':id') }}">Calendar</a>
                        </li>
                        <li>
                        <a href = "{{ route('timetable.viewResult',':id') }}">Result</a>
                        </li>
                        <li>
                        <a href="{{ route('timetable.unpublishTimetable',':id') }}">Unpublish</a>
                        </li>
                        <li>
                        <a href="#" onclick="duplicateTimetable('`+row['encrypt_id']+`')">Duplicate</a>
                        </li>
                        </ul>
                        </div>`;
                        strurl = strurl.replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']).replace(':id', row['encrypt_id']);
                    }
                    return strurl;
                    @endif
                }, "width": "100px",
                "defaultContent":"  "
            }
        ]
    });

    var buttons = new $.fn.dataTable.Buttons(table, {
        buttons: [
            {
                extend: 'excelHtml5',
                text:'Excel <i class="fa fa-file-excel-o"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-export-col)'
                }
            },
            {
                extend: 'pdfHtml5',
                text:'PDF <i class="fa fa-file-pdf-o"></i>',
                exportOptions: {
                    columns: ':visible:not(.not-export-col)',
                },
                filename: 'Generate Timetable Information',
                orientation: 'landscape',
                pageSize: 'A4',
                title : 'Generate Timetable Information Report'
            },
            'colvis'
        ]

    }).container().appendTo($('#button'));

    $('body').on('click','#isdisplay',function () {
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
                    url : '{{ route('timetable.updatedisplaystatus') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        toastr.success("Successfully update timetable","Success");
                        table.draw();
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
            });

});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>

<style type="text/css">
.dt-button-collection a.buttons-columnVisibility:before,
.dt-button-collection a.buttons-columnVisibility.active span:before {
    display:block;
    position:absolute;
    top:1.2em;
    left:0;
    width:12px;
    height:12px;
    box-sizing:border-box;
}

.dt-button-collection a.buttons-columnVisibility:before {
    content:' ';
    margin-top:-6px;
    margin-left:10px;
    border:1px solid black;
    border-radius:3px;
}

.dt-button-collection a.buttons-columnVisibility.active span:before {
    color: red;
    content:'\2714';
    margin-top:-11px;
    margin-left:12px;
    text-align:center;
    text-shadow:1px 1px #DDD, -1px -1px #DDD, 1px -1px #DDD, -1px 1px #DDD;
}

.dt-button-collection a.buttons-columnVisibility span {
    margin-left:20px;
}

.thcustom {
    text-align: center;
    vertical-align: top;
}
</style>
@endsection
