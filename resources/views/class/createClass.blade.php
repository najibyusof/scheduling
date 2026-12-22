@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Class',
    'subtitle' => 'Add a new class with its course, group, room and lecturer details.',
    'chips' => [
        'Timetable Management' => 'fa fa-calendar-o',
        'Required fields marked *' => 'fa fa-asterisk',
    ],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('/adminLTE/plugins/duallistbox/bootstrap-duallistbox.min.css') }}">
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-users"></i> Class details</h3>
                    <p class="hope-card-subtitle">Choose the course, session and campus, then enter the class details.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New class</span>
            </div>
            <form role="form" id="createClassForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Course</label><span class="text-red">*</span>
                            <select class="form-control selecttwo" id="subject" name="subject" required="required">
                                <option value="" selected>Select Course</option>
                                @foreach ($subjects as $subject)
                                <option value="{{$subject->id}}">{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Study Mode</label><span class="text-red">*</span>
                            <select class="form-control" id="studymode" name="studymode" required="required">
                                <option value="" selected>Select Study Mode</option>
                                @foreach ($modes as $mode)
                                <option value="{{$mode->id}}">{{$mode->study_mode_code}} - {{$mode->study_mode_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session</label><span class="text-red">*</span>
                            <select id="academicsession" name="academicsession" class="form-control" required="required">
                                <option value="" selected>Select Academic Session</option>
                                @foreach ($academicsessions as $academicsession)
                                    <option value="{{ $academicsession->id }}">{{ $academicsession->academic_session_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Teaching & Learning Type</label><span class="text-red">*</span>
                            <select class="form-control" id="teachinglearning" name="teachinglearning" required="required">
                                <option value="" selected>Select Teaching & Learning Type</option>
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control"/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Class Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Campus</label><span class="text-red">*</span>
                            <select class="form-control" id="campus" name="campus" required="required">
                                <option value="" selected>Select Campus</option>
                                @foreach ($campuses as $campus)
                                    <option value="{{ $campus->id}}">{{ $campus->code .' - '. $campus->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Faculty</label>
                            <select class="form-control" id="faculty" name="faculty">
                                <option value="" selected>Select Faculty</option>
                                @foreach ($faculties as $faculty)
                                    <option value="{{ $faculty->id }}">{{ $faculty->code .' - '. $faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Student Group</label><span class="text-red">*</span>
                            <select class="form-control duallistbox" id="group" name="group[]" required="required" multiple>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id}}">{{ $group->group_name .' - '. $group->capacity}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Capacity</label><span class="text-red">*</span>
                            <input type="text" id="capacity" name="capacity" required="true" class="form-control" maxlength="3" readonly />
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Frequency</label><span class="text-red">*</span>
                            <input type="text" id="frequency" name="frequency" required="true" class="form-control" required readonly/>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Class Description</label>
                            <textarea id="description" name="description" required="true" class="form-control"></textarea>
                        </div>
                        <div class="col-sm-12 form-group">
                            <label>Room Suitability</label><br/>
                            <select class="form-control duallistbox" id="suitablerooms" name="suitablerooms[]" required="required" multiple>
                                @foreach ($roomsuitabilities as $roomsuitability)
                                    <option value="{{ $roomsuitability->id }}">{{ $roomsuitability->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="hope-preset-form-footer">
                        <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createClass"> Save</button>
                        <a href="{{ route('class.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                        <a href="{{ route('class.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
<script src="{{ asset('/adminLTE/plugins/duallistbox/jquery.bootstrap-duallistbox.min.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {

        var duallistbox = $('.duallistbox').bootstrapDualListbox({
            moveOnSelect: false,
        });
        $('.selecttwo').select2();


        $(document).on('change','#group', function(){
            var capacity = 0;
            $('#group option:selected').each(function(){
                tmp = $(this).text().split(' - ');
                capacity += eval(tmp[1]);
            });
            $("#capacity").val(capacity);
        });

        $('.createClass').click(function(event){

            event.preventDefault();

            if ($('#frequency').val()==0){
                toastr.error("Frequency must be more than 0", 'Failure!');
                return;
            }

            var fd = new FormData($("#createClassForm")[0]);
            $("#suitablerooms2").children("option").each(function(){
                var $this = $(this);
                fd.append('suitablerooms[]', $(this).val());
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
                        url: '{{ route('class.store') }}',
                        data: fd,
                        dataType:'JSON',
                        type:'POST',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response.data);
                            window.location.href = '/admin/class/edit/' + response.data;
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

        $(document).on('change','#subject', function(){
            changeSubject($(this).val(),$('#campus').val(),$('#faculty').val());
        });
        $(document).on('change','#campus', function(){
            changeSubject($('#subject').val(),$(this).val(),$('#faculty').val());
        });
        $(document).on('change','#faculty', function(){
            changeSubject($('#subject').val(),$('#campus').val(),$(this).val());
        });

        $(document).on('change','#studymode', function(){
            if ($("#subject").val()!=""){
                populateActivity($("#subject").val(),$("#studymode").val());
            }
        });

        function changeSubject(subject_id,campus_id,zone_id){
            var op = '';
            $('#group').empty();
            $.ajax({
                type : 'GET',
                url : '{{ route('group.getsubjectgroup') }}',
                data : {
                    'subject':subject_id,
                    'campus':campus_id,
                    'zone':zone_id,
                },
                success : function(data){
                    var option;
                    for (var i=0; i<data.length; i++){
                        option += '<option value="' + data[i].id + '">' + data[i].group_name + ' - ' + data[i].capacity + '</option>';
                    }

                    $('#group').append(option);
                    $('#group').bootstrapDualListbox('refresh',true);
                    // if ($("#studymode").val()!=""){
                    //     populateActivity(subject_id,$("#studymode").val());
                    // }

                },
                error : function(){
                    toastr.error("No student group found for this course", 'Failure!');
                }
            });
        }

        function populateActivity(subjectID,studymodeID){
            $("#teachinglearning").html('');

            $.ajax({
                type : 'GET',
                url : '{{ route('subject.getsubjectactivity') }}',
                data : {'subject':subjectID, 'studymode':studymodeID},
                success : function(data){
                    var op = '<option value="">Select Teaching & Learning Type</option>';
                    for (var i=0; i<data.length; i++){
                        op += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }

                    $('#teachinglearning').append(op);
                },
                error : function(){
                    toastr.error("No activity found for this course", 'Failure!');
                }
            });
        }

        $(document).on('change','#teachinglearning', function(){
            setFrequency($('#subject').val(),$('#studymode').val(),$('#teachinglearning').val());
        });

        function setFrequency(subjectID,studymodeID,activity){
            $('#frequency').val('0');
            $.ajax({
                type : 'GET',
                url : '{{ route('subject.getfrequency') }}',
                data : {'subject':subjectID, 'studymode':studymodeID, 'activity':activity},
                success : function(data){
                    $('#frequency').val(data[0].frequency);
                },
                error : function(){
                    toastr.error("No frequency found for this course", 'Failure!');
                }
            });
        }
    });

</script>

@endsection
