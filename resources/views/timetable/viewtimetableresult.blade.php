@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-calendar',
    'title' => 'View Schedule',
    'subtitle' => 'View the generated timetable schedule for rooms, courses and classes.',
    'chips' => ['Timetable Management' => 'fa fa-calendar-o'],
])
@endsection
@section('content')
<style type="text/css">
    .thstyle {
        text-align: center;
    }

    .dvstyle {
        padding: 4px;
        text-align: center;
        border-style: solid;
        margin: 1px;
        font-size: 11.5px;
        font-weight: bold;
        line-height: 1.3;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .timetable-legend {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px 18px;
        margin: 0 0 16px;
        padding: 10px 12px;
        border: 1px solid #eef1f6;
        border-radius: 10px;
        background: #fafbfd;
    }

    .timetable-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475467;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .timetable-legend-swatch {
        display: inline-block;
        width: 26px;
        height: 16px;
        border-radius: 3px;
        flex: 0 0 auto;
    }

    .timetable-scroll {
        --slot-width: 80px;
        --day-width: 92px;
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #e5eaf2;
        border-radius: 10px;
        background: #fff;
    }

    .timetable-scroll:focus {
        outline: 2px solid #3a57e8;
        outline-offset: 2px;
    }

    #divSchedular .timetable-grid {
        width: calc(var(--day-width) + var(--slot-count) * var(--slot-width));
        min-width: 100%;
        margin: 0;
        border-collapse: collapse;
        table-layout: fixed;
    }

    #divSchedular .timetable-grid col.timetable-day-col {
        width: var(--day-width);
    }

    #divSchedular .timetable-grid col.timetable-slot-col {
        width: var(--slot-width);
    }

    #divSchedular .timetable-grid > thead > tr > th {
        position: sticky;
        top: 0;
        z-index: 3;
        padding: 8px 4px;
        background: #f8f9fc;
        color: #5a6480;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
    }

    #divSchedular .timetable-grid > tbody > tr > th,
    #divSchedular .timetable-grid > tbody > tr > td {
        padding: 4px;
        border: 1px solid #dfe5ef;
        vertical-align: top;
    }

    #divSchedular .timetable-grid > thead > tr > th:first-child,
    #divSchedular .timetable-grid > tbody > tr > th:first-child {
        position: sticky;
        left: 0;
        z-index: 2;
        width: var(--day-width);
        min-width: var(--day-width);
        background: #f8f9fc;
        box-shadow: 2px 0 4px rgba(32, 45, 80, 0.06);
    }

    #divSchedular .timetable-grid > thead > tr > th:first-child {
        z-index: 4;
    }

    #divSchedular .timetable-grid > tbody > tr > th:first-child {
        padding-top: 12px;
        color: #344054;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
        vertical-align: top;
    }

    .timetable-scroll-hint {
        display: none;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin: 0 0 10px;
        color: #7a8699;
        font-size: 11px;
        font-weight: 600;
    }

    .timetable-scroll-hint.is-visible {
        display: flex;
    }

    @media (max-width: 767px) {
        .timetable-scroll {
            --slot-width: 68px;
            --day-width: 74px;
        }

        .timetable-legend {
            justify-content: flex-start;
            gap: 6px 12px;
            padding: 8px 10px;
        }

        .timetable-legend-item {
            font-size: 11px;
        }

        .timetable-legend-swatch {
            width: 20px;
            height: 13px;
        }

        #divSchedular .timetable-grid > thead > tr > th,
        #divSchedular .timetable-grid > tbody > tr > td {
            padding: 5px;
        }

        #divSchedular .timetable-grid > tbody > tr > th:first-child {
            font-size: 11px;
        }

        .dvstyle {
            padding: 4px;
            margin: 1px;
            font-size: 11px;
        }
    }
</style>
<div class="row">
	<div class="col-md-12 hope-preset-page">
		<div class="box box-primary hope-preset-card">
			<div class="box-header hope-card-head">
				<div>
					<h3 class="box-title"><i class="fa fa-calendar"></i> Schedule preview</h3>
					<p class="hope-card-subtitle">Generated timetable layout with room, course, activity, group and lecturer details.</p>
				</div>
				<span class="hope-preset-badge"><i class="fa fa-eye"></i> Schedule</span>
			</div>
			<div class="box-body hope-preset-body hope-scheduler-body">
				<div class="row" id="divSchedular">
					<div class="col-md-12">
                        <div class="timetable-legend" aria-label="Schedule legend">
                            <span class="timetable-legend-item"><span class="timetable-legend-swatch" style="background-color:blue"></span>Room Code</span>
                            <span class="timetable-legend-item"><span class="timetable-legend-swatch" style="background-color:brown"></span>Course Name</span>
                            <span class="timetable-legend-item"><span class="timetable-legend-swatch" style="background-color:black"></span>Class Activity</span>
                            <span class="timetable-legend-item"><span class="timetable-legend-swatch" style="background-color:darkgreen"></span>Group Name</span>
                            <span class="timetable-legend-item"><span class="timetable-legend-swatch" style="background-color:indigo"></span>Lecturer Name</span>
                        </div>
                        <p class="timetable-scroll-hint" id="timetableScrollHint"><i class="fa fa-arrows-h"></i> Scroll sideways to see all times.</p>
                        <div class="timetable-scroll" id="timetableScroll" tabindex="0" role="region" aria-label="Timetable schedule. Scroll sideways to see all times.">
                            <div id="mainResult"></div>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection
