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
          
        </table>
  	  </div>
    </div>
  </div>
</div>
<div id="examGenerateModal" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body" id="addMdl_body">
                <div class="row">
                    <div class="col-xs-12 text-center hope-modal-loader" id="examGenerateLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax hope-modal-loader-btn">
                            <i class="fa fa-spin fa-refresh" style="font-size: 36px"></i><br>&nbsp; Processing examination schedule generation. <br>Please wait, this process will take some <br>time to complete ...
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-center" id="examGenerateProgressWrap" style="display: none; padding: 0 25px 20px 25px;">
                        <div class="progress" style="height: 22px; margin-bottom: 8px; background-color: #e9ecef; border-radius: 4px; overflow: hidden;">
                            <div id="examGenerateProgressBar" class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%; line-height: 22px; background-color: #742b88; color: #fff; font-weight: 600; transition: width 0.2s ease;">0%</div>
                        </div>
                        <div id="examGenerateProgressText" style="color: #555; font-size: 14px;">Preparing examination schedule generation...</div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12" id="examGenerateSummaryWrap" style="display: none; padding: 0 25px 25px 25px; text-align: left;">
                        <h4 style="margin-top: 0; font-weight: 600;">Examination schedule generation summary</h4>
                        <p id="examGenerateSummaryMessage" style="margin-bottom: 12px;"></p>
                        <table class="table table-bordered" style="margin-bottom: 12px;">
                            <tbody>
                                <tr><th style="width: 55%;">Data processed</th><td id="examGenerateSummaryProcessed">0</td></tr>
                                <tr><th id="examGenerateSummaryTotalLabel">Total exam papers</th><td id="examGenerateSummaryTotal">0</td></tr>
                                <tr><th>Successful slots</th><td id="examGenerateSummarySuccessful">0</td></tr>
                                <tr><th>Unsuccessful slots</th><td id="examGenerateSummaryUnsuccessful">0</td></tr>
                                <tr><th>Time taken</th><td id="examGenerateSummaryDuration">-</td></tr>
                            </tbody>
                        </table>
                        <div id="examGenerateSummaryReasonsWrap" style="display: none; margin-bottom: 12px;">
                            <strong>Unscheduled reasons</strong>
                            <ul id="examGenerateSummaryReasons" style="margin: 6px 0 0 18px; padding: 0;"></ul>
                        </div>
                        <div id="examGenerateSummaryUnscheduledWrap" style="display: none; margin-bottom: 12px;">
                            <strong>Unscheduled exam papers</strong>
                            <ul id="examGenerateSummaryUnscheduled" style="margin: 6px 0 0 18px; padding: 0;"></ul>
                        </div>
                        <div id="examGenerateSummaryErrorsWrap" style="display: none; margin-bottom: 12px;">
                            <strong>Details</strong>
                            <ul id="examGenerateSummaryErrors" style="margin: 6px 0 0 18px; padding: 0;"></ul>
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary" id="examGenerateSummaryContinueBtn">View examination timetable</button>
                            <button type="button" class="btn btn-warning" id="examGenerateSummaryRetryBtn" style="display: none;">Retry unscheduled</button>
                            <button type="button" class="btn btn-default" id="examGenerateSummaryCloseBtn" style="display: none;">Close</button>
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
		$("#divLoader").hide();

    var EXAM_SESSION_TIMEOUT_ACCEPT = 'application/json, application/x-ndjson';
    function isExamSessionTimeoutResponse(response) {
        return (response.redirected && response.url.replace(/\/+$/, '').endsWith('/login')) || response.status === 401 || response.status === 419;
    }

    var examGenerateStartedAt = null;

    function formatExamGenerateDuration(seconds){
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

    function resetExamGenerateProgress(){
        $('#examGenerateLoader').hide();
        $('#examGenerateProgressBar').css('width', '0%').attr('aria-valuenow', 0).text('0%');
        $('#examGenerateProgressText').text('Preparing examination schedule generation...');
        $('#examGenerateSummaryWrap').hide();
        $('#examGenerateProgressWrap').show();
    }

    function updateExamGenerateProgress(processed, total){
        processed = parseInt(processed, 10) || 0;
        total = parseInt(total, 10) || 0;
        var percent = total > 0 ? Math.min(100, Math.round((processed / total) * 100)) : 0;
        $('#examGenerateProgressBar').css('width', percent + '%').attr('aria-valuenow', percent).text(percent + '%');
        if (total > 0) {
            var shown = Math.min(processed, total);
            $('#examGenerateProgressText').text('Processing exam paper ' + shown + ' of ' + total + ' (' + percent + '%)');
        }
    }

        function closeExamGenerateDialog(){
        $('#examGenerateProgressWrap').hide();
        $('#examGenerateSummaryWrap').hide();
        $('#examGenerateModal').modal('hide');
        $(".dropdown-toggle").attr('disabled', false);
    }

    function showExamGenerateSummary(response, durationSeconds){
        response = response || {success: false, remark: 'Error generating examination schedule.'};
        var success = response.success === true;
        var summary = response.summary || {};
        var total = parseInt(summary.total, 10) || 0;
        var pending = parseInt(summary.pending, 10) || 0;
        var isRetry = summary.retry === true;
        var processed = parseInt(summary.processed, 10) || 0;
        var successful = parseInt(summary.successful, 10) || 0;
        var unsuccessful = parseInt(summary.unsuccessful, 10) || 0;
        var reasons = Array.isArray(summary.reasons) ? summary.reasons : [];
        var errors = (response.errors && response.errors.length) ? response.errors : [];
        var message = response.remark ? response.remark : (success ? 'Examination schedule generation completed.' : 'Error generating examination schedule.');

        $('#examGenerateSummaryMessage').removeClass('text-success text-danger').addClass(success ? 'text-success' : 'text-danger').text(message);
        $('#examGenerateSummaryProcessed').text(processed);
        $('#examGenerateSummaryTotalLabel').text(isRetry ? 'Pending exam papers' : 'Total exam papers');
        $('#examGenerateSummaryTotal').text(isRetry ? pending : total);
        $('#examGenerateSummarySuccessful').text(successful);
        $('#examGenerateSummaryUnsuccessful').text(unsuccessful);
        $('#examGenerateSummaryDuration').text(formatExamGenerateDuration(durationSeconds));

        $('#examGenerateSummaryReasons').empty();
        if (reasons.length > 0) {
            $.each(reasons, function(index, item){
                var label = (item && item.reason) ? item.reason : 'Unknown reason';
                var count = parseInt(item && item.count, 10) || 0;
                $('#examGenerateSummaryReasons').append($('<li></li>').text(count + ' - ' + label));
            });
            $('#examGenerateSummaryReasonsWrap').show();
        } else {
            $('#examGenerateSummaryReasonsWrap').hide();
        }

        var unscheduled = Array.isArray(summary.unscheduled) ? summary.unscheduled : [];
        $('#examGenerateSummaryUnscheduled').empty();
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
                $('#examGenerateSummaryUnscheduled').append($group);
            });
            $('#examGenerateSummaryUnscheduledWrap').show();
        } else {
            $('#examGenerateSummaryUnscheduledWrap').hide();
        }

        $('#examGenerateSummaryErrors').empty();
        if (errors.length > 0) {
            $.each(errors, function(index, value){
                $('#examGenerateSummaryErrors').append($('<li></li>').text(value));
            });
            $('#examGenerateSummaryErrorsWrap').show();
        } else {
            $('#examGenerateSummaryErrorsWrap').hide();
        }

        $('#examGenerateSummaryContinueBtn').toggle(success).off('click').on('click', function(){
            closeExamGenerateDialog();
            window.location.href = '{{ route('examinationschedule.view') }}';
        });
        $('#examGenerateSummaryCloseBtn').toggle(!success).off('click').on('click', function(){
            closeExamGenerateDialog();
        });
        $('#examGenerateSummaryRetryBtn').toggle(unscheduled.length > 0).off('click').on('click', function(){
            if (currentExamGenerateId) {
                startExamGenerate(currentExamGenerateId, true);
            }
        });

        $('#examGenerateLoader').hide();
        $('#examGenerateProgressWrap').hide();
        $('#examGenerateSummaryWrap').show();
    }

    function finishExamGenerate(response){
        var elapsed = examGenerateStartedAt ? (Date.now() - examGenerateStartedAt) / 1000 : null;
        showExamGenerateSummary(response, elapsed);
    }

    var currentExamGenerateId = null;

    function startExamGenerate(id, isRetry){
          resetExamGenerateProgress();
          examGenerateStartedAt = Date.now();
          $(".dropdown-toggle").attr('disabled', true);
          $('#examGenerateModal').modal('show');
          var body = new URLSearchParams();
          body.append('id', id);
          body.append('stream', '1');
          if (isRetry) {
            body.append('retry', '1');
          }
          fetch('{{ route('examinationschedule.generate') }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
              'Accept': EXAM_SESSION_TIMEOUT_ACCEPT
            },
            body: body.toString()
          }).then(function(response){
            if (isExamSessionTimeoutResponse(response)) {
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
                updateExamGenerateProgress(message.total_process, message.total_data);
              } else if (message.type === 'done') {
                finished = true;
                finishExamGenerate(message);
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
                    finishExamGenerate({success: false, remark: 'Generation stream ended unexpectedly.'});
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
            closeExamGenerateDialog();
            toastr.error('Error generating examination schedule.', 'Error!');
          });
    }

    function generateTimeSlot($id){
      var id = $id;
      currentExamGenerateId = id;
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
          startExamGenerate(id, false);
        }
      }).catch(function(error){
        closeExamGenerateDialog();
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

			var table = $('#result').DataTable({
                "serverSide": true,
                "processing": true,
                "serverMethod": "post",
                "responsive": true,
                "ordering": true,
                "paging": true,
                "info": true,
                "searching": true,
                "pageLength": 10,
                "pagingType": "full_numbers",
                "lengthMenu": [ 10, 25, 50, 75, 100 ],
                "columnDefs": [{ "orderable": false, "targets": -1 }],
                "ajax": {
                    "url": "{{ route('datatable.data', ['module' => 'examinationschedule']) }}",
                    "data": function (d) {
                        var $scope = $('#search-form').length ? $('#search-form') : $('form').first();
                        $scope.find('input[name],select[name],textarea[name]').each(function () {
                            var name = $(this).attr('name') || this.id;
                            if (name && name !== '_token') { d[name] = $(this).val(); }
                        });
                    },
                    "dataSrc": "data"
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
