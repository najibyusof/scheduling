@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; View Schedule</span>
    </h1>
@endsection
@section('content')
<style type="text/css">
    .thstyle {
        text-align: center;
    }

    .dvstyle {
        padding: 5px 5px 5px 5px;
        text-align: center;
        border-style: solid;
        margin: 2px 2px 2px 2px;
        font-weight: bold;
    }
</style>
<div class="row">
	<div class="col-md-12">
		<div class="box box-primary">
			<div class="box-body hope-scheduler-body">
				<div class="row" id="divSchedular"><br><br>
					<div class="col-md-12">
                        <div style="overflow:auto">
                            <div class="row">
                                <center>
                                <table cellspacing="1" cellpadding="5" border="0">
                                    <tr>
                                        <td style="background-color:blue; width:50px;">&nbsp;</td>
                                        <td style="padding: 5px 20px 5px 5px">Room Code</td>
                                        <td style="background-color:brown; width:50px;">&nbsp;</td>
                                        <td style="padding: 5px 20px 5px 5px">Course Name</td>
                                        <td style="background-color:black; width:50px;">&nbsp;</td>
                                        <td style="padding: 5px 20px 5px 5px">Class Activity</td>
                                        <td style="background-color:darkgreen; width:50px;">&nbsp;</td>
                                        <td style="padding: 5px 20px 5px 5px">Group Name</td>
                                        <td style="background-color:indigo; width:50px;">&nbsp;</td>
                                        <td style="padding: 5px 20px 5px 5px">Lecturer Name</td>
                                    </tr>
                                </table>
                                </center>
                            </div><br><br>
                            <div class="row" id="mainResult">

                            </div>
                            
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
        result += '<table cellspacing="0" cellpadding="0" border="1" style="width:2000px; table-layout : fixed; margin-left: 15px">';
        result += '<thead><tr">';
        result += '<th style="text-align:center; width: 100px;">Day / Time</th>';
        for (var j=0; j<slots.length; j++){
            result += '<th style="text-align:center; width: 100px">' + (slots[j].start_time).substring(0,5) + '<br/>' + (slots[j].end_time).substring(0,5) + '</th>';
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
    }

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