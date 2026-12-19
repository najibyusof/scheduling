@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Course</span></h1>
    <p class="hope-page-subtitle">Update course details, constraints, activities and lecturer assignments.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-book"></i>Pre-settings</span>
        <span><i class="fa fa-pencil"></i>Edit existing course</span>
    </div>
</div>
@endsection
@section('customCssImport')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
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
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-book"></i> Course details</h3>
                    <p class="hope-card-subtitle">Update the course information and related teaching setup.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit course</span>
            </div>
            <form role="form" id="editSubjectForm">
            @csrf
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Course Code</label><span class="text-red">*</span>
                        <input type="text" id="displaycode" name="displaycode" class="form-control" value="{{$subject->subject_code}}" disabled/>
                        <input type="hidden" id="code" name="code" class="form-control" value="{{$subject->subject_code}}"/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Course Name</label><span class="text-red">*</span>
                        <input type="text" id="displayname" name="displayname" class="form-control" value="{{$subject->subject_name}}" disabled/>
                        <input type="hidden" id="name" name="name" class="form-control" value="{{$subject->subject_name}}"/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Faculty</label>
                        <select id="faculty" name="faculty" class="form-control selecttwo">
                            <option value="">Select Faculty</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->id }}" {{ $subject->faculty_id==$faculty->id? 'selected':'' }}>{{ $faculty->code .' - '. $faculty->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <textarea class="form-control" type="text" name="description" required="" style="display:none">{{$subject->subject_description}}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-minus-circle" style="margin-right: 10px; margin-left: 10px;"></i>Constraint
        </h4>

        <div class="box hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <ul>
                            <li>
                                <input type="checkbox" name="overrecess" style="margin-right: 10px; cursor: pointer;" {{ $subject->over_recess_hour=='Y'? 'checked':'' }}>
                                <label>Can be over Recess Hour</label>
                            </li>
                            <li>
                                <input type="checkbox" name="slotmorning" style="margin-right: 10px; cursor: pointer;" {{ $subject->morning_slot_only=='Y'? 'checked':'' }}>
                                <label>Slot should be only in the morning</label>
                            </li>
                            <li>
                                <input type="checkbox" name="slotafternoon" style="margin-right: 10px; cursor: pointer;" {{ $subject->afternoon_slot_only=='Y'? 'checked':'' }}>
                                <label>Slot should be only in the afternoon</label>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-minus-circle" style="margin-right: 10px; margin-left: 10px;"></i>Teaching & Learning Activity
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addActivity"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Activity</button>
            </span>
        </h4>

        <div class="box hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <table id="result" class="table table-striped">
                            <tr>
                                <th>Schedule Type</th>
                                <th>Study Mode</th>
                                <th>Teaching and Learning Activity</th>
                                <th>Frequency</th>
                                <th>&nbsp;</th>
                            </tr>
                            @foreach($sactivities as $sactivity)
                            <tr>
                                <td><select class='form-control'>
                                        <option value=''>Select Schedule Type</option>
                                        @foreach ($paterns as $patern)
                                            <option value="{{ $patern->id}}" {{ $sactivity->patern_id==$patern->id? 'selected':''}} required>{{ $patern->name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><select class='form-control'>
                                        <option value=''>Select Study Mode</option>
                                        @foreach ($modes as $mode)
                                            <option value="{{ $mode->id}}" {{ $sactivity->study_mode_id==$mode->id? 'selected':''}} required>{{ $mode->study_mode_name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><select class='form-control'>
                                        <option value=''>Select Activity</option>
                                        @foreach ($activity as $act)
                                            <option value="{{ $act->id}}" {{ $sactivity->activity_id==$act->id? 'selected':''}} required>{{ $act->name}}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><select class='form-control'>
                                        @for ($a=1;$a<21;$a++)
                                            <option value="{{ $a}}" {{ $sactivity->frequency==$a? 'selected':''}} required>{{ $a}}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td align="right"><button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button></td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px">
            <i class="fa fa-user-plus" style="margin-right: 10px; margin-left: 10px;"></i>List of Lecturer
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addLecturer"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Lecturer</button>
            </span>
        </h4>

        <div class="box hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12">
                        <form id="lecturerlist" action="index.html" method="post">
                            <table id="result1" class="table table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Lecturer Name</th>
                                        <th>Teaching & Learning Activity</th>
                                        <th>Campus</th>
                                        <th>Faculty</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </form>
                    </div>
                </div>
            <div class="row">
                <div class="col-sm-12">
                    <button type="button" name="deleteLecturer" class="deleteLecturer btn btn-danger btn-sm del-modal pull-right">Delete</button>
                </div>
            </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save editSubject"> Save</button>
                    <a href="{{ route('subject.edit',encrypt($subject->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('subject.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>

        </form>
    </div>
</div>

<!-- Modal -->
<div id="addMdl" class="modal fade" role="dialog">
    <div class="modal-dialog" style="width:80%">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader">Search Lecturer</h4>
            </div>
            <div class="modal-body w-75" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
@endif
@include('adminLTE.partial.delModal')
@endsection
@section('scripts')
    <script src="{{ asset('js/select2.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>

    <script type="text/javascript">
        var mode = {!! json_encode($modes->toArray(), JSON_HEX_TAG) !!};
        var schedule = {!! json_encode($paterns->toArray(), JSON_HEX_TAG) !!};
        var activity = {!! json_encode($activity->toArray(), JSON_HEX_TAG) !!};
        var sactivities = {!! json_encode($sactivities->toArray(), JSON_HEX_TAG) !!};

        function removeRow(obj){
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.value == true) {
                    $(obj).closest('tr').remove();
                }
            });
        }

        $(document).ready(function() {

            $('.selecttwo').select2();
            var globalID = "{{encrypt($subject->id)}}";

            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            $('body').on('click','.addActivity',function () {
                var obj = "<tr>";

                var ddSchedule = "<select class='form-control'>";
                ddSchedule += "<option value=''>Select Schedule Type</option>";
                for (var i=0; i<schedule.length; i++){
                    ddSchedule += "<option value='" + schedule[i].id + "'>" + schedule[i].name + "</option>";
                }
                ddSchedule += "</select>";

                var ddStudyMode = "<select class='form-control'>";
                ddStudyMode += "<option value=''>Select Study Mode</option>";
                for (var i=0; i<mode.length; i++){
                    ddStudyMode += "<option value='" + mode[i].id + "'>" + mode[i].study_mode_name + "</option>";
                }
                ddStudyMode += "</select>";

                var ddActivity = "<select class='form-control'>";
                ddActivity += "<option value=''>Select Activity</option>";
                for (var i=0; i<activity.length; i++){
                    ddActivity += "<option value='" + activity[i].id + "'>" + activity[i].name + "</option>";
                }
                ddActivity += "</select>";

                var ddFrequency = "<select class='form-control'>";
                for (var i=1; i<21; i++){
                    ddFrequency += "<option value='" + i + "'>" + i + "</option>";
                }
                ddFrequency += "</select>";

                obj += "<td>" + ddSchedule + "</td>";
                obj += "<td>" + ddStudyMode + "</td>";
                obj += "<td>" + ddActivity + "</td>";
                obj += "<td>" + ddFrequency + "</td>";
                obj += "<td align='right'><button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button></td>";
                obj += "</tr>";
                $("#result").append(obj);
            });

            $('body').on('click','.addLecturer',function () {
                var id = "{{ $subject->id }}" ;
                $.get('/admin/subject/searchLecturerModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');

                    $('.selecttwo').select2();
                });
            });

            $('body').on('click','#submitMdl',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);
                $("#cmbLecturer2").children("option").each(function(){
                    var $this = $(this);
                    dataFrm.append('lecturer[]', $(this).val());
                });
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('subject.storeLecturer') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#addMdl').modal('hide');
                                $('#result1').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
                                //$('#addMdl').modal('hide');
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value)
                                {
                                    setTimeout(function() {
                                        toastr.options = {
                                        closeButton: true,
                                        progressBar: true,
                                        showMethod: 'slideDown',
                                        positionClass : 'toast-top-right',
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

            $('.editSubject').click(function(event){

                event.preventDefault();

                var table = document.getElementById("result");
                var data="";
                for (var i = 1; i< table.rows.length;  i++) {
                    row = table.rows[i];
                    for (var j=0; j<4;  j++) {
                        col = row.cells[j];
                        if (col.firstChild.value==""){
                            switch(j){
                                case 0:
                                    msg = "Please select schedule type";
                                    break;
                                case 1:
                                    msg = "Please select study mode";
                                    break;
                                case 2:
                                    msg = "Please select activity";
                                    break;
                            }

                            toastr.error(msg, 'Error');
                            return;
                        }

                        if (j==0){
                            if (data==""){
                                data += col.firstChild.value;
                            }  else {
                                data += "|" + col.firstChild.value;
                            }
                        }

                        if (j>0){
                            data += "~" + col.firstChild.value;
                        }
                    }
                }

                var fd = new FormData($("#editSubjectForm")[0]);
                fd.append('lstActivity',data);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, update it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('subject.update',encrypt($subject->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('subject.view') }}';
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
                    toastr.error('Data not updated.', 'Canceled!');
                })
            });

            var table1 = $('#result1').DataTable( {
				"processing": true,
				"responsive" : true,
				'ordering' : true,
				"paging":   true,
				"info":   true,
				"searching": true,
				"pageLength": 10,
				"pagingType": "full_numbers",
				"lengthMenu": [ 10, 25, 50, 75, 100 ],
                "columnDefs": [{ "orderable": true, "targets": 0 }],
                "ajax": {
                    "url": "{{ route('subject.viewLecturer') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($subject->id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {
                        "data": "lecturer.user",
                        "render": function ( data, type, row, meta ) {
                            return data.name + " (" + data.username + ")";
                        }
                    },
                    {
                        "data": "teachinglearning.name",
                        "defaultContent": ""
                    },
                    {
                        "data" : "lecturer.campus.name",
                        "defaultContent": ""
                    },
                    {
                        "data" : "lecturer.department.name",
                        "defaultContent": ""
                    },
                    {
                        "data": "id",
                        "class" : "text-right",
                        "render": function ( data, type, row, meta ) {
                            // return '<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/subject/deleteLecturer/' + data + '">&nbsp; Delete</button>' + "&nbsp" ;
                            return '<input type="checkbox" class="deleteCheckbox" name="deletelecturer[]" value="'+data+'">';
                        }
                    }
                ],
            });

            $('.deleteLecturer').click(function(event){
                var sublecturer = [];
                event.preventDefault();
                var dataFrm = new FormData($('#lecturerlist')[0]);
                $('#result1 tbody tr td input:checkbox:checked').each(function(){
                    sublecturer.push($(this).val());
                });
                console.log(sublecturer);
                dataFrm.append('subjectLecturer', sublecturer);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('subject.deleteLecturer') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#result1').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
                                $('#addMdl').modal('hide');
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value)
                                {
                                    setTimeout(function() {
                                        toastr.options = {
                                        closeButton: true,
                                        progressBar: true,
                                        showMethod: 'slideDown',
                                        positionClass : 'toast-top-right',
                                        timeOut: 4000
                                        };
                                    toastr.error(value);
                                    }, 100);
                                });
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Lecturer not deleted.', 'Canceled!');
                });
            });
        });
    </script>

@endsection
