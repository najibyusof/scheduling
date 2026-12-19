@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Course</span></h1>
    <p class="hope-page-subtitle">Add a course with its faculty, constraints and teaching and learning activities.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-book"></i>Pre-settings</span>
        <span><i class="fa fa-asterisk"></i>Required fields marked *</span>
    </div>
</div>
@endsection
@section('customCssImport')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-book"></i> Course details</h3>
                    <p class="hope-card-subtitle">Enter the course code, name, faculty and description.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New course</span>
            </div>
            <form role="form" id="createSubjectForm">
            @csrf
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Course Code</label><span class="text-red">*</span>
                        <input type="text" id="code" name="code" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Course Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Faculty</label>
                        <select id="faculty" name="faculty" class="form-control selecttwo">
                        	<option value="">Select Faculty</option>
                        	@foreach ($faculties as $faculty)
                        		<option value="{{ $faculty->id }}">{{ $faculty->code .' - '. $faculty->name }}</option>
                        	@endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Course Description</label><span class="text-red">*</span>
                        <textarea class="form-control" type="text" name="description" required=""></textarea>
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
                                <input type="checkbox" name="overrecess" style="margin-right: 10px; cursor: pointer;">
                                <label>Can be over Recess Hour</label>
                            </li>
                            <li>
                                <input type="checkbox" name="slotmorning" style="margin-right: 10px; cursor: pointer;">
                                <label>Slot should be only in the morning</label>
                            </li>
                            <li>
                                <input type="checkbox" name="slotafternoon" style="margin-right: 10px; cursor: pointer;">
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
                                <th>Activity</th>
                                <th>Frequency</th>
                                <th>&nbsp;</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createSubject"> Save</button>
                    <a href="{{ route('subject.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('subject.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>
@endif
@endsection
@section('scripts')
<script src="{{ asset('js/select2.js') }}"></script>

    <script type="text/javascript">
        var mode = {!! json_encode($modes->toArray(), JSON_HEX_TAG) !!};
        var schedule = {!! json_encode($paterns->toArray(), JSON_HEX_TAG) !!};
        var activity = {!! json_encode($activity->toArray(), JSON_HEX_TAG) !!};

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
                obj += "<td>"+ ddFrequency + "</td>";
                obj += "<td align='right'><button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button></td>";
                obj += "</tr>";
                $("#result").append(obj);
            });

            $('.createSubject').click(function(event){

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

                var fd = new FormData($("#createSubjectForm")[0]);
                fd.append('lstActivity',data);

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
                            url: '{{ route('subject.store') }}',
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
                    toastr.error('Data not created.', 'Canceled!');
                })
            });
      });

    </script>

@endsection
