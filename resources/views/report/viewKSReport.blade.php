@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-bar-chart',
    'title' => 'KS Hour Report',
    'subtitle' => 'View and export lecturer KS hour reports by session, campus and faculty.',
    'chips' => ['Report Management' => 'fa fa-tasks'],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')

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
                    	<i class="fa fa-filter"></i> KS hour report filters
                    </h3>
                </div>
            </div>

			<form id="search-form" name="search-form" method="post" action="{{route('report.view')}}">
            	{{csrf_field()}}
            	<div class="box-body">
            		<div class="row">
						<div class="col-md-6 form-group">
							<label>Academic Session</label><span class="text-red">*</span>
							<select id="academicsession" name="academicsession" class="form-control select2" style="width: 100%">
								<option value="">Select Academic Session</option>
								@foreach ($academicsessions as $academicsession)
									<option value="{{$academicsession->id}}">{{$academicsession->academic_session_name}}</option>
								@endforeach
							</select>
						</div>
						<div class="col-md-6 form-group">
							<label>Campus</label>
							<select id="campus" name="campus" class="form-control select2" style="width: 100%">
								<option value="">Select Campus</option>
								@foreach ($campuses as $campus)
                                    <option value="{{$campus->id}}">{{$campus->code}} - {{$campus->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label>Faculty</label>
							<select id="faculty" name="faculty" class="form-control select2" style="width: 100%">
								<option value="">Select Faculty</option>
								@foreach ($faculties as $faculty)
                                    <option value="{{$faculty->id}}">{{$faculty->code}} - {{$faculty->name}}</option>
								@endforeach
							</select>
						</div>
						<div class="col-md-6 form-group">
							<label>Lecturer</label>
							<select id="lecturer" name="lecturer" class="form-control select2" style="width: 100%">
								<option value="">Select Lecturer</option>
								@foreach ($lecturers as $lecturer)
                                    <option value="{{$lecturer->users_id}}">{{$lecturer->name}} - {{$lecturer->username}}</option>
								@endforeach
							</select>
						</div>
            		</div>
            		<div class="row">
						<div class="col-md-12">
							<div class="pull-right">
								<button class="btn btn-primary fncsearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
								<a href="{{route('report.viewKS')}}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
							</div>
						</div>
					</div>
            	</div>
            </form>
		</div>

		<!-- <h4 style="margin-bottom: 15px;" id="dvH4">
            <i class="fa fa-calendar" style="margin-right: 10px; margin-left: 10px;"></i>Lecturer KS Hour Report
            <span class="pull-right">            	
                <button type="button" class="btn btn-primary btn-sm exportTimetable"><i class="fa fa-plus" style="margin-right: 10px;"></i>Export to PDF</button>
            </span> 
        </h4> -->

		<div class="box hope-preset-card" id="dvResult">
			<div class="box-header row hope-card-head">
                <div class="col-md-6">
					<h3 class="box-title">
                    	<i class="fa fa-table"></i> KS hour report result
                    </h3>
				</div>
                <div class="col-md-6">
					<!-- <div id="button" class="pull-right"></div> -->
					<div id="resultListButton" class="hope-preset-actions">
						<form class="inline" id="excelForm" name="excelForm" method="post" action={{ route('report.exportKSExcel') }}>
							{{csrf_field()}}
							<input type="hidden" name="excelacademicsession" id="excelacademicsession" value="">
							<input type="hidden" name="excelcampus" id="excelcampus" value="">
							<input type="hidden" name="excelfaculty" id="excelfaculty" value="">
							<input type="hidden" name="excellecturer" id="excellecturer" value="">
							<input type="hidden" name="excelViewResultObjTitle" id="excelViewResultObjTitle" value="">
							<input type="hidden" name="excelViewResultObjTitle2" id="excelViewResultObjTitle2" value="">
							<input type="hidden" name="excelViewResultObjTitle3" id="excelViewResultObjTitle3" value="">
							<input type="hidden" name="excelViewResultObjTitle4" id="excelViewResultObjTitle4" value="">
							<button type="submit" id="excel" class="btn btn-default"><i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;Excel</button>
						</form>
						<form class="inline" id="pdfForm" name="pdfForm" method="post" action={{ route('report.exportKSPDF') }}>
							{{csrf_field()}}
							<input type="hidden" name="pdfacademicsession" id="pdfacademicsession" value="">
							<input type="hidden" name="pdfcampus" id="pdfcampus" value="">
							<input type="hidden" name="pdffaculty" id="pdffaculty" value="">
							<input type="hidden" name="pdflecturer" id="pdflecturer" value="">
							<input type="hidden" name="pdfViewResultObjTitle" id="pdfViewResultObjTitle" value="">
							<input type="hidden" name="pdfViewResultObjTitle2" id="pdfViewResultObjTitle2" value="">
							<input type="hidden" name="pdfViewResultObjTitle3" id="pdfViewResultObjTitle3" value="">
							<input type="hidden" name="pdfViewResultObjTitle4" id="pdfViewResultObjTitle4" value="">
							<button type="submit" id="pdf" class="btn btn-default"><i class="fa fa-file-pdf-o"></i>&nbsp;&nbsp;PDF</button>
						</form>
					</div>
                </div>
            </div>

			<div class="box-body hope-preset-body">
				<div class="row">
					<div class="col-md-3">
						<img src="{{ asset('images/scheduling_logo.png') }}" height="80" width="80" style="margin-left: 30px">
					</div>	
					<div class="col-md-6">
						<center>
							<h2>Class Scheduling System</h2>
							<h3 id="objTitle"><!--Semester--></h3>
							<h4 id="objTitle2"></h4>
							<h5 id="objTitle3"></h5>
						</center>
					</div>	
					<div class="col-md-3"></div>	
				</div><br>
				<div class="row">
					<!-- <div class="col-md-12" style="padding: 20px">
						<label id="objSubject"></label>
					</div> -->
					<div class="col-md-6">
						<table id="resultLabel" style="border:none;">
							<!-- <tr id="resultLabelCampus">
								<td style="border:none;"><label>Campus:</label></td>
								<td style="border:none;">&nbsp;&nbsp;<span id="objTitle2"></span></td>
							</tr>
							<tr id="resultLabelFaculty">
								<td style="border:none;"><label>Faculty:</label></td>
								<td style="border:none;">&nbsp;&nbsp;<span id="objTitle3"></span></td>
							</tr> -->
							<tr id="resultLabelLecturer">
								<td style="border:none;"><label>Lecturer:</label></td>
								<td style="border:none;">&nbsp;&nbsp;<span id="objTitle4"></span></td>
							</tr>
						</table>
					</div>
				</div>
            	<table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact">
            		<thead>
            			<tr>
							<th>Lecturer Name</th>
							<th>Grade</th>
							<th>Plan Hour Limit</th>
            				<th>Daily Hour Limit</th>
            				<th>Weekly Hour Limit</th>
            				<th>Actual Teaching Hour</th>
							<th>Track</th>
							<th>Session Count</th>
							<th>Remaining Hours</th>
							<th>Over-Limit</th>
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
            			</tr>
            		</tbody>
            	</table>
            </div>
		</div>
	</div>
</div>
@endsection
@section('scripts')
	<script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>
<!-- SlimScroll -->
    <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
    <!-- FastClick -->
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>

	<script type="text/javascript">
		$(document).ready(function() {
			$('#dvResult').hide();
			$('#resultListButton').hide();
			$("#resultLabel").hide();
			$("#resultLabelCampus").hide();
			$("#resultLabelFaculty").hide();
			$("#resultLabelLecturer").hide();

			$('.fncsearch').click(function(){
				if ($("#academicsession").val()==""){
					toastr.error("Please select academic session","Notification");
				} else {
					$('#dvH4').show();
					$('#dvResult').show();

					$('#resultListButton').show();
					$("#resultLabel").show();

					$('#pdfacademicsession').val($('#academicsession').val());
					$('#pdfcampus').val($('#campus').val());
					$('#pdffaculty').val($('#faculty').val());
					$('#pdflecturer').val($('#lecturer').val());
					$("#pdfViewResultObjTitle").val($("#academicsession option:selected").text());
					$("#pdfViewResultObjTitle2").val($("#campus option:selected").text());
					$("#pdfViewResultObjTitle3").val($("#faculty option:selected").text());
					$("#pdfViewResultObjTitle4").val($("#lecturer option:selected").text());

					$('#excelacademicsession').val($('#academicsession').val());
					$('#excelcampus').val($('#campus').val());
					$('#excelfaculty').val($('#faculty').val());
					$('#excellecturer').val($('#lecturer').val());
					$("#excelViewResultObjTitle").val($("#academicsession option:selected").text());
					$("#excelViewResultObjTitle2").val($("#campus option:selected").text());
					$("#excelViewResultObjTitle3").val($("#faculty option:selected").text());
					$("#excelViewResultObjTitle4").val($("#lecturer option:selected").text());


					$("#objTitle").html($("#academicsession option:selected").text());
					// $("#objTitle2").html($("#campus option:selected").text()) 
					// $("#objTitle3").html($("#faculty option:selected").text());

					if($('#campus option:selected').text()=="Select Campus"){
                    	$("#objTitle2").html('');
					}else{
						$("#resultLabelCampus").show();
						$("#objTitle2").html($("#campus option:selected").text());
					}
					if($("#faculty option:selected").text()=="Select Faculty"){
						$("#objTitle3").html('');
					}else{
						$("#resultLabelFaculty").show();
						$("#objTitle3").html($("#faculty option:selected").text());
					}
					if($("#lecturer option:selected").text()=="Select Lecturer"){
						$("#objTitle4").html('');
					}else{
						$("#resultLabelLecturer").show();
						$("#objTitle4").html($("#lecturer option:selected").text());
					}
					table.draw();
				}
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
					"url": "{{ route('report.listtimetableks') }}",
					"data": function ( d ) {
						var academicsession = $("#academicsession").val();
						var lecturer = $("#lecturer").val();
						var campus = $('#campus').val();
						var faculty = $("#faculty").val();
						
						d.academicsession = academicsession;
						d.lecturer = lecturer;
						d.campus = campus;
						d.faculty = faculty;
					},
					"dataSrc": "data"
				},
				"columns":[
					{
						"data":"name",
						"render" : function (data, type, row, meta) {
							return row['name'] + ' - ' + row['username'];
						}
					},
					{
						"data":"grade",
						"class": "text-center",
						"render" : function (data, type, row, meta) {
							if (data==null){
								return "-";
							} else {
								return data;
							}
						}
					},
					{
						"data":"acthour",
						"class": "text-center",
						"render" : function (data, type, row, meta) {
							if (data==null){
								return "-- (D: 4, W: 18)";
							} else {
								return data;
							}
						}
					},
					{"data":"max_hour_day", "class": "text-center"},
					{"data":"max_hour_week", "class": "text-center"},
					{
						"data":"duration", "class": "text-center",
						"render" : function (data, type, row, meta) {
							if (data==null){
								return "0";
							} else {
								return eval(data) / 60;
							}
						}
					},
					{
						"data":"track",
						"render" : function (data, type, row, meta) {
							if (data==null || data==""){
								return "-";
							} else {
								return data;
							}
						}
					},
					{
						"data":"session_count",
						"class": "text-center",
						"render" : function (data, type, row, meta) {
							if (data==null){
								return 0;
							} else {
								return data;
							}
						}
					},
					{
						"data":"remaining_hours",
						"class": "text-center",
						"render" : function (data, type, row, meta) {
							if (data==null){
								return "0.00";
							} else {
								return Number(data).toFixed(2);
							}
						}
					},
					{
						"data":"over_limit",
						"class": "text-center",
						"render" : function (data, type, row, meta) {
							if (data === "Y"){
								return '<span class="hope-status-pill is-inactive"><i class="fa fa-minus-circle"></i> Yes</span>';
							} else {
								return '<span class="hope-status-pill is-active"><i class="fa fa-check-circle"></i> No</span>';
							}
						}
					}
				]
			});

			
			

			// var buttons = new $.fn.dataTable.Buttons(table, {
        	// buttons: [
	        // {
	        //     extend: 'excelHtml5',
	        //     text:'Excel <i class="fa fa-file-excel-o"></i>',
	        //     exportOptions: {
	        //         columns: ':visible:not(.not-export-col)'
	        //     }
	        // },
	        // {
	        //     extend: 'pdfHtml5',
	        //     text:'PDF <i class="fa fa-file-pdf-o"></i>',
	        //     exportOptions: {
	        //         columns: ':visible:not(.not-export-col)',                
	        //     },
	        //     filename: 'Campus Information',
	        //     orientation: 'portrait',
	        //     pageSize: 'A4',
	        //     title : 'Campus Information Report'
	        // },
	        // 'colvis'
	        // ]

	        // }).container().appendTo($('#button'));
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