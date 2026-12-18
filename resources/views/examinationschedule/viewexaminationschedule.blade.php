@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Examination Timetable</span>
    </h1>
@endsection
@section('content')
<div class="row">
  @if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
  @else
    <input type="hidden" id="hidStatus" value="-">
  @endif
  <div class="col-md-12">
    <div class="box">
      <div class="box-header row">
        <div class="col-md-6">
            <h3 class="box-title">
              <div class="fa fa-reorder"></div>&nbsp;List of Examination Timetable
            </h3>
        </div>
        <div class="col-md-6">
          <div id="button" class="pull-right">
              <a href="{{ route('examinationschedule.create') }}" class="btn btn-primary pull-right" style="margin-left: 5px;">
                <span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
              </a>
          </div>
        </div>
      </div>
      <div class="col-xs-12 text-center" id="divLoader">
        <button type="button" class="btn btn-default btn-lrg ajax" title="Ajax Request">
          <i class="fa fa-spin fa-refresh"></i>&nbsp; Processing... 
        </button>
      </div>
      <div class="box-body">
      	<table id="result" class="table table-striped">
          <thead>
            <tr>
              <th>Name</th>
              <th>Description</th>
              <th>Timeslot</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($timetables as $timetable)
            <tr>
            	<td>{{$timetable->name}}</td>
            	<td>{{$timetable->description}}</td>
            	<td>{{$timetable->examtimeslot->name}}</td>
            	<td>{{$timetable->start_date->format('d-m-Y')}}</td>
              <td>{{$timetable->end_date->format('d-m-Y')}}</td>
            	<td>
                    <div class = "btn-group">   
                      <button type = "button" class = "btn btn-default dropdown-toggle" data-toggle = "dropdown">
                          Action 
                        <span class = "caret"></span>
                      </button>
                       
                      <ul class = "dropdown-menu" role = "menu">
                        <li>
                          <a href="#" onclick="generateTimeSlot('{{ encrypt($timetable->examinations_id)}}')">Generate</a>
                        </li>
                        <li>
                          <a href="#" onclick="dropTimeSlot('{{encrypt($timetable->examinations_id)}}')">Drop</a>
                        </li>
                        <li>
                          <a href = "{{ route('examinationschedule.viewfullcalendar',encrypt($timetable->examinations_id)) }}">Calendar</a>
                        </li>
                        <li>
                          <a href="{{ route('examinationschedule.exportexamtimetable',encrypt($timetable->examinations_id)) }}">Export</a>
                        </li>
                        <li>
                          <a href="{{ route('examinationschedule.edit',encrypt($timetable->examinations_id)) }}">Edit</a>
                        </li>
                        <li>
                          <a href="#" onclick="deleteTimetable('{{ encrypt($timetable->examinations_id)}}')">Delete</a>
                        </li>
                      </ul>
                    </div> 
              </td>
            </tr>
            @endforeach
          </tbody>
  	  </div>
    </div>
  </div>
</div>
@endsection
@section('scripts')
	<script type="text/javascript">
		$("#divLoader").hide();

    function generateTimeSlot($id){
      var id = $id;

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
          $.ajax({
            url: '{{ route('examinationschedule.generate') }}',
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
              window.location.href = '{{ route('examinationschedule.view') }}';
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
              },
              timeout: 1200000
          });
        }
      }).catch(function(error){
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
            url: '{{ route('examinationschedule.dropSchedular') }}',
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
              window.location.href = '{{ route('examinationschedule.view') }}';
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
            url: '{{ route('examinationschedule.delete') }}',
            data: {
              "id": id,
            },
            dataType:'JSON',
            type:'POST',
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
        toastr.error('Data not deleted.', 'Canceled!');
      })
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
            url: '{{ route('examinationschedule.duplicate') }}',
            data: {
              "id": id,
            },
            dataType:'JSON',
            type:'POST',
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
        toastr.error('Data not duplicated.', 'Canceled!');
      })
    }

		$(document).ready(function() {
      if ($("#hidStatus").val()!="-"){
        toastr.success($("#hidStatus").val(), 'Success!');
        $("#hidStatus").val("-");
      }

			var table = $('#result').DataTable( {
	          "aaSorting": [0, 'desc'],
	          "paging":   true,
	          "ordering": true,
	          "info":     true,
	          "searching" : true,
	          "columnDefs": [
	              { "orderable": false, "targets": [4] }
	          ],
	          "pagingType": "simple_numbers",
	          "lengthMenu": [ 10, 25, 50, 75, 100 ] ,
	          "lengthChange": true ,
	          "pageLength" : 10 ,
	          "language": {
	              "paginate": {
	                  "next": ">",
	                  "previous" : "<"
	              }
	          }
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
	              filename: 'Time Slot Information',
	              orientation: 'portrait',
	              pageSize: 'A4',
	              title : 'Time Slot Information Report'
	          },
	          'colvis'
	          ]

	          }).container().appendTo($('#button'));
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
