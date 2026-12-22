@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Timetable',
    'subtitle' => 'Update timetable details, generation criteria, spaces and constraints.',
    'chips' => [
        'Timetable Management' => 'fa fa-calendar-o',
        'Edit existing timetable' => 'fa fa-pencil',
    ],
])
@endsection
@section('content')
@include('timetable.partials.editTimetableStyles')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif       
    <div class="col-md-12 hope-preset-page te-page">
        @include('timetable.partials.editTimetableOverview')
        <div class="box box-primary hope-preset-card te-section" id="te-basics">
            <div class="box-header hope-card-head">
                <div class="te-section-head">
                    <span class="te-section-icon"><i class="fa fa-calendar"></i></span>
                    <div>
                        <h3 class="te-section-title">Timetable profile</h3>
                        <p class="te-section-subtitle">Name, description, academic placement and active dates.</p>
                    </div>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit timetable</span>
            </div>
        	<form role="form" id="editTimetableForm">
        	@csrf
            <div class="box-body hope-preset-body">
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
        
        <div class="box box-warning hope-preset-card te-section" id="te-details">
            <div class="box-body hope-preset-body">
                <div class="te-section-head te-section-head-inline">
                    <span class="te-section-icon"><i class="fa fa-graduation-cap"></i></span>
                    <div>
                        <h3 class="te-section-title">Academic placement</h3>
                        <p class="te-section-subtitle">Choose the session, campus and faculty, then confirm the active date range.</p>
                    </div>
                </div>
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

        <div class="box box-success hope-preset-card te-section" id="te-criteria">
            <div class="box-body hope-preset-body">
                <div class="te-section-head te-section-head-inline">
                    <span class="te-section-icon"><i class="fa fa-sliders"></i></span>
                    <div>
                        <h3 class="te-section-title">Generation criteria</h3>
                        <p class="te-section-subtitle">Tune how the scheduler rotates days, times and rooms. Locked once classes are scheduled.</p>
                    </div>
                </div>
                <div class="te-criteria-grid">
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkSpace" name="chkSpace" {{$slotedCount>0? 'disabled':''}} {{$timetables->slotspace==1? 'checked':''}}>
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Slot to space</strong><small>Place each class into a room that fits its slot and capacity.</small></span>
                    </label>
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkRandomDay" name="chkRandomDay" {{$slotedCount>0? 'disabled':''}} {{$timetables->randomday==1? 'checked':''}}>
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Random day slotting</strong><small>Shuffle candidate days for more varied weekly layouts.</small></span>
                    </label>
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkRandomTime" name="chkRandomTime" {{$slotedCount>0? 'disabled':''}} {{$timetables->randomtime==1? 'checked':''}}>
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Random time slotting</strong><small>Shuffle time slots instead of rotating them in order.</small></span>
                    </label>
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkRandomSpace" name="chkRandomSpace" {{$slotedCount>0? 'disabled':''}} {{$timetables->randomspace==1? 'checked':''}}>
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Random space slotting</strong><small>Shuffle eligible rooms when assigning preferred spaces.</small></span>
                    </label>
                </div>
            </div>
        </div>

        <div class="box box-info hope-preset-card te-section" id="te-spaces">
            <div class="box-body hope-preset-body">
                <div class="te-section-head te-section-head-inline">
                    <span class="te-section-icon"><i class="fa fa-building-o"></i></span>
                    <div>
                        <h3 class="te-section-title">Timetable spaces</h3>
                        <p class="te-section-subtitle">Choose the rooms the scheduler may use. Search, filter, or select rooms by building and level.</p>
                    </div>
                </div>
                <div class="te-space-toolbar">
                    <div class="te-search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="teSpaceSearch" placeholder="Search building, level or room..." autocomplete="off">
                    </div>
                    <button type="button" class="te-chip-btn" id="teSelectAllSpaces"><i class="fa fa-check-square-o"></i> Select all</button>
                    <button type="button" class="te-chip-btn" id="teClearAllSpaces"><i class="fa fa-square-o"></i> Clear all</button>
                    <span class="te-space-counts"><strong id="teRoomSelectedCount">{{ $teRoomSelected ?? 0 }}</strong>/<span id="teRoomTotalCount">{{ $teRoomTotal ?? 0 }}</span> rooms selected</span>
                </div>
                <div class="te-space-tree" id="dvSpace">
                    {!! $spaces !!}
                </div>
            </div>
        </div>

        <div class="box box-danger hope-preset-card te-section" id="te-constraints">
            <div class="box-body hope-preset-body">
                <div class="te-section-head te-section-head-inline te-constraints-head">
                    <div class="te-head-left">
                        <span class="te-section-icon"><i class="fa fa-tasks"></i></span>
                        <div>
                            <h3 class="te-section-title">Course constraints</h3>
                            <p class="te-section-subtitle">Fine-tune each class with preferred space, time window, days, priority and hard rules. Changes save instantly.</p>
                        </div>
                    </div>
                    <label class="te-inline-switch">
                        <input type="checkbox" id="chkUnslot" name="chkUnslot">
                        <span class="te-switch sm"></span>
                        <span>Show unslotted only</span>
                    </label>
                </div>
                <div class="te-course-toolbar">
                    <div class="te-search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="teCourseSearch" placeholder="Search course, class, lecturer..." autocomplete="off">
                    </div>
                    <div class="te-filter-group" role="group" aria-label="Filter courses">
                        <button type="button" class="te-filter-btn active" data-filter="all">All <span class="te-filter-count" data-count="all">0</span></button>
                        <button type="button" class="te-filter-btn" data-filter="pending">Pending <span class="te-filter-count" data-count="pending">0</span></button>
                        <button type="button" class="te-filter-btn" data-filter="scheduled">Scheduled <span class="te-filter-count" data-count="scheduled">0</span></button>
                        <button type="button" class="te-filter-btn" data-filter="unslotted">Unslotted <span class="te-filter-count" data-count="unslotted">0</span></button>
                    </div>
                    <span class="te-visible-count" id="spanRecord">&nbsp;</span>
                </div>
                <div class="te-loading" id="divFetch">
                    <span class="te-spinner"></span>
                    <span>Updating course list...</span>
                </div>
                <div id="divConstraint"></div>
                <div class="te-empty-state te-hidden" id="teNoResults">
                    <i class="fa fa-search"></i>
                    <strong>No classes match your filters</strong>
                    <span>Try a different search or reset the filter.</span>
                </div>
            </div>
        </div>

        <div class="row te-action-row">
            <div class="col-md-12 form-group te-action-col">
                <div class="te-action-bar">
                    <div class="te-action-note">
                        <i class="fa fa-lightbulb-o"></i>
                        <span>@if($slotedCount > 0) Core fields are locked. Adjust constraints or unslot classes, then generate from the timetable list. @else Review the profile and criteria, then save or add missing classes. @endif</span>
                    </div>
                    <div class="te-action-buttons">
                        <button type="submit" class="btn te-btn-soft addGroup"><i class="fa fa-plus"></i> Add missing classes</button>
                        @if ($slotedCount==0)
                            <button type="submit" class="btn te-btn-primary editTimetable"><i class="fa fa-save"></i> Save changes</button>
                        @endif
                        <a href="{{ route('timetable.edit',encrypt($timetables->timetables_id)) }}" class="btn te-btn-outline"><i class="fa fa-refresh"></i> Reset</a>
                        <a href="{{ route('timetable.view') }}" class="btn te-btn-outline"><i class="fa fa-close"></i> Cancel</a>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<div id="addMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-search', 'titleId' => 'addMdlHeader', 'title' => 'Search Space', 'subtitle' => 'Choose a preferred room for this course.'])
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <div class="col-xs-12 text-center hope-modal-inline-loader" id="divUpdateSpace">
                    <button type="button" class="btn btn-default btn-lrg ajax hope-modal-loader-btn" title="Redirecting">
                        <i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Updating prefer space in progress, please wait  ...
                    </button>
                </div>
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

