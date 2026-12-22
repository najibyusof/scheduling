@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-calendar-check-o',
    'title' => 'Timetable Report',
    'subtitle' => 'View and export class timetables by campus, faculty, program and session.',
    'chips' => ['Report Management' => 'fa fa-tasks'],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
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
	@if( session('successStatus') )
		<input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
		{{ session()->forget('successStatus') }}
	@else
		<input type="hidden" id="hidStatus" value="-">
	@endif
	<div class="col-md-12 hope-preset-page">
		<div class="box hope-preset-card">
			<div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                    	<i class="fa fa-filter"></i> Timetable report filters
                    </h3>
                </div>
            </div>

			<form id="search-form" name="search-form" method="post" action="{{route('report.view')}}">
            	{{csrf_field()}}
            	<div class="box-body">
            		<div class="row">
						<div class="col-md-4 form-group">
							<label>Campus</label>
							<select id="campus" name="campus" class="form-control select2" style="width: 100%">
								<option value="">Select Campus</option>
								@foreach ($campuses as $campus)
									@if(isset($formData))
										<option value="{{$campus->id}}" {{$formData['campus']==$campus->id? 'selected':''}}>{{$campus->code}} - {{$campus->name}}</option>
									@else
										<option value="{{$campus->id}}">{{$campus->code}} - {{$campus->name}}</option>
									@endif
								@endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Faculty</label>
							<select id="faculty" name="faculty" class="form-control select2" style="width: 100%">
								<option value="">Select Faculty</option>
								@foreach ($faculties as $faculty)
									@if(isset($formData))
										<option value="{{$faculty->id}}" {{$formData['faculty']==$faculty->id? 'selected':''}}>{{$faculty->code}} - {{$faculty->name}}</option>
									@else
										<option value="{{$faculty->id}}">{{$faculty->code}} - {{$faculty->name}}</option>
									@endif
								@endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Program</label>
							<select id="program" name="program" class="form-control select2 " style="width: 100%">
								<option value="">Select Program</option>
								@foreach ($programs as $program)
									@if(isset($formData))
										<option value="{{$program->id}}" {{$formData['program']==$program->id? 'selected':''}}>{{$program->program_code}} - {{$program->program_name}}</option>
									@else
										<option value="{{$program->id}}">{{$program->program_code}} - {{$program->program_name}}</option>
									@endif
								@endforeach
							</select>
						</div>
            			<div class="col-md-4 form-group">
							<label>Academic Session</label><span class="text-red">*</span>
							<select id="academicsession" name="academicsession" class="form-control">
								<option value="">Select Academic Session</option>
								@foreach ($academicsessions as $academicsession)
									@if(isset($formData))
										<option value="{{$academicsession->id}}" {{$formData['academicsession']==$academicsession->id? 'selected':''}}>{{$academicsession->academic_session_name}}</option>
									@else
										<option value="{{$academicsession->id}}">{{$academicsession->academic_session_name}}</option>
									@endif
								@endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Lecturer</label>
							<select id="lecturer" name="lecturer" class="form-control select2" style="width: 100%">
								<option value="">Select Lecturer</option>
								@foreach ($lecturers as $lecturer)
									@if(isset($formData))
										<option value="{{$lecturer->users_id}}" {{$formData['lecturer']==$lecturer->users_id? 'selected':''}}>{{$lecturer->name}} - {{$lecturer->username}}</option>
									@else
										<option value="{{$lecturer->users_id}}">{{$lecturer->name}} - {{$lecturer->username}}</option>
									@endif
								@endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Student Group</label>
							<select id="group" name="group" class="form-control select2" style="width: 100%">
								<option value="">Select Student Group</option>
								@foreach ($groups as $group)
									@if(isset($formData))
										<option value="{{ $group->group_name }}" {{ $formData['group']==$group->group_name? 'selected':'' }}>{{ $group->group_name }}</option>
									@else
										<option value="{{ $group->group_name }}">{{ $group->group_name }}</option>
									@endif
								@endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Course</label>
							<select id="course" name="course" class="form-control select2" style="width: 100%">
								<option value="">Select Course</option>
								@foreach ($subjects as $subject)
									@if(isset($formData))
										<option value="{{$subject->id}}" {{$formData['course']==$subject->id? 'selected':''}}>{{$subject->subject_code}} - {{$subject->subject_name}}</option>
									@else
										<option value="{{$subject->id}}">{{$subject->subject_code}} - {{$subject->subject_name}}</option>
									@endif
								@endforeach
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Room</label>
							<select id="room" name="room" class="form-control">
								<option value="">Select Room (Select Campus First)</option>
							</select>
						</div>
						<div class="col-md-4 form-group">
							<label>Publish Status</label>
							<select id="publish" name="publish" class="form-control">
								<option value="">Select Publish Status</option>
								@if(isset($formData))
									<option value="Y" {{$formData['group']=='Y'? 'selected':''}}>Publish</option>
									<option value="N" {{$formData['group']=='N'? 'selected':''}}>UnPublish</option>
								@else
									<option value="Y">Publish</option>
									<option value="N">UnPublish</option>
								@endif
							</select>
						</div>
            		</div>
            		<div class="row">
						<div class="col-md-12">
							<div class="pull-right">
								<button class="btn btn-primary fncsearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
								<a href="{{route('report.view')}}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
							</div>
						</div>
					</div>
            	</div>
            </form>
		</div>

		<div class="hope-preset-section-head" id="dvH4" style="align-items:flex-start;">
			<div>
				<h4><i class="fa fa-calendar"></i> Timetable Report</h4>
				<p class="hope-card-subtitle">Select the view and export the timetable report.</p>
			</div>
			<div class="hope-preset-actions" style="flex-wrap:wrap; justify-content:flex-end;">
			<a id="resultView" type="button" role="button">Result View</a>&nbsp;&nbsp;|&nbsp;&nbsp;<a id="listView" type="button" role="button">Listing View</a>&nbsp;&nbsp;&nbsp;
            <div id="resultListButton" class="hope-preset-actions">
                <form class="inline" id="excelForm" name="excelForm" method="post" action={{ route('report.viewlistExcel') }}>
                    {{csrf_field()}}
                    <input type="hidden" name="excelacademicsession" id="excelacademicsession" value="">
                    <input type="hidden" name="excelcampus" id="excelcampus" value="">
                    <input type="hidden" name="excelfaculty" id="excelfaculty" value="">
                    <input type="hidden" name="excelprogram" id="excelprogram" value="">
                    <input type="hidden" name="excellecturer" id="excellecturer" value="">
                    <input type="hidden" name="excelgroup" id="excelgroup" value="">
                    <input type="hidden" name="excelcourse" id="excelcourse" value="">
                    <input type="hidden" name="excelroom" id="excelroom" value="">
                    <input type="hidden" name="excelpublish" id="excelpublish" value="">
                    <input type="hidden" name="excelViewResultObjTitle" id="excelViewResultObjTitle" value="">
                    <input type="hidden" name="excelViewResultObjTitle2" id="excelViewResultObjTitle2" value="">
                    <input type="hidden" name="excelViewResultObjTitle3" id="excelViewResultObjTitle3" value="">
                    <button type="submit" id="excel" class="btn btn-primary btn-sm">Export to Excel <i class="fa fa-file-excel-o"></i></button>
                </form>
                <form class="inline" id="pdfForm" name="pdfForm" method="post" action={{ route('report.viewlistPDF') }}>
                    {{csrf_field()}}
                    <input type="hidden" name="pdfacademicsession" id="pdfacademicsession" value="">
                    <input type="hidden" name="pdfcampus" id="pdfcampus" value="">
                    <input type="hidden" name="pdffaculty" id="pdffaculty" value="">
                    <input type="hidden" name="pdfprogram" id="pdfprogram" value="">
                    <input type="hidden" name="pdflecturer" id="pdflecturer" value="">
                    <input type="hidden" name="pdfgroup" id="pdfgroup" value="">
                    <input type="hidden" name="pdfcourse" id="pdfcourse" value="">
                    <input type="hidden" name="pdfroom" id="pdfroom" value="">
                    <input type="hidden" name="pdfpublish" id="pdfpublish" value="">
                    <input type="hidden" name="pdfViewResultObjTitle" id="pdfViewResultObjTitle" value="">
                    <input type="hidden" name="pdfViewResultObjTitle2" id="pdfViewResultObjTitle2" value="">
                    <input type="hidden" name="pdfViewResultObjTitle3" id="pdfViewResultObjTitle3" value="">
                    <button type="submit" id="pdf" class="btn btn-primary btn-sm">Export to PDF <i class="fa fa-file-pdf-o"></i></button>
                </form>
            </div>

            <div id="resultViewButton" class="hope-preset-actions">
                <form class="inline" id="excelForm" name="excelForm" method="post" action={{ route('report.viewresultExcel') }}>
                    {{csrf_field()}}
                    <input type="hidden" name="resultviewexcelacademicsession" id="resultviewexcelacademicsession" value="">
                    <input type="hidden" name="resultviewexcelcampus" id="resultviewexcelcampus" value="">
                    <input type="hidden" name="resultviewexcelfaculty" id="resultviewexcelfaculty" value="">
                    <input type="hidden" name="resultviewexcelprogram" id="resultviewexcelprogram" value="">
                    <input type="hidden" name="resultviewexcellecturer" id="resultviewexcellecturer" value="">
                    <input type="hidden" name="resultviewexcelgroup" id="resultviewexcelgroup" value="">
                    <input type="hidden" name="resultviewexcelcourse" id="resultviewexcelcourse" value="">
                    <input type="hidden" name="resultviewexcelroom" id="resultviewexcelroom" value="">
                    <input type="hidden" name="resultviewexcelpublish" id="resultviewexcelpublish" value="">
                    <input type="hidden" name="resultviewexcelViewResultObjTitle" id="resultviewexcelViewResultObjTitle" value="">
                    <input type="hidden" name="resultviewexcelViewResultObjTitle2" id="resultviewexcelViewResultObjTitle2" value="">
                    <input type="hidden" name="resultviewexcelViewResultObjTitle3" id="resultviewexcelViewResultObjTitle3" value="">
                    <input type="hidden" name="viewExcelTable" id="viewExcelTable" value="">
                    <button type="submit" id="excel" class="btn btn-primary btn-sm">Export to Excel <i class="fa fa-file-excel-o"></i></button>
                </form>
                <form class="inline" id="pdfForm" name="pdfForm" method="post" action={{ route('report.viewresultPDF') }}>
                    {{csrf_field()}}
                    <input type="hidden" name="resultviewpdfacademicsession" id="resultviewpdfacademicsession" value="">
                    <input type="hidden" name="resultviewpdfcampus" id="resultviewpdfcampus" value="">
                    <input type="hidden" name="resultviewpdffaculty" id="resultviewpdffaculty" value="">
                    <input type="hidden" name="resultviewpdfprogram" id="resultviewpdfprogram" value="">
                    <input type="hidden" name="resultviewpdflecturer" id="resultviewpdflecturer" value="">
                    <input type="hidden" name="resultviewpdfgroup" id="resultviewpdfgroup" value="">
                    <input type="hidden" name="resultviewpdfcourse" id="resultviewpdfcourse" value="">
                    <input type="hidden" name="resultviewpdfroom" id="resultviewpdfroom" value="">
                    <input type="hidden" name="resultviewpdfpublish" id="resultviewpdfpublish" value="">
                    <input type="hidden" name="resultviewpdfViewResultObjTitle" id="resultviewpdfViewResultObjTitle" value="">
                    <input type="hidden" name="resultviewpdfViewResultObjTitle2" id="resultviewpdfViewResultObjTitle2" value="">
                    <input type="hidden" name="resultviewpdfViewResultObjTitle3" id="resultviewpdfViewResultObjTitle3" value="">
                    <input type="hidden" name="viewPDFTable" id="viewPDFTable" value="">                    
                    <button type="submit" id="pdf" class="btn btn-primary btn-sm">Export to PDF <i class="fa fa-file-pdf-o"></i></button>
                </form>
            </div>
			</div>
		</div>
		<div class="box hope-preset-card" id="dvResult">
			<div class="box-header hope-card-head">
				<div>
					<h3 class="box-title"><i class="fa fa-table"></i> Timetable report result</h3>
					<p class="hope-card-subtitle">Review the timetable result and use the export buttons to download it.</p>
				</div>
			</div>
			<div class="box-body hope-preset-body">
				<div id="viewResult">
                    <div class="row">
						<div class="col-md-3">
							<img src="{{ asset('images/scheduling_logo.png') }}" height="80" width="80" style="margin-left: 30px">
						</div>
						<div class="col-md-6">
							<center>
								<h2>Class Scheduling System</h2>
								<h3 id="viewResultObjTitle">Jadual Waktu Kuliah</h3>
								<h4 id="viewResultObjTitle2">Kampus</h4>
								<h5 id="viewResultObjTitle3">Fakulti</h5>
							</center>
						</div>
						<div class="col-md-3"></div>
					</div>
                    <div class="row">
                    	<div class="col-md-12">
                    		<div class="box box-primary hope-preset-card">
                    			<div class="box-body hope-preset-body bg-success">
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
                                                <div id="viewTable" class="row" style="margin: 10px 10px 10px 10px;"></div>

                                            </div>
                    					</div>
                    				</div>
                    			</div>
                    		</div>
                    	</div>
                    </div>
                </div>
				<div id="listResult">
					<div class="row">
						<div class="col-md-3">
							<img src="{{ asset('images/scheduling_logo.png') }}" height="80" width="80" style="margin-left: 30px">
						</div>
						<div class="col-md-6">
							<center>
								<h2>Class Scheduling System</h2>
								<h3 id="objTitle">Jadual Waktu Kuliah</h3>
								<h4 id="objTitle2">Kampus</h4>
								<h5 id="objTitle3">Fakulti</h5>
							</center>
						</div>
						<div class="col-md-3"></div>
					</div>
					<div class="row">
						<div class="col-md-12" style="padding: 20px">
							<label id="objSubject"></label>
						</div>
					</div>
					<table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact">
						<thead>
							<tr>
								<th>Day</th>
								<th>Time</th>
								<th>Course</th>
								<th>Type</th>
								<th>Room</th>
								<th>Class(Group(s))</th>
								<th>Lecturer(s)</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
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
</div>
@endsection
@section('scripts')
	<script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>
