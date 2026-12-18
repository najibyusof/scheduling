@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Timetable</span>
    </h1>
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
        	<form role="form" id="editTimetableForm">
        	@csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Timetable Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" {{$slotedCount>0? 'readonly':''}} value="{{$timetables->name}}"/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Timetable Description</label><span class="text-red">*</span>
                        <textarea id="description" name="description" required="true" class="form-control" {{$slotedCount>0? 'readonly':''}}>{{$timetables->description}}</textarea>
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
                        <label>Academic Session</label><span class="text-red">*</span>
                        <select class="form-control" id="academicsession" name="academicsession" {{$slotedCount>0? 'disabled':''}}>
                            <option value="" selected> Select Academic Session</option>
                            @foreach($academicsessions as $academicsession)
                            <option value="{{$academicsession->id}}" {{$timetables->academicsession_id==$academicsession->id? 'selected':''}}> {{$academicsession->academic_session_name}} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus</label><span class="text-red">*</span>
                        <select class="form-control" id="campus" name="campus" required="required" {{$slotedCount>0? 'disabled':''}}>
                            <option selected>Select Campus</option>
                            @foreach ($campus as $campus)
                            <option value="{{$campus->id}}" {{$timetables->campus_id==$campus->id? 'selected':''}}>{{ $campus->code .' - '. $campus->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Faculty</label>
                        <select class="form-control" id="faculty" name="faculty" {{$slotedCount>0? 'disabled':''}}>
                            <option value="" selected> Select Faculty</option>
                            @foreach($faculties as $faculty)
                            <option value="{{$faculty->id}}" {{$timetables->faculty_id==$faculty->id? 'selected':''}}> {{$faculty->code}} - {{$faculty->name}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Start Date</label>
                        <input class="form-control datepicker" type="text" id="start_date" name="start_date" value="{{$timetables->start_date->format('d/m/Y')}}" required readonly/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Date</label>
                        <input class="form-control datepicker" type="text" id="end_date" name="end_date" value="{{$timetables->end_date->format('d/m/Y')}}" required readonly/>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-success">
            <div class="box-body">
                <h4 style="background-color:#f7f7f7; font-size: 18px; padding: 7px 10px; margin-top: 0;">
                    TIMETABLE GENERATION CRITERIA
                </h4>
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <ul>
                            <li>
                                <input type="checkbox" id="chkSpace" name="chkSpace" {{$slotedCount>0? 'disabled':''}} style="margin-right: 10px; cursor: pointer;" {{$timetables->slotspace==1? 'checked':''}}>
                                <label>Slot To Space</label>
                            </li>
                            <li>
                                <input type="checkbox" id="chkRandomDay" name="chkRandomDay" {{$slotedCount>0? 'disabled':''}} style="margin-right: 10px; cursor: pointer;" {{$timetables->randomday==1? 'checked':''}}>
                                <label>Random Day Slotting</label>
                            </li>
                            <li>
                                <input type="checkbox" id="chkRandomTime" name="chkRandomTime" {{$slotedCount>0? 'disabled':''}} style="margin-right: 10px; cursor: pointer;" {{$timetables->randomtime==1? 'checked':''}}>
                                <label>Random Time Slotting</label>
                            </li>
                            <li>
                                <input type="checkbox" id="chkRandomSpace" name="chkRandomSpace" {{$slotedCount>0? 'disabled':''}} style="margin-right: 10px; cursor: pointer;" {{$timetables->randomspace==1? 'checked':''}}>
                                <label>Random Space Slotting</label>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-info">
            <div class="box-body">
                <h4 style="background-color:#f7f7f7; font-size: 18px; padding: 7px 10px; margin-top: 0;">
                    TIMETABLE SPACE
                </h4>
                <div class="row">
                    <div class="col-md-12" id="dvSpace" style="overflow:scroll; height:300px;">
                        {!! $spaces !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-danger">
            <div class="box-body">
                <h4 style="background-color:#f7f7f7; font-size: 18px; padding: 7px 10px; margin-top: 0;">
                    CONSTRAINT DETAILS
                    <span class="pull-right">
                        <div style="font-size: 13px !important;">
                            <input type="checkbox" id="chkUnslot" name="chkUnslot" style="margin-right: 10px; cursor: pointer;">View Unsloted Course
                        </div>
                    </span>
                </h4>
                <h4 style="font-size: 14px; padding: 7px 10px; margin-top: 0; font-weight: bold; color: navy;"><span class="pull-right" id="spanRecord">&nbsp;</span></h4>
                <div class="col-xs-12 text-center" style="margin-bottom:5px" id="divFetch">
                    <button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting" style= "font-size: 150%; color: white; background-color: green">
                        <i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Fetching data in progress, please wait  ...
                    </button>
                </div><br> 
                <div class="row" id="divConstraint"></div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-plus addGroup"><font style="font-family: arial">&nbsp; <b>Add</b></font></button>
                    @if ($slotedCount==0)
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save editTimetable"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    @endif
                    <a href="{{ route('timetable.edit',encrypt($timetables->timetables_id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('timetable.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
                <div class="col-xs-12 text-center" style="margin-bottom:3px" id="divUpdateSpace">
                    <button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting" style= "font-size: 150%; color: white; background-color: green">
                        <i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Updating prefer space in progress, please wait  ...
                    </button>
                </div>
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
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
                <h4 class="modal-title" id="addMdlHeader">Combine Course</h4>
            </div>
            <div class="modal-body" id="addMdl_body1">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl1" class="btn btn-info">Save</button>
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
                <h4 class="modal-title" id="addMdlHeader">Prefer Template</h4>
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
<div id="processMdl" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-xs-12 text-center" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax" style= "font-size: 150%; color: white; background-color: green">
                            <i class="fa fa-spin fa-refresh" style="font-size: 36px"></i><br>&nbsp; Please wait, this process will take some <br>time to complete ...
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
    <script type="text/javascript">
        $("#divFetch").hide();
        $("#divUpdateSpace").hide();
        var arrCourse = {!! json_encode($timetablecourses->toArray(), JSON_HEX_TAG) !!};
        var arrGroup = {!! json_encode($student_group->toArray(), JSON_HEX_TAG) !!};
        var groups = {!! json_encode($groups->toArray(), JSON_HEX_TAG) !!};        
        var arr2 = {!! json_encode($groups->toArray(), JSON_HEX_TAG) !!};
        var slot = {!! json_encode($slots->toArray(), JSON_HEX_TAG) !!};
        var cday = {!! json_encode($cdays->toArray(), JSON_HEX_TAG) !!};
        var arrRoom = {!! json_encode($rooms->toArray(), JSON_HEX_TAG) !!};
        var lecturer = {!! json_encode($lecturers->toArray(), JSON_HEX_TAG) !!};
        //console.log(lecturer);
        
        populateSubject(arrCourse,0);

        function fncGetAll(x){
            obj = document.getElementById(x);
            if(obj.hasChildNodes()){
                var items =  obj.getElementsByTagName('input');
                for (var i = 0; i < items.length; ++i) {
                    items[i].checked = true;
                }
            }
        }

        function fncRemoveAll(x){
            obj = document.getElementById(x);
            if(obj.hasChildNodes()){
                var items =  obj.getElementsByTagName('input');
                for (var i = 0; i < items.length; ++i) {
                    items[i].checked = false;
                }
            }
        }

        $(document).on('change','#academicsession', function(){
            changeAcademicSession($(this).val());
        });

        function changeAcademicSession(id){
            var op = '';

            $.ajax({
                type : 'GET',
                url : '{{ route('academicsession.getStartEndDate') }}',
                data : {'id':id},
                    success : function(data){
                        $('#start_date').val(properDateDisplay(data.start_date));
                        $('#end_date').val(properDateDisplay(data.end_date));
                    },
                    error : function(jqXhr, json, errorThrown){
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

        function properDateDisplay(pDate){
            if (pDate==null) {
                return "";
            }

            var arr = pDate.split(' ');
            var arr1 = arr[0].split('-');
            return arr1[2] + '/' + arr1[1] + '/' + arr1[0];
        }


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
                url: '{{ route('timetable.preferDay') }}',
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

        $(document).on('click','.addtoselect', function(){
            var objhtml = "";
            $("#cmbSubject1").children("option:selected").each(function(){
                var $this = $(this);
                objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                this.remove();
                addSubject($this.val(),1);
            });

            $("#cmbSubject2").append(objhtml);

        });

        $(document).on('click','.addalltoselect', function(){
            var objhtml = "";
            $("#cmbSubject1").children("option").each(function(){
                var $this = $(this);
                objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                this.remove();
                addSubject($this.val(),1);
            });

            $("#cmbSubject2").append(objhtml);
        });

        $(document).on('click','.removetoselect', function(){
            var objhtml = "";
            $("#cmbSubject2").children("option:selected").each(function(){
                var $this = $(this);
                objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                this.remove();
                addSubject($this.val(),0);
            });

            $("#cmbSubject1").append(objhtml);
        });

        $(document).on('click','.removealltoselect', function(){
            var objhtml = "";
            $("#cmbSubject2").children("option").each(function(){
                var $this = $(this);
                objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                this.remove();
                addSubject($this.val(),0);
            });

            $("#cmbSubject1").append(objhtml);
        });

        function addSubject(subjectID, status){
            param = {'status':status,'subject':subjectID, 'timetables':'{{$timetables->timetables_id}}'};


            $.ajax({
                url: '{{ route('timetable.storeSubject') }}',
                data: param,
                type:'GET',
                success: function(data) {
                    populateSubject(data,0);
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

        function populateSlot(id,stime,etime,disable){
            var ptime = '';
            var chk = '';
            if (stime!=null){
                ptime = stime;
            }
            var op = '<select class="form-control input-sm pstart" data-id="' + id + '" ' + disable + '>';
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

            op += '</select> to <select class="form-control input-sm pend" data-id="' + id + '" ' + disable + '>';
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

        function populateDay(id,sday,disable){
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
                op += '<li style="white-space: nowrap;"><input style="cursor:pointer" type="checkbox" ' + disable + ' name="lstDay' + id + '" onclick="setDay(' + id + ')" value="' + cday[i].id + '"  ' + chk + '>&nbsp;&nbsp;' + cday[i].name + '</li>';
            }
            op += '</ul>';
            return op;
        }

        function populateConstraint(id,a,b,disable){
            var op = '<ul style="padding:0px">';
            var chk1 = '';
            var chk2 = '';
            if (a=="Y") { chk1 = 'checked'; }
            if (b=="Y") { chk2 = 'checked'; }
            op += '<li style="white-space: nowrap;"><input type="checkbox" name="blockslot[]" ' + disable + ' ' + chk1 + ' data-id="' + id + '" class="blockslot">&nbsp;&nbsp;Blocked Slot</li>';
            op += '<li style="white-space: nowrap;"><input type="checkbox" name="sameday[]" ' + disable + ' ' + chk2 + ' data-id="' + id + '" class="sameday">&nbsp;&nbsp;Same Day</li>';
            op += '</ul>';
            return op;
        }

        function populateSubject(data, slot){
            if (parseInt(slot)===1){
                console.log("populateSubject: "+data);
            }
            console.log(groups);
            console.log(arrGroup);
            
            //var groups = arrGroup;
            //var data = data.data;
            var recordCount = 0;
            var status = '';
            var btn = '';
            var disable = '';
            var viewAll = '';
            var reason = '';
            var lecturerName = '';
            var op = '<div class="col-md-12"><table class="table table-striped">';
            op += '<thead><tr>';
            op += '<th>Course Details</th>';
            op += '<th>Space</th><th class="text-center">Time Slot</th>';
            op += '<th class="text-center">Day</th><th>Hard Constraint</th>';
            //op += '<th>Allow Clash</th><th class="text-center">Status</th>';
            op += '<th class="text-center">Status</th>';
            op += '<th class="text-right">Action</th></thead><tbody>';

            for (var i=0; i<data.length; i++){
                viewAll = 'style="border-style: solid; border-width: 2px;"';                
                if (parseInt(data[i].status)===0){
                    status='Not Process';
                    btn = '<td class="text-right"><button type="button" class="btn btn-sm btn-danger removeCourse" data-id="' + data[i].id + '" style="margin-bottom: 5px">Remove</button><br/><button type="button" class="btn btn-sm btn-info syncSubject"  data-id="' + data[i].id + '" style="margin-bottom: 5px" title="Set same configuration for all ' + data[i].subject_name + ' class ">Copy Setting by Course</button><br/><button type="button" class="btn btn-sm btn-primary syncGroup" data-id="' + data[i].id + '" style="margin-bottom: 5px" title="Set same configuration for this same student group">Copy Setting by Group</button></td>';
                    disable = '';
                    recordCount++;
                }else{
                    if (parseInt(slot)===1){
                        viewAll = 'style="border-style: solid; border-width: 2px;display:none"';
                    } else {
                        recordCount++;
                    }

                    status='Sloted';
                    btn = '<td class="text-right"><button type="button" class="btn btn-sm btn-warning unslotCourse" data-id="' + data[i].id + '">Unslot Class</button></td>';
                    disable = 'disabled';
                }
                reason = '';
                if (data[i].reason!=null){
                    status='Unsloted';
                    reason = '<span style="color:red"><b>' + data[i].reason + '</b></span>';
                }

                op += '<tr ' + viewAll + '>';
                op += '<td><b>Course :</b><br/>' + data[i].subject_code + ' - ' + data[i].subject_name + '<br/><b>Type</b> :<br/>' + data[i].name + '<br/>';
                op += '<b>Class Name</b> :<br/>' + data[i].classes_name + '<br/><b>Capacity</b> :<br/>' + data[i].group_capacity + '<br/><b>Group Name</b> :<br/>';
                
                for (var j = 0; j < groups.length; j++) {
                    if(groups[j].class_id == data[i].class_id){
                        for (var k = 0; k < arrGroup.length; k++) {
                            if(arrGroup[k].id==groups[j].group_id){
                                op+=arrGroup[k].group_name+'</br>';
                            }
                        }
                    }
                }
                lecturerName = '<font style="color:red"><b>Not Assigned</b></font>';
                for (var t = 0; t < lecturer.length; t++) {
                    if (data[i].lecturer_id==lecturer[t].users_id){
                        lecturerName = lecturer[t].name;
                    }
                }
                op +=  '<b>Lecturer</b> :<br/>' + lecturerName + '</td>';
                op += '<td>';
                if (data[i].status==0){
                    op += '<button type="button" class="btn bg-maroon addSpace" data-id="' + data[i].id + '" style="margin-top: : 10px; margin-bottom: 10px;">Space</button><br/>';
                }
                op += populateRoom(data[i].prefer_room) + '</td>';
                op += '<td class="text-center">' + populateSlot(data[i].id,data[i].prefer_start_time,data[i].prefer_end_time,disable) + '</td>';
                op += '<td>' + populateDay(data[i].id,data[i].prefer_day,disable) + '</td>';
                op += '<td>' + populateConstraint(data[i].id,data[i].block_slot,data[i].same_day,disable);
                op += populatePriority(data[i].id,data[i].priority) + '</td>';
                // op += '<td>';
                // if (data[i].status==0){
                //     op += '<button type="button" class="btn bg-green addClashSubject" data-id="' + data[i].id + '" style="margin-top: : 10px; margin-bottom: 10px;">Class</button><br/>';
                // }
                // op += '</td>';
                op += '<td class="text-center">' + status + '<br/>' + reason + '</td>';
                op += btn;
                op += '</tr>';
            }

            op += '</tbody></table></div>';
            $('#divConstraint').html(op);
            $('#spanRecord').html("Information for " + recordCount + " record(s).");
            $("#divFetch").hide();
        }

        function populatePriority(id,priority){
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

        function populateRoom(room){
            op = '';
            if (room==null){
                return op;
            }
            var arr = room.split(",");

            op = '<ul style="padding:0px">';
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

        function checkSubject(){
            for (var i=0; i<arrCourse.length; i++){
                $("#cmbSubject1").children("option").each(function(){
                    objhtml = "";
                    var $this = $(this);

                    if (arrCourse[i].subject_id==$this.val()){
                        objhtml = "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                        this.remove();
                        $("#cmbSubject2").append(objhtml);
                    }
                });
            }
        }

        function removeCombineSubject(x,y){
            param = {'group':x, 'id':y};

            $.ajax({
                url: '{{ route('timetable.removeCombineSubject') }}',
                data: param,
                type:'GET',
                success: function(data) {
                    populateSubject(data,0);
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

        $(document).ready(function() {
            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            $(document).on('click','#chkUnslot', function(){
                $("#divFetch").show();
                setTimeout(function(){
                    if($('#chkUnslot').prop('checked')){
                        populateSubject(arrCourse,1);
                    } else {
                        populateSubject(arrCourse,0);
                    }
                }, 3000);
            });

            $(document).on('click','.syncSubject', function(){
                var id = $(this).data("id");
                $.ajax({
                    url: '{{ route('timetable.syncSubject') }}',
                    data: {"id": id},
                    dataType:'JSON',
                    type:'POST',
                    success: function(data) {
                        arrCourse = data.data;
                        populateSubject(arrCourse,0);
                        toastr.success('Successfully sync course!', 'Success');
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

            $(document).on('click','.syncGroup', function(){
                var id = $(this).data("id");
                $.ajax({
                    url: '{{ route('timetable.syncGroup') }}',
                    data: {"id": id},
                    dataType:'JSON',
                    type:'POST',
                    success: function(data) {
                        arrCourse = data.data;
                        populateSubject(arrCourse,0);
                        toastr.success('Successfully sync Group!', 'Success');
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

            $(document).on('click','.removeCourse', function(){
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
                            url: '{{ route('timetable.deleteCourse') }}',
                            data: {"id": id},
                            dataType:'JSON',
                            type:'POST',
                            success: function(data) {
                                populateSubject(data,0);
                                toastr.success('Successfully remove course!', 'Success');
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
                    toastr.error('Course not removed.', 'Canceled!');
                });
            });

            $(document).on('click','.unslotCourse', function(){
                var id = $(this).data("id");
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, unslot this class!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('timetable.unslotCourse') }}',
                            data: {"id": id},
                            dataType:'JSON',
                            type:'POST',
                            success: function(data){
                                populateSubject(data.data,0);
                                toastr.success('Successfully unslot class!', 'Success');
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
                    toastr.error('Course not removed.', 'Canceled!');
                });
            });

            $(document).on('change','.pstart', function(){
                var id = $(this).data("id");
                $.ajax({
                    url: '{{ route('timetable.preferStart') }}',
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
                    url: '{{ route('timetable.preferEnd') }}',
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

            $(document).on('change','.spriority', function(){
                var id = $(this).data("id");
                $.ajax({
                    url: '{{ route('timetable.setpriority') }}',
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

            $(document).on('change','.sameday', function(){
                var id = $(this).data("id");
                var daysame = 'N';
                if($(this).prop('checked')){
                    daysame = 'Y';
                }
                $.ajax({
                    url: '{{ route('timetable.sameday') }}',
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
                    url: '{{ route('timetable.blockslot') }}',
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

            $(document).on('click','.addAllSubject', function(){
                $("input:checkbox[name=lstSubject]").each(function(){
                    if(!$(this).prop('checked')){
                        $(this).prop('checked',true);
                        addSubject(this);
                    }
                });
                toastr.success('Successfully add all courses!.', 'Success!');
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
                                addSubject(this);
                            }
                        });
                        toastr.success('Successfully remove all courses!.', 'Success!');
                    }
                }).catch(function(){
                    toastr.error('Course not removed.', 'Canceled!');
                });

            });

            $('body').on('click','.addCombineSubject',function () {
                var id = $(this).data("id");
                $.get('/admin/timetable/searchCombineSubject/' + encodeURI(id),function (data) {
                    $('#addMdl_body1').html(data);
                    $('#addMdl1').modal('show');
                });
            });

            $('body').on('click','#submitMdl1',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);
                $.ajax({
                    type : 'POST',
                    url : '{{ route('timetable.addCombineSubject') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        $('#addMdl1').modal('hide');
                        populateSubject(data,0);
                        toastr.success('Successfully add combine course', 'Success!');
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

            $('body').on('click','.addTemplate',function () {
                var id = $(this).data("id");
                $.get('/admin/timetable/addTemplateModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body2').html(data);
                    $('#addMdl2').modal('show');
                });
            });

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

            $('body').on('click','.addSpace',function () {
                var id = $(this).data("id");
                $.get('/admin/timetable/addSpaceModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                });
            });

            $('body').on('click','#submitMdl',function () {
                $('#submitMdl').attr("disabled", true);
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
                        $("#divUpdateSpace").show();
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('timetable.preferroom') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                $('#submitMdl').attr("disabled", true);
                                $("#divUpdateSpace").hide();
                                $('#addMdl_body').html('');
                                $('#addMdl').modal('hide');
                                arrCourse = data.data;
                                populateSubject(arrCourse, 0);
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
                    toastr.error('Lecturer not added.', 'Canceled!');
                });
            });

            $('.editTimetable').click(function(event){
                event.preventDefault();
                $(this).attr("disabled", true);
                $('.addGroup').attr("disabled", true);
                var fd = new FormData($("#editTimetableForm")[0]);

                $("#cmbSubject2").children("option").each(function(){
                    var $this = $(this);
                    fd.append('lstSubject[]', $(this).val());
                });

                var arrRoom = document.getElementsByName('lstSpace');
                var listRoom = Array.prototype.slice.call(arrRoom);
                listRoom.forEach(function (value, index, ar){
                    if($(value).prop('checked')){
                        fd.append('lstRooms[]', $(value).val());
                    }
                });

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
                            url: '{{ route('timetable.update',encrypt($timetables->timetables_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            beforeSend: function(){
                                $('#processMdl').modal('show');
                            },
                            success: function(response) {
                                //toastr.success('Successfully update timetable','Success');
                                $('#processMdl').modal('hide');
                                $('.editTimetable').attr("disabled", false);
                                $('.addGroup').attr("disabled", false);
                                window.location.href = '{{ route('timetable.view') }}';
                            },
                            error: function(jqXhr, json, errorThrown){
                                $('#processMdl').modal('hide');
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value)
                                {
                                    setTimeout(function() {
                                        toastr.options = {
                                        closeButton: true,
                                        progressBar: true,
                                        showMethod: 'slideDown',
                                        positionClass : 'toast-bottom-right',
                                        timeOut: 6000
                                        };
                                        toastr.error(value);
                                    }, 100);
                                });
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Data not updated.', 'Canceled!');
                });
            });

            $('.addGroup').click(function(event){
                event.preventDefault();
                $(this).attr("disabled", true);
                var fd = new FormData($("#editTimetableForm")[0]);
                $("#cmbSubject2").children("option").each(function(){
                    var $this = $(this);
                    fd.append('lstSubject[]', $(this).val());
                });

               swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, add it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('timetable.updategroup',encrypt($timetables->timetables_id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                $('.addGroup').attr("disabled", false);
                                if (response.newClass==0){
                                    toastr.error('No new class to be added', 'Notification!');
                                } else {
                                    window.location.href = '{{ route('timetable.edit',encrypt($timetables->timetables_id)) }}';
                                }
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
                                        timeOut: 6000
                                        };
                                        toastr.error(value);
                                    }, 100);
                                });
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Data not updated.', 'Canceled!');
                });
            });
        });
    </script>
@endsection