<div id="addMdl1" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-object-group', 'titleId' => 'addMdlHeader', 'title' => 'Combine Course', 'subtitle' => 'Choose courses to combine with this class.'])
            <div class="modal-body" id="addMdl_body1">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl1" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

<div id="addMdl2" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-calendar', 'titleId' => 'addMdlHeader', 'title' => 'Prefer Template', 'subtitle' => 'Select a preferred timetable template.'])
            <div class="modal-body" id="addMdl_body2">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl2" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<div id="processMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-xs-12 text-center hope-modal-loader" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax hope-modal-loader-btn">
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
            var op = '<div class="te-time-range"><div class="te-mini-field"><span class="te-mini-label">Earliest</span>';
            op += '<select class="form-control input-sm pstart" data-id="' + id + '" ' + disable + '>';
            op += '<option>-</option>';
            for (var i=0; i<slot.length; i++){
                chk = '';
                if (ptime==slot[i].start_time){
                    chk = 'selected';
                }
                op += '<option value="' + slot[i].start_time + '" '+ chk +'>' + slot[i].start_time + '</option>';
            }
            op += '</select></div>';

            ptime = '';
            if (etime!=null){
                ptime = etime;
            }

            op += '<span class="te-time-sep"><i class="fa fa-long-arrow-right"></i></span><div class="te-mini-field"><span class="te-mini-label">Latest</span>';
            op += '<select class="form-control input-sm pend" data-id="' + id + '" ' + disable + '>';
            op += '<option>-</option>';
            for (var i=0; i<slot.length; i++){
                chk = '';
                if (ptime==slot[i].start_time){
                    chk = 'selected';
                }
                op += '<option value="' + slot[i].start_time + '" '+ chk +'>' + slot[i].start_time + '</option>';
            }
            op += '</select></div></div>';
            return op;
        }

        function populateDay(id,sday,disable){
            var arr = [];
            if (sday!=null){
                arr = sday.split(',');
            }
            var op = '<div class="te-day-grid">';
            var chk = '';
            for (var i=0; i<cday.length; i++){
                chk = '';
                for (var x=0;x<arr.length;x++){
                    if (parseInt(arr[x])===parseInt(cday[i].id)){
                        chk = 'checked';
                    }
                }
                op += '<label class="te-day-chip"><input type="checkbox" ' + disable + ' name="lstDay' + id + '" onclick="setDay(' + id + ')" value="' + cday[i].id + '" ' + chk + '><span>' + cday[i].name + '</span></label>';
            }
            op += '</div>';
            return op;
        }

        function populateConstraint(id,a,b,disable){
            var op = '<div class="te-rule-list">';
            var chk1 = '';
            var chk2 = '';
            if (a=="Y") { chk1 = 'checked'; }
            if (b=="Y") { chk2 = 'checked'; }
            op += '<label class="te-rule-switch"><input type="checkbox" name="blockslot[]" ' + disable + ' ' + chk1 + ' data-id="' + id + '" class="blockslot"><span class="te-switch sm"></span><span>Blocked slot</span></label>';
            op += '<label class="te-rule-switch"><input type="checkbox" name="sameday[]" ' + disable + ' ' + chk2 + ' data-id="' + id + '" class="sameday"><span class="te-switch sm"></span><span>Same day</span></label>';
            op += '</div>';
            return op;
        }

        function populateSubject(data, slot){
            var onlyUnslotted = parseInt(slot) === 1;
            var cards = '';
            for (var i=0; i<data.length; i++){
                var status = 'pending';
                var statusLabel = 'Pending';
                var badgeClass = 'te-badge-pending';
                var disable = '';
                var actions = '';
                var courseId = data[i].id;
                if (parseInt(data[i].status)===0){
                    if (data[i].reason!=null){
                        status = 'unslotted';
                        statusLabel = 'Unslotted';
                        badgeClass = 'te-badge-unslotted';
                    }
                    actions = '<button type="button" class="btn btn-sm te-btn te-btn-ghost syncSubject" data-id="' + courseId + '" title="Copy this configuration to all ' + data[i].subject_name + ' classes"><i class="fa fa-copy"></i> Copy by course</button>'
                        + '<button type="button" class="btn btn-sm te-btn te-btn-ghost syncGroup" data-id="' + courseId + '" title="Copy this configuration to the same student group"><i class="fa fa-copy"></i> Copy by group</button>'
                        + '<button type="button" class="btn btn-sm te-btn te-btn-danger removeCourse" data-id="' + courseId + '"><i class="fa fa-trash-o"></i> Remove</button>';
                } else {
                    status = 'scheduled';
                    statusLabel = 'Scheduled';
                    badgeClass = 'te-badge-scheduled';
                    disable = 'disabled';
                    actions = '<button type="button" class="btn btn-sm te-btn te-btn-warning unslotCourse" data-id="' + courseId + '"><i class="fa fa-undo"></i> Unslot class</button>';
                }
                var reasonHtml = '';
                if (data[i].reason!=null){
                    reasonHtml = '<div class="te-reason"><i class="fa fa-exclamation-triangle"></i><span>' + data[i].reason + '</span></div>';
                }
                var groupHtml = '';
                var groupFound = false;
                for (var j = 0; j < groups.length; j++) {
                    if(groups[j].class_id == data[i].class_id){
                        for (var k = 0; k < arrGroup.length; k++) {
                            if(arrGroup[k].id==groups[j].group_id){
                                groupHtml += '<span class="te-meta-tag">' + arrGroup[k].group_name + '</span>';
                                groupFound = true;
                            }
                        }
                    }
                }
                if (!groupFound){
                    groupHtml = '<span class="te-muted">No student group</span>';
                }
                var lecturerName = '';
                for (var t = 0; t < lecturer.length; t++) {
                    if (data[i].lecturer_id==lecturer[t].users_id){
                        lecturerName = lecturer[t].name;
                    }
                }
                var lecturerHtml = lecturerName
                    ? '<span class="te-meta-tag"><i class="fa fa-user-o"></i> ' + lecturerName + '</span>'
                    : '<span class="te-meta-tag te-unassigned"><i class="fa fa-user-o"></i> Not assigned</span>';
                var spaceBtn = parseInt(data[i].status)===0
                    ? '<button type="button" class="btn btn-sm te-btn te-btn-space addSpace" data-id="' + courseId + '"><i class="fa fa-building"></i> Choose space</button>'
                    : '';
                var statusHint = status === 'scheduled' ? 'Class is currently scheduled.' : (status === 'unslotted' ? 'Needs attention before generation.' : 'Ready for generation.');
                cards += '<article class="te-course-card" data-status="' + status + '" data-slotted="' + (parseInt(data[i].status)===0 ? '0' : '1') + '">';
                cards += '<div class="te-course-top"><div class="te-course-identity"><span class="te-course-code">' + data[i].subject_code + '</span><div><h4 class="te-course-name">' + data[i].subject_name + '</h4><div class="te-course-meta"><span class="te-meta-tag"><i class="fa fa-tag"></i> ' + data[i].name + '</span><span class="te-meta-tag"><i class="fa fa-users"></i> ' + data[i].classes_name + '</span><span class="te-meta-tag"><i class="fa fa-user-plus"></i> Capacity ' + data[i].group_capacity + '</span>' + groupHtml + lecturerHtml + '</div></div></div><span class="te-badge ' + badgeClass + '"><i class="fa fa-circle"></i> ' + statusLabel + '</span></div>';
                cards += reasonHtml;
                cards += '<div class="te-course-grid">';
                cards += '<section class="te-course-panel"><div class="te-panel-label"><i class="fa fa-building-o"></i> Preferred space</div>' + spaceBtn + populateRoom(data[i].prefer_room) + '</section>';
                cards += '<section class="te-course-panel"><div class="te-panel-label"><i class="fa fa-clock-o"></i> Time window</div>' + populateSlot(courseId, data[i].prefer_start_time, data[i].prefer_end_time, disable) + '</section>';
                cards += '<section class="te-course-panel"><div class="te-panel-label"><i class="fa fa-calendar-o"></i> Preferred days</div>' + populateDay(courseId, data[i].prefer_day, disable) + '</section>';
                cards += '<section class="te-course-panel"><div class="te-panel-label"><i class="fa fa-sliders"></i> Rules &amp; priority</div>' + populateConstraint(courseId, data[i].block_slot, data[i].same_day, disable) + populatePriority(courseId, data[i].priority) + '</section>';
                cards += '</div>';
                cards += '<div class="te-course-foot"><span class="te-muted">' + statusHint + '</span><div class="te-course-actions">' + actions + '</div></div>';
                cards += '</article>';
            }
            if (!cards){
                cards = '<div class="te-empty-state"><i class="fa fa-calendar-o"></i><strong>No classes in this timetable yet</strong><span>Add missing classes to start building the timetable.</span></div>';
            }
            $('#divConstraint').html('<div class="te-course-list">' + cards + '</div>');
            window.teOnlyUnslotted = onlyUnslotted;
            applyCourseFilters();
            $("#divFetch").hide();
        }

        function applyCourseFilters(){
            var search = ($('#teCourseSearch').val() || '').toLowerCase().trim();
            var $active = $('.te-filter-btn.active');
            var active = $active.length ? $active.data('filter') : 'all';
            var cards = $('.te-course-card');
            var counts = { all: cards.length, pending: 0, scheduled: 0, unslotted: 0 };
            cards.each(function(){
                var s = $(this).data('status');
                if (counts[s] !== undefined) counts[s]++;
            });
            var visible = 0;
            cards.each(function(){
                var $card = $(this);
                var status = String($card.data('status'));
                var slotted = String($card.data('slotted')) === '1';
                var show = true;
                if (window.teOnlyUnslotted && slotted) show = false;
                if (active !== 'all' && status !== active) show = false;
                if (search && $card.text().toLowerCase().indexOf(search) === -1) show = false;
                $card.toggleClass('te-hidden', !show);
                if (show) visible++;
            });
            $('.te-filter-count').each(function(){
                var key = $(this).data('count');
                $(this).text(counts[key] || 0);
            });
            if (cards.length > 0){
                $('#spanRecord').text('Showing ' + visible + ' of ' + cards.length + ' classes');
            } else {
                $('#spanRecord').text('No classes');
            }
            $('#teNoResults').toggleClass('te-hidden', !(cards.length > 0 && visible === 0));
        }

        function populatePriority(id,priority){
            var chk;
            var op = '<div class="te-priority"><label class="te-mini-label" for="priority_' + id + '">Priority</label>';
            op += '<select id="priority_' + id + '" name="priority" class="form-control input-sm spriority" data-id="' + id + '">';
            for (var p=1;p<21;p++){
                chk = '';
                if (p==priority){
                    chk = 'selected';
                }
                op += '<option value="' + p + '" ' + chk + '>' + p + '</option>';
            }
            op += '</select></div>';

            return op;
        }

        function populateRoom(room){
            var op = '';
            if (room==null || room===''){
                return '<span class="te-muted">No preferred room</span>';
            }
            var arr = room.split(",");
            var items = '';
            for (var x=0;x<arr.length;x++){
                for (var y=0;y<arrRoom.length;y++){
                    if (parseInt(arrRoom[y].id)==parseInt(arr[x])){
                        items += '<li><i class="fa fa-building-o"></i> ' + arrRoom[y].name + '</li>';
                    }
                }
            }
            if (!items){
                return '<span class="te-muted">No preferred room</span>';
            }
            return '<ul class="te-room-list">' + items + '</ul>';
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
                populateSubject(arrCourse, $('#chkUnslot').prop('checked') ? 1 : 0);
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
                    $('#submitMdl').prop('disabled', false);
                    $('#divUpdateSpace').hide();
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
                                $('#submitMdl').prop("disabled", false);
                                $("#divUpdateSpace").hide();
                                var errors = jqXhr.responseJSON;
                                if (!errors || !errors.errors) {
                                    toastr.error('Failed to save preferred room. Please try again.', 'Error!');
                                    return;
                                }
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

        $(document).ready(function(){
            $('.te-subnav-link').on('click', function(e){
                e.preventDefault();
                var target = $(this).data('target');
                var $section = $('#' + target);
                $('.te-subnav-link').removeClass('active');
                $(this).addClass('active');
                if ($section.length){
                    $('html, body').animate({ scrollTop: $section.offset().top - 110 }, 350);
                }
            });
            var $sections = $('.te-section');
            function teUpdateSubnav(){
                var pos = $(window).scrollTop() + 140;
                var current = $sections.first().attr('id');
                $sections.each(function(){
                    if ($(this).offset().top <= pos) current = $(this).attr('id');
                });
                $('.te-subnav-link').removeClass('active');
                $('.te-subnav-link[data-target="' + current + '"]').addClass('active');
            }
            $(window).on('scroll', teUpdateSubnav);

            function teUpdateSpaceCount(){
                var all = $('#dvSpace input[name="lstSpace"]');
                var selected = all.filter(':checked').length;
                $('#teRoomSelectedCount').text(selected);
                $('#teRoomTotalCount').text(all.length);
            }
            function teFilterSpaces(){
                var q = ($('#teSpaceSearch').val() || '').toLowerCase().trim();
                $('#dvSpace li').each(function(){
                    var $li = $(this);
                    if (!q){ $li.removeClass('te-space-hidden'); return; }
                    var ownText = $li.clone().children('ul').remove().end().text().toLowerCase();
                    var ownMatch = ownText.indexOf(q) !== -1;
                    var childMatch = $li.find('li').filter(function(){
                        var t = $(this).clone().children('ul').remove().end().text().toLowerCase();
                        return t.indexOf(q) !== -1;
                    }).length > 0;
                    $li.toggleClass('te-space-hidden', !(ownMatch || childMatch));
                });
            }
            $('#teSpaceSearch').on('input', teFilterSpaces);
            $('#dvSpace').on('change', 'input[name="lstSpace"]', teUpdateSpaceCount);
            $('#dvSpace').on('click', 'button', function(){ setTimeout(teUpdateSpaceCount, 0); });
            $('#teSelectAllSpaces').on('click', function(){
                $('#dvSpace input[name="lstSpace"]:not(:disabled)').prop('checked', true);
                teUpdateSpaceCount();
            });
            $('#teClearAllSpaces').on('click', function(){
                $('#dvSpace input[name="lstSpace"]:not(:disabled)').prop('checked', false);
                teUpdateSpaceCount();
            });
            teUpdateSpaceCount();

            $('#teCourseSearch').on('input', applyCourseFilters);
            $('.te-filter-btn').on('click', function(){
                $('.te-filter-btn').removeClass('active');
                $(this).addClass('active');
                applyCourseFilters();
            });
        });
    </script>
@endsection
