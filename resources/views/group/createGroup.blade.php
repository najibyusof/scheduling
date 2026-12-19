@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Student Groups</span></h1>
    <p class="hope-page-subtitle">Add a student group with its course, study mode, capacity and linked programs.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-users"></i>Pre-settings</span>
        <span><i class="fa fa-asterisk"></i>Required fields marked *</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-users"></i> Student group details</h3>
                    <p class="hope-card-subtitle">Choose the course and study mode, then set the group code, status and capacity.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New group</span>
            </div>
            <form role="form" id="createGroupForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label>Course Name</label><span class="text-red">*</span>
                            <select class="form-control selecttwo" id="course" name="course">
                                <option selected value="">Select Course</option>
                                @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{$course->subject_code.' - '.$course->subject_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Student Groups Code</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" maxlength="15" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Study Mode</label><span class="text-red">*</span>
                            <select class="form-control" id="studymode" name="studymode">
                                <option selected value="">Select Study Mode</option>
                                @foreach($modes as $mode)
                                <option value="{{ $mode->id }}">{{$mode->study_mode_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Group Status</label><span class="text-red">*</span>
                            <select class="form-control" id="groupstatus" name="groupstatus">
                                <option selected value="">Select Group Status</option>
                                @foreach($groupstatuses as $groupstatus)
                                <option value="{{ $groupstatus->id }}">{{$groupstatus->group_status_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 form-group">
                            <label>Student Groups Capacity</label><span class="text-red">*</span>
                            <input type="text" id="capacity" name="capacity" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Student Groups Description</label>
                            <textarea class="form-control" type="text" name="description"></textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus</label><span class="text-red">*</span>
                            <select class="form-control selecttwo" id="campus" name="campus">
                                <option selected value="">Select Campus</option>
                                @foreach($campuses as $campus)
                                <option value="{{ $campus->id }}">{{ $campus->code .' - '. $campus->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Faculty</label>
                            <select class="form-control selecttwo" id="faculty" name="faculty">
                                <option selected value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}">{{ $faculty->code .' - '. $faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-building" style="margin-right: 10px; margin-left: 10px;"></i>List of Programs
        </h4>

        <div class="box hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <div class="row">
                            <div class="col-sm-6 form-group">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <input type="text" id="programFrom" class="form-control" style="margin-bottom: 5px;" placeholder="Search Program To Be Selected">
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="button" class="btn btn-primary btn-lg col-sm-6 addtoprogram"><i class="fa fa-angle-right"></i></button>
                                        <button type="button" class="btn btn-primary btn-lg col-sm-6 addalltoprogram"><i class="fa fa-angle-double-right"></i></button>
                                    </div>
                                    <div class="col-sm-12">
                                        <select id="cmbProgram1" class="form-control" style="height:200px" multiple="multiple">
                                            @foreach ($programs as $program)
                                                <option value="{{ $program->id }}">
                                                    {{ $program->program_code }} - {{ $program->program_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 form-group">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <input type="text" id="programTo" class="form-control" style="margin-bottom: 5px;" placeholder="Search Program To Be Removed">
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="button" class="btn btn-primary btn-lg col-sm-6 removeallfromprogram"><i class="fa fa-angle-double-left"></i></button>
                                        <button type="button" class="btn btn-primary btn-lg col-sm-6 removefromprogram"><i class="fa fa-angle-left"></i></button>
                                    </div>
                                    <div class="col-sm-12">
                                        <select id="cmbProgram2" class="form-control" style="height:200px" multiple="multiple">
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createGroup"> Save</button>
                    <a href="{{ route('group.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('group.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
<script type="text/javascript">
var group1 = {!! json_encode($programs->toArray(), JSON_HEX_TAG) !!};
$(document).ready(function() {

    $('.selecttwo').select2({theme:"bootstrap"});
    // $(document).on('change','#faculty', function(){
    //     changeFaculty($(this).val());
    // });

    $(document).on('keyup','#programFrom', function(){
        var ddProgram='';
        $("#cmbProgram1").html('');
        for (var i=0; i<group1.length; i++){
            if (group1[i].program_name.search($(this).val())!=-1 || group1[i].program_code.search($(this).val())!=-1){
                ddProgram = "<option value='" + group1[i].id + "'>" + group1[i].program_code + " - " + group1[i].program_name + "</option>";
                $("#cmbProgram1").append(ddProgram);
            }
        }
    });

    $(document).on('keyup','#programTo', function(){
        var ddRole='';
        $("#cmbProgram2").html('');
        for (var i=0; i<group1.length; i++){
            if (group2[i].group_name.search($(this).val())!=-1){
                ddRole = "<option value='" + group2[i].id + "'>" + group2[i].group_name + "</option>";
                $("#cmbProgram2").append(ddRole);
            }
        }
    });

    $(document).on('click','.addtoprogram', function(){
        var objhtml = "";
        $("#cmbProgram1").children("option:selected").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram2").append(objhtml);

    });

    $(document).on('click','.addalltoprogram', function(){
        var objhtml = "";
        $("#cmbProgram1").children("option").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram2").append(objhtml);
    });

    $(document).on('click','.removefromprogram', function(){
        var objhtml = "";
        $("#cmbProgram2").children("option:selected").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram1").append(objhtml);
    });

    $(document).on('click','.removeallfromprogram', function(){
        var objhtml = "";
        $("#cmbProgram2").children("option").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram1").append(objhtml);
    });

    // function changeFaculty(facultyID){
    //     var op = '';
    //
    //     $.ajax({
    //         type : 'GET',
    //         url : '{{ route('subject.facultysubject') }}',
    //         data : {'id':facultyID},
    //         success : function(data){
    //             op += '<option value="">Select Course</option>';
    //             for (var i=0; i<data.length; i++){
    //                 op += '<option value="' + data[i].id + '">' + data[i].subject_code + ' - ' + data[i].subject_name + '</option>';
    //             }
    //
    //             $('#course').html('');
    //             $('#course').append(op);
    //         },
    //         error : function(){
    //             alert('Failed');
    //         }
    //     });
    // }

    $('.createGroup').click(function(event){

        event.preventDefault();

        var fd = new FormData($("#createGroupForm")[0]);
        $("#cmbProgram2").children("option").each(function(){
            var $this = $(this);
            fd.append('lstProgram[]', $(this).val());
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
                    url: '{{ route('group.store') }}',
                    data: fd,
                    dataType:'JSON',
                    type:'POST',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        window.location.href = '{{ route('group.view') }}';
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
            toastr.error('Data not created.', 'Canceled!');
        })
    });
});

</script>

@endsection
