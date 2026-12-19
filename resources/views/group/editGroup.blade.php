@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Student Groups</span></h1>
    <p class="hope-page-subtitle">Update group details, status, capacity and linked programs.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-users"></i>Pre-settings</span>
        <span><i class="fa fa-pencil"></i>Edit existing group</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-users"></i> Student group details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the student group directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit group</span>
            </div>
            <form role="form" id="editGroupForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label>Course Name</label><span class="text-red">*</span>
                            <select class="form-control selecttwo" id="course" name="course">
                                <option selected value="">Select Course</option>
                                @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ ($group->subject_id==$subject->id)? 'selected':'' }}>{{ $subject->subject_code .' - '. $subject->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Student Groups Code</label>
                            <input type="text" id="name" name="name" required="true" maxlength="15" class="form-control" value="{{ $group->group_name }}" readonly/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Study Mode</label><span class="text-red">*</span>
                            <select class="form-control" id="studymode" name="studymode">
                                <option selected value="">Select Study Mode</option>
                                @foreach($modes as $mode)
                                <option value="{{ $mode->id }}" {{$group->study_mode_id==$mode->id? 'selected':''}}>{{$mode->study_mode_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Group Status</label><span class="text-red">*</span>
                            <select class="form-control" id="groupstatus" name="groupstatus">
                                <option selected value="">Select Group Status</option>
                                @foreach($groupstatuses as $groupstatus)
                                <option value="{{ $groupstatus->id }}" {{$group->group_status_id==$groupstatus->id? 'selected':''}}>{{$groupstatus->group_status_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 form-group">
                            <label>Student Groups Capacity</label><span class="text-red">*</span>
                            <input type="text" id="capacity" name="capacity" required="true" class="form-control" value="{{ $group->capacity }}" required/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Student Groups Description</label>
                            <textarea class="form-control" type="text" name="description">{{ $group->group_description }}</textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus</label>
                            <input type="text" class="form-control" value="{{ optional($group->campus)->code .' - '. optional($group->campus)->name }}" readonly/>
                            <input type="hidden" id="campus" name="campus" value="{{ $group->campus_id }}"/>
                            {{-- <select class="form-control selecttwo" id="campus" name="campus" readonly>
                                <option selected value="">Select Campus</option>
                                @foreach($campuses as $campus)
                                <option value="{{ $campus->id }}" {{$group->campus_id==$campus->id? 'selected':''}}>{{ $campus->code .' - '. $campus->name }}</option>
                                @endforeach
                            </select> --}}
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Faculty</label>
                            <select class="form-control selecttwo" id="faculty" name="faculty">
                                <option selected value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}" {{$group->faculty_id==$faculty->id? 'selected':''}}>{{ $faculty->code .' - '. $faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Student Groups Status</label><span class="text-red">*</span><br>
                            <label class="hope-status-switch"><input type="checkbox" id="active_status" class="active-status" data-key="{{ encrypt($group->id) }}" name="active_status" {{ $group->isActive=="Y"? 'checked':'' }}><span>{{ $group->isActive=="Y" ? 'Active' : 'Inactive' }}</span></label>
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
                                            @if(!is_null($programs))
                                                @foreach ($programs as $program)
                                                <option value="{{ $program->id }}">
                                                    {{ $program->program_code }} - {{ $program->program_name }}
                                                </option>
                                                @endforeach
                                            @else
                                                <option value=""></option>
                                            @endif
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
                                            @foreach ($gprograms as $gprogram)
                                            <option value="{{ $gprogram->program_id }}">
                                                {{ $gprogram->program->program_code }} - {{ $gprogram->program->program_name }}
                                            </option>
                                            @endforeach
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
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editGroup"> Save</button>
                    <a href="{{ route('group.edit',encrypt($group->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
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
$(document).ready(function() {
    var group1 = {!! json_encode($programs->toArray(), JSON_HEX_TAG) !!};
    var group2 = {!! json_encode($gprograms->toArray(), JSON_HEX_TAG) !!};
    var programs = {!! json_encode($allprograms->toArray(), JSON_HEX_TAG) !!};
    $('.selecttwo').select2({theme:"bootstrap"});
    $('body').on('click','#active_status',function () {
        var status = "";
        if (this.checked) {
            status = "Y";
        } else {
            status = "N";
        }

        var token = '{{ csrf_token() }}';
        var id = $(this).data('key');
        var dataFrm = new FormData();
        dataFrm.append('id',id);
        dataFrm.append('status',status);
        dataFrm.append('_token',token);

        $.ajax({
            type : 'POST',
            url : '{{ route('group.updatestatus') }}',
            processData : false ,
            contentType : false ,
            data : dataFrm,
            success : function(data){
                window.location.href = '{{ route('group.edit', encrypt($group->id)) }}';
            },
            error: function(jqXhr, json, errorThrown)
            {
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
    });

    $(document).on('change','#faculty', function(){
        changeFaculty($(this).val());
    });

    function changeFaculty(facultyID){
        var op = '';

        $.ajax({
            type : 'GET',
            url : '{{ route('program.getProgram') }}',
            data : {'id':facultyID},
            success : function(data){
                op += '<option value="">Select Program</option>';
                for (var i=0; i<data.length; i++){
                    op += '<option value="' + data[i].id + '">' + data[i].program_code + ' - ' + data[i].program_name + '</option>';
                }

                $('#program').html('');
                $('#program').append(op);
            },
            error : function(){
                alert('Failed');
            }
        });
    }


    function checkExists(items,value) {
        for(i = 0; i < items.length; i++){
            if(items[i].value == value)
                return true;
        }
        return false;
    }


    var items1 = [];
    items1Change();
    function items1Change(){
        items1 = [];
        $("#cmbProgram1").children("option").each(function(){
            items1.push({
                text: $(this).text().replace(/(?:\r\n|\r|\n)/g,'').split('-'),
                value: $(this).val()
            });// all the options value
        });
    }
    var items2 = [];
    items2Change();
    function items2Change(){
        items2 = [];
        $("#cmbProgram2").children("option").each(function(){
            items2.push({
                text: $(this).text().replace(/(?:\r\n|\r|\n)/g,'').split('-'),
                value: $(this).val()
            });// all the options value
        });
    }

    function populateCmb1(value) {
        var ddRole='';
        $("#cmbProgram1").html('');
        for(var i=0; i<programs.length; i++) {
            if(!checkExists(items2,programs[i].id)) {
                if(programs[i].program_code.search(value)!=-1) {
                    ddRole = "<option value='" + programs[i].id + "'>" + programs[i].program_code + " - " + programs[i].program_name + "</option>";
                    $("#cmbProgram1").append(ddRole);
                }
            }
        }
    }
    function populateCmb2(value) {
        var ddRole='';
        $("#cmbProgram2").html('');
        for(var i=0; i<programs.length; i++) {
            if(!checkExists(items1,programs[i].id)) {
                if(programs[i].program_code.search(value)!=-1) {
                    ddRole = "<option value='" + programs[i].id + "'>" + programs[i].program_code + " - " + programs[i].program_name + "</option>";
                    $("#cmbProgram2").append(ddRole);
                }
            }
        }
    }
    $(document).on('keyup','#programFrom', function(){
        var value = $(this).val().toUpperCase();
        populateCmb1(value);
        // for(var i=0; i<group1.length; i++){
        //     if(group1[i].program_code.search(value)!=-1){
        //         ddRole = "<option value='" + group1[i].id + "'>" + group1[i].program_code + " - " + group1[i].program_name + "</option>";
        //         $("#cmbProgram1").append(ddRole);
        //     }
        // }
    });

    $(document).on('keyup','#programTo', function(){
        var value = $(this).val().toUpperCase();
        populateCmb2(value);
        // for(var i=0; i<group2.length; i++){
        //     if(group2[i].program.program_code.search(value)!=-1){
        //         ddRole = "<option value='" + group2[i].id + "'>" + group2[i].program.program_code + " - " + group2[i].program.program_name + "</option>";
        //         $("#cmbProgram2").append(ddRole);
        //     }
        // }
    });

    $(document).on('click','.addtoprogram', function(){
        var objhtml = "";
        $("#cmbProgram1").children("option:selected").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram2").append(objhtml);
        items2Change();
        populateCmb1('');
        items1Change();
    });

    $(document).on('click','.addalltoprogram', function(){
        var objhtml = "";
        $("#cmbProgram1").children("option").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram2").append(objhtml);
        items2Change();
        populateCmb1('');
        items1Change();
    });

    $(document).on('click','.removefromprogram', function(){
        var objhtml = "";
        $("#cmbProgram2").children("option:selected").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram1").append(objhtml);
        items1Change();
        populateCmb2('');
        items2Change();
    });

    $(document).on('click','.removeallfromprogram', function(){
        var objhtml = "";
        $("#cmbProgram2").children("option").each(function(){
            var $this = $(this);
            objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
            this.remove();
        });

        $("#cmbProgram1").append(objhtml);
        items1Change();
        populateCmb2('');
        items2Change();
    });


    $('.editGroup').click(function(event){

        event.preventDefault();

        var fd = new FormData($("#editGroupForm")[0]);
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
            confirmButtonText: 'Yes, update it!'
        }).then((result) => {
            if (result.value == true) {
                $.ajax({
                    url: '{{ route('group.update',encrypt($group->id)) }}',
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
            toastr.error('Data not created.', 'Canceled!');
        })
    });
});

</script>

@endsection