<!-- SlimScroll -->
    <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
    <!-- FastClick -->
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

    <script type="text/javascript">
    var arrdata;
    var arrClasses;
    var arrRoom;
    var arrSubject;
    var arrActivity;
    var arrLecturer;
    var arrGroup;
    var slots;
    var cday;
    var months = [
      "JAN", "FEB", "MAR", "APR", "MAY", "JUN",
      "JUL", "AUG", "SEP", "OCT", "NOV", "DIS"
    ];
		$(document).ready(function() {
			$('.fncsearch').click(function(){
				if ($("#academicsession").val()==""){
					toastr.error("Please select academic session","Notification");
				} else {
					listingView();
				}
			});

            $(document).on('change','#campus', function(){
                var campusID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('room.campusroom') }}',
                    data : {'id':campusID},
                    success : function(data){
                        op += '<option value="">Select Room (Select Campus First)</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                        }

                        $('#room').html('');
                        $('#room').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

			function listingView(){
				$('#dvH4').show();
				$('#listResult').show();
                $('#pdfacademicsession').val($('#academicsession').val());
                $('#pdfcampus').val($('#campus').val());
                $('#pdffaculty').val($('#faculty').val());
                $('#pdfprogram').val($('#program').val());
                $('#pdflecturer').val($('#lecturer').val());
                $('#pdfgroup').val($('#group').val());
                $('#pdfcourse').val($('#course').val());
                $('#pdfroom').val($('#room').val());
                $('#pdfpublish').val($('#publish').val());
                $("#pdfViewResultObjTitle").val("Jadual Waktu Kuliah " + $("#academicsession option:selected").text());
                $("#pdfViewResultObjTitle2").val($("#campus option:selected").text());
                $("#pdfViewResultObjTitle3").val($("#faculty option:selected").text());

                $('#excelacademicsession').val($('#academicsession').val());
                $('#excelcampus').val($('#campus').val());
                $('#excelfaculty').val($('#faculty').val());
                $('#excelprogram').val($('#program').val());
                $('#excellecturer').val($('#lecturer').val());
                $('#excelgroup').val($('#group').val());
                $('#excelcourse').val($('#course').val());
                $('#excelroom').val($('#room').val());
                $('#excelpublish').val($('#publish').val());
                $("#excelViewResultObjTitle").val("Jadual Waktu Kuliah " + $("#academicsession option:selected").text());
                $("#excelViewResultObjTitle2").val($("#campus option:selected").text());
                $("#excelViewResultObjTitle3").val($("#faculty option:selected").text());

                $('#viewResult').hide();
                $('#resultListButton').show();
				$('#resultViewButton').hide();
				$('#dvResult').show();
				$("#objTitle").html("Jadual Waktu Kuliah " + $("#academicsession option:selected").text());

                if($('#campus option:selected').text()=="Select Campus"){
                    $("#objTitle2").html('');
                }else{
                    $("#objTitle2").html($("#campus option:selected").text());
                }
                if($("#faculty option:selected").text()=="Select Faculty"){
                    $("#objTitle3").html('');
                }else{
                    $("#objTitle3").html($("#faculty option:selected").text());
                }
				table.draw();
			}

			$('body').on('click','#listView', function(){
				listingView();
			});

            function generateResultBaru(){                
                var classes = '';
                var cont = true;
                var endSlot = '', arr, col=0;
                var start='', end='', contDay=true;
                var x=0;
                
                var c = 0;
                var result = '';
                var resultPDF = '';
                result = '<table cellspacing="0" cellpadding="0" border="1" style="width:2000px; table-layout : fixed; margin-left: 15px">';
                result += '<thead><tr">';
                result += '<th style="text-align:center; width: 100px;">Day / Time</th>';
                for (var j=0; j<slots.length; j++){
                    result += '<th style="text-align:center; width: 100px">' + (slots[j].start_time).substring(0,5) + '<br/>' + (slots[j].end_time).substring(0,5) + '</th>';
                }
                result += '</tr></thead><tbody>';

                resultPDF = '<table cellspacing="0" cellpadding="0" border="1" style="width:100%; table-layout : fixed;">';
                resultPDF += '<thead><tr">';
                resultPDF += '<th style="text-align:center;">Day / Time</th>';
                for (var j=0; j<slots.length; j++){
                    resultPDF += '<th style="text-align:center;">' + (slots[j].start_time).substring(0,5) + '<br/>' + (slots[j].end_time).substring(0,5) + '</th>';
                }
                resultPDF += '</tr></thead><tbody>';
                
                var rowCount = 0;
                var arrRow = [];
                var objRow = 'rowspan="1"';
                var dayName = '', arrDay='';
                for (var d=0; d<cday.length; d++){
                    contDay=true;
                    x=0;
                    dayName = ''                    
                    arrDay = cday[d].name;
                    for (var n=0;n<arrDay.length;n++){
                        if (dayName==''){
                            dayName = arrDay.substr(0,1);
                        } else {
                            dayName += '<br>' + arrDay.substr(n,1);
                        }
                    }
                    result += '<tr><th class="thstyle" id="th' + cday[d].name + '" ' + objRow + '>' + cday[d].name + '</th>';
                    while (contDay==true){ 
                        resultPDF += '<tr><th style="padding-left:10px;">' + dayName + '</th>';                        
                        cont = true;
                        for (var j=0; j<slots.length; j++){
                            if (cont==true){
                                col=0;
                                classes = getClassDetail(cday[d].id,slots[j].id);
                                if (classes==''){
                                    result += '<td>&nbsp;</td>';
                                    resultPDF += '<td>&nbsp;</td>';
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
                                        resultPDF += '<td>'
                                        resultPDF += '<div class="dvstyle" style="background-color: white">';
                                        resultPDF += '<font style="color:red" title="Time">' + start.substring(0,5) + ' - ' + end.substring(0,5) + '</font><br>';
                                        resultPDF += '<font style="color:brown" title="Course Name">' + arr[0] + '</font><br>';
                                        resultPDF += '<font style="color:black" title="Class Activity">' + arr[1] + '</font><br>';
                                        resultPDF += '<font style="color:darkgreen" title="Group Name">' + arr[2] + '</font><br>';
                                        resultPDF += '<font style="color:indigo" title="Lecturer Name">' + arr[3] + '</font><br>';
                                        resultPDF += '<font style="color:blue" title="Room Code">' + arr[4] + '</font><br>';
                                        resultPDF += '</div></td>';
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
                                    resultPDF += '<td colspan="' + col  + '">'
                                    resultPDF += '<div class="dvstyle" style="background-color: white">';
                                    resultPDF += '<font style="color:red" title="Time">' + start.substring(0,5) + ' - ' + end.substring(0,5) + '</font><br>';
                                    resultPDF += '<font style="color:brown" title="Course Name">' + arr[0] + '</font><br>';
                                    resultPDF += '<font style="color:black" title="Class Activity">' + arr[1] + '</font><br>';
                                    resultPDF += '<font style="color:darkgreen" title="Group Name">' + arr[2] + '</font><br>';
                                    resultPDF += '<font style="color:indigo" title="Lecturer Name">' + arr[3] + '</font><br>';
                                    resultPDF += '<font style="color:blue" title="Room Code">' + arr[4] + '</font><br>';
                                    resultPDF += '</div></td>';
                                    col=0;
                                }
                            }
                        }
                        result += '</tr>';
                        resultPDF += '</tr>';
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

                resultPDF += '</tbody>';
                resultPDF += '</table><br><br>';
                // console.log(result);
                // console.log($("#viewTable").html());
                
                $("#viewTable").html(result);
                // console.log($("#viewTable").html());
                $('#viewResult').show("fast");
                for (var r=0; r<arrRow.length; r++){
                    var arr = arrRow[r].split(',');
                    document.getElementById(arr[0]).rowSpan = arr[1]; 
                }
                // console.log($("#viewTable").html());
                var objExport = $("#viewTable").html();
                var pdf = objExport.replace('<tr"></tr"><table style="width:2000px;','<table style="width:100%;')
                $("#viewPDFTable").val(resultPDF);
                $("#viewExcelTable").val(pdf);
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

            $('body').on('click','#resultView', function(){
                var fd = new FormData($('#search-form')[0]);
                $.ajax({
                    url: "{{ route('report.viewresult') }}",
                    data:{
                        "academicsession": $('#academicsession').val(),
                        "campus": $('#campus').val(),
                        "faculty": $('#faculty').val(),
                        "program": $('#program').val(),
                        "lecturer": $('#lecturer').val(),
                        "group": $('#group').val(),
                        "course": $('#course').val(),
                        "room": $('#room').val(),
                        "publish": $('#publish').val()
                    },
                    type:'POST',
                    success: function(response) {

                        $('#listResult').hide();
                        $('#resultListButton').hide();
						$('#resultViewButton').show();
                        //
                        $('#resultviewpdfacademicsession').val($('#academicsession').val());
                        $('#resultviewpdfcampus').val($('#campus').val());
                        $('#resultviewpdffaculty').val($('#faculty').val());
                        $('#resultviewpdfprogram').val($('#program').val());
                        $('#resultviewpdflecturer').val($('#lecturer').val());
                        $('#resultviewpdfgroup').val($('#group').val());
                        $('#resultviewpdfcourse').val($('#course').val());
                        $('#resultviewpdfroom').val($('#room').val());
                        $('#resultviewpdfpublish').val($('#publish').val());
                        $("#resultviewpdfViewResultObjTitle").val("Jadual Waktu Kuliah " + $("#academicsession option:selected").text());
        				$("#resultviewpdfViewResultObjTitle2").val($("#campus option:selected").text());
        				$("#resultviewpdfViewResultObjTitle3").val($("#faculty option:selected").text());

                        $('#resultviewexcelacademicsession').val($('#academicsession').val());
                        $('#resultviewexcelcampus').val($('#campus').val());
                        $('#resultviewexcelfaculty').val($('#faculty').val());
                        $('#resultviewexcelprogram').val($('#program').val());
                        $('#resultviewexcellecturer').val($('#lecturer').val());
                        $('#resultviewexcelgroup').val($('#group').val());
                        $('#resultviewexcelcourse').val($('#course').val());
                        $('#resultviewexcelroom').val($('#room').val());
                        $('#resultviewexcelpublish').val($('#publish').val());
                        $("#resultviewexcelViewResultObjTitle").val("Jadual Waktu Kuliah " + $("#academicsession option:selected").text());
        				$("#resultviewexcelViewResultObjTitle2").val($("#campus option:selected").text());
        				$("#resultviewexcelViewResultObjTitle3").val($("#faculty option:selected").text());

                        $("#viewResultObjTitle").html("Jadual Waktu Kuliah " + $("#academicsession option:selected").text());

                        if($('#campus option:selected').text()=="Select Campus"){
                            $("#viewResultObjTitle2").html('');
                        }else{
                            $("#viewResultObjTitle2").html($("#campus option:selected").text());
                        }
                        if($("#faculty option:selected").text()=="Select Faculty"){
                            $("#viewResultObjTitle3").html('');
                        }else{
                            $("#viewResultObjTitle3").html($("#faculty option:selected").text());
                        }                        
                        arrClasses = response.arrClasses;
                        arrRoom = response.arrRoom;;
                        arrSubject = response.arrSubject;
                        arrActivity = response.arrActivity;
                        arrLecturer = response.arrLecturer;
                        arrGroup = response.arrGroup;
                        slots = response.slots;
                        cday = response.cday;
                        arrdatas = response.arrdatas;
                                                
                        generateResultBaru();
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
                    },
                    timeout: 1200000
                });
            });

			if ($("#hidStatus").val()!="-"){
				toastr.success($("#hidStatus").val(), 'Success!');
				$("#hidStatus").val("-");
			}

			$('.select2').select2();

			var table = $('#result').DataTable( {
				"serverMethod": "post",
				"serverSide" : true,
				"processing": true,
				"responsive" : true,
				"paging":   true,
				"ordering": false,
				"info":     true,
				"searching" : false,
				"pagingType": "simple_numbers",
				"lengthMenu": [ 10, 25, 50, 75, 100 ] ,
				"lengthChange": true ,
				"pageLength" : 10 ,
				"language": {
					"paginate": {
						"next": ">",
						"previous" : "<"
					}
				},
				"ajax":{
					"url": "{{ route('report.listtimetable') }}",
					"data": function ( d ) {
						var program = $("#program").val();
						var academicsession = $("#academicsession").val();
						var campus = $("#campus").val();
						var lecturer = $("#lecturer").val();
						var group = $("#group").val();
						var course = $("#course").val();
						var faculty = $("#faculty").val();
						var room = $("#room").val();
						var publish = $("#publish").val();

						d.src = "datatable" ;
						d.program = program;
						d.academicsession = academicsession;
						d.campus = campus;
						d.lecturer = lecturer;
						d.group = group;
						d.course = course;
						d.faculty = faculty;
						d.room = room;
						d.publish = publish;
					},
					"dataSrc": "data"
				},
				"columns":[
					{
                        "data":"day_id",
                        "render" : function(data, type, row, meta){
                            // date = new Date(data);
                            var weekdays = new Array(7);                            
                            weekdays[1] = "Monday";
                            weekdays[2] = "Tuesday";
                            weekdays[3] = "Wednesday";
                            weekdays[4] = "Thursday";
                            weekdays[5] = "Friday";
                            weekdays[6] = "Saturday";
                            weekdays[7] = "Sunday";
                            day = weekdays[data];
                            return day;
                        }
                    },
					{
						"data":"start_time",
						"render" : function (data, type, row, meta) {
							return row['start_time'] + ' - ' + row['end_time'];
						}
					},
					{
						"data":"subject_name",
						"render" : function (data, type, row, meta) {
							return row['subject_code'] + ' - ' + row['subject_name'];
						}
					},
					{"data":"classactivity.name"},
					{
						"data":"room.name",
						"render" : function (data, type, row, meta) {
							return row['code'] + ' - ' + row['name'];
						}
					},
					// {"data":"group.studentgroup[0].groups.group_name"},
					{
                        "data":"group",
						"render" : function (data, type, row, meta) {
                            var classgroup = data.classes_code + '(';
                            // console.log(data.studentgroup);
                            for(var i=0;i<data.studentgroup.length;i++){
                                classgroup = classgroup + data.studentgroup[i].groups.group_name
                                if((i+1)==data.studentgroup.length) {
                                    classgroup = classgroup + ')';
                                } else {
                                    classgroup = classgroup + ',';
                                }
                            }
                            return classgroup;
                        }
                    },
					{
                        "data":"lecturer",
                        "render" : function (data, type, row, meta) {
                            if(data == null){
                                return 'No lecturer';
                            }
                            return data.name;
                        }
                    }
				]
			});
            $.fn.dataTable.Buttons.defaults.dom.button.className = 'btn btn-primary btn-sm pdfexcel';
			if ($("#academicsession").val()==""){
				$('#dvH4').hide();
				$('#dvResult').hide();
                $('#viewResult').hide();
                $('#resultViewButton').hide();
                $('#resultListButton').hide();

			}

            function checkClassHaveSlotDay(arrdata,dayID,classID){
                for (var f=0; f<arrdata.length; f++){
                    if (arrdata[f].day_id==dayID && arrdata[f].group_id==classID){
                        return true;
                    }
                }

                return false;
            }
		});

        function getDayCount(dayGroupCount,dayID){
            var count = 0;
            for (var a=0; a<dayGroupCount.length; a++){
                if (dayGroupCount[a].day_id==dayID){
                    count += 1;
                }
            }
            return count;
        }

        function populateBlankSlot(slots,tSlotID){
            var result='';
            for (var j=0; j<slots.length; j++){
                if (slots[j].time_slot_id==tSlotID){
                    if (result==''){
                        result = '<td>&nbsp;</td>';
                    }else{
                        result += '<td>&nbsp;</td>';
                    }
                }
            }

            return result;
        }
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
    .inline {
       display:inline-block;
       margin-right:5px;
    }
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

    .pdfexcel{
        margin-right: 3px;
        margin-bottom: 2px;
    }
	</style>
@endsection