@section('scripts')
<script type="text/javascript">
    var arrClasses = {!! json_encode($classes->toArray(), JSON_HEX_TAG) !!};
    var arrRoom = {!! json_encode($rooms->toArray(), JSON_HEX_TAG) !!};
    var arrSubject = {!! json_encode($subjects->toArray(), JSON_HEX_TAG) !!};
    var arrActivity = {!! json_encode($activities->toArray(), JSON_HEX_TAG) !!};
    var arrLecturer = {!! json_encode($lecturers->toArray(), JSON_HEX_TAG) !!};
    var arrGroup = {!! json_encode($groups->toArray(), JSON_HEX_TAG) !!};
    var slots = {!! json_encode($slots->toArray(), JSON_HEX_TAG) !!};
    var cday = {!! json_encode($tdays->toArray(), JSON_HEX_TAG) !!};
    var arrdatas = {!! json_encode($records) !!};
    // console.log(allSlot);
    // console.log(slots);
    // console.log(cday);
    // console.log(arrdata);
    // console.log(arrClasses);
    // console.log(arrGroup);
    // console.log(arrRoom);
    // console.log(arrSubject);
    // console.log(arrLecturer);
    // console.log(oColor);
    // var processData = [];
    // var tempData = [];
    // console.log(arrdatas);

    //DisplayData();
    generateResultBaru();

    function generateResultBaru(){
        var result = '';
        var classes = '';
        var cont = true;
        var endSlot = '', arr, col=0;
        var start='', end='', contDay=true;
        var x=0;        
        var c = 0;
        // console.log(arrdata);
        result += '<table class="timetable-grid" cellspacing="0" cellpadding="0" border="0" style="--slot-count:' + slots.length + '">';
        result += '<colgroup><col class="timetable-day-col">';
        for (var j=0; j<slots.length; j++){
            result += '<col class="timetable-slot-col">';
        }
        result += '</colgroup>';
        result += '<thead><tr>';
        result += '<th>Day / Time</th>';
        for (var j=0; j<slots.length; j++){
            result += '<th>' + (slots[j].start_time).substring(0,5) + '<br/>' + (slots[j].end_time).substring(0,5) + '</th>';
        }
        result += '</tr></thead><tbody>';
        var rowCount = 0;
        var arrRow = [];
        var objRow = 'rowspan="1"';
        for (var d=0; d<cday.length; d++){
            contDay=true;
            x=0;
            result += '<tr><th class="thstyle" id="th' + cday[d].name + '" ' + objRow + '>' + cday[d].name + '</th>';
            while (contDay==true){                
                cont = true;
                for (var j=0; j<slots.length; j++){
                    if (cont==true){
                        col=0;
                        classes = getClassDetail(cday[d].id,slots[j].id);
                        if (classes==''){
                            result += '<td>&nbsp;</td>';
                        } else {    
                            arr = classes.split('||');
                            start = slots[j].start_time;
                            endSlot = arr[5];

                            if (endSlot==slots[j].id){
                                end = slots[j].end_time;
                                result += '<td>'
                                result += '<div class="dvstyle" style="background-color: white">';
                                result += '<font style="color:red" title="Time">' + start.substring(0,5) + ' - ' + end.substring(0,5) + '</font><br>';
                                result += '<font style="color:brown" title="Course Name">' + arr[0] + '</font><br>';
                                result += '<font style="color:black" title="Class Activity">' + arr[1] + '</font><br>';
                                result += '<font style="color:darkgreen" title="Group Name">' + arr[2] + '</font><br>';
                                result += '<font style="color:indigo" title="Lecturer Name">' + arr[3] + '</font><br>';
                                result += '<font style="color:blue" title="Room Code">' + arr[4] + '</font><br>';
                                result += '</div></td>';
                                classes='';
                                cont = true;
                            } else {
                                col=1;
                                cont = false;
                            }
                        }
                    } else {
                        col++;
                        if (slots[j].id==endSlot){                                
                            cont = true;
                            end = slots[j].end_time;
                            result += '<td colspan="' + col  + '">'
                            result += '<div class="dvstyle" style="background-color: white">';
                            result += '<font style="color:red" title="Time">' + start.substring(0,5) + ' - ' + end.substring(0,5) + '</font><br>';
                            result += '<font style="color:brown" title="Course Name">' + arr[0] + '</font><br>';
                            result += '<font style="color:black" title="Class Activity">' + arr[1] + '</font><br>';
                            result += '<font style="color:darkgreen" title="Group Name">' + arr[2] + '</font><br>';
                            result += '<font style="color:indigo" title="Lecturer Name">' + arr[3] + '</font><br>';
                            result += '<font style="color:blue" title="Room Code">' + arr[4] + '</font><br>';
                            result += '</div></td>';
                            classes='';
                            col=0;
                        }
                    }
                }
                result += '</tr>';
                contDay = checkDayNotProcess(cday[d].id);

                x++;
                if (contDay==true){
                    result += '<tr>';
                }
            }
            arrRow.push('th' + cday[d].name + ',' + x);
        }        
        result += '</tbody>';
        result += '</table><br><br>';
        $("#mainResult").html(result);
        for (var r=0; r<arrRow.length; r++){
            var arr = arrRow[r].split(',');
            document.getElementById(arr[0]).rowSpan = arr[1]; 
        }
        updateTimetableScrollHint();
    }

    function updateTimetableScrollHint(){
        var scroller = document.getElementById('timetableScroll');
        var hint = document.getElementById('timetableScrollHint');
        if (!scroller || !hint) return;
        hint.classList.toggle('is-visible', scroller.scrollWidth > scroller.clientWidth + 1);
    }

    window.addEventListener('resize', updateTimetableScrollHint);

    function checkDayNotProcess(dayID){
        var arrdata = arrdatas[0];
        for (var e=0; e<arrdata.length; e++){
            if (arrdata[e].day_id==dayID){
                return true;
            }
        }

        return false;
    }

    function getStudentGroup(id){
        var result = '';
        for (var g=0; g<arrGroup.length; g++){
            if (arrGroup[g].class_id==id){
                if (result==''){
                    result = arrGroup[g].groups.group_name;
                } else {
                    result += '<br>' + arrGroup[g].groups.group_name;
                }
            }
        }
        return result;
    }

    function getSubject(id){
        var result = '';
        for (var g=0; g<arrSubject.length; g++){
            if (arrSubject[g].id==id){
                result = arrSubject[g].subject_code;
                break;
            }
        }
        return result;
    }

    function getRoom(id){
        var result = '';
        for (var g=0; g<arrRoom.length; g++){
            if (arrRoom[g].id==id){
                result = arrRoom[g].code;
                break;
            }
        }
        return result;
    }

    function getLecturer(id){
        var result = '';
        for (var g=0; g<arrLecturer.length; g++){
            if (arrLecturer[g].users_id==id){
                result = arrLecturer[g].name;
                break;
            }
        }
        return result;
    }

    function getActivity(id){
        var result = '';
        for (var g=0; g<arrActivity.length; g++){
            if (arrActivity[g].id==id){
                result = arrActivity[g].name;
                break;
            }
        }
        return result;
    }

    function getClass(id){
        var result = '';
        for (var g=0; g<arrClasses.length; g++){
            if (arrClasses[g].id==id){
                result = arrClasses[g].classes_code;
                break;
            }
        }
        return result;
    }

    function getClassDetail(dayID,slotID){
        var found = false;
        var process = false;
        var classID = '', slot = '', subject = '', room = '', endSlot = '', tempSlot = '', diff=0, student='', courseID='';
        var compareData = '', result = '';
        
        // console.log('----------------Start Loop-----------------------')
        // console.log('Day : ' + dayID + ' Slot : ' + slotID);
        var arrdata = arrdatas[0];
        for (var e=0; e<arrdata.length; e++){ 
            if (Number(arrdata[e].day_id)==Number(dayID) && Number(arrdata[e].slot_id)==Number(slotID)){
                courseID = arrdata[e].timetable_courses_id;
                classID = arrdata[e].group_id;
                slot = arrdata[e].slot_id;                        
                subject = arrdata[e].subject_id;
                room = arrdata[e].room_id;
                lecturer = arrdata[e].lecturer_id;
                activity = arrdata[e].class_activity_id;
                endSlot = arrdata[e].endslot;
                arrdata.splice(e,1);
                // console.log('Found first data at ' + e);                    
                break;         
            }
        }

        if (classID!=''){
            result = getSubject(subject) + '||' + getActivity(activity) + '||' + getStudentGroup(classID) + '||' + getLecturer(lecturer) + '||' + getRoom(room) + '||' + endSlot;            
            // console.log(result);            
        }

        // console.log('----------------End Loop-----------------------')
        
        return result;
    }
</script>
@endsection