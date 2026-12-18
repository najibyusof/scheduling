<form id="sessionForm">
<div class="row">
    <div class="form-group col-md-6">
        <label>Course</label><span class="text-red">*</span>
        <select class="form-control selecttwo" id="subjectm" name="subjectm" required="required" style="width: 100%">
            <option value="">Select Course</option>
            @foreach ($subjects as $subject)
            <option value="{{$subject->id}}">{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-sm-6 form-group">
        <label>Study Mode</label><span class="text-red">*</span>
        <select class="form-control" id="studymode" name="studymode" required="required">
            <option value="">Select Study Mode</option>
            @foreach ($modes as $mode)
            <option value="{{$mode->id}}">{{$mode->study_mode_code}} - {{$mode->study_mode_name}}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="">Academic Session</label><span class="text-red">*</span>
        <select id="academicsession_m" name="academicsession_m" class="form-control">
            <option value="">Select Academic Session</option>
            @foreach ($academicsessions as $academicsession)
                <option value="{{ $academicsession->id }}">{{ $academicsession->academic_session_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="">Teaching & Learning</label><span class="text-red">*</span>
        <select id="teachinglearning1" name="teachinglearning1" class="form-control">
            <option>Select Teaching & Learning</option>
        </select>
    </div>
    <div class="col-sm-12 form-group">
        <label>Room Suitability</label><span class="text-red">*</span>
        <select class="form-control" id="suitablerooms" name="suitablerooms[]" required="required" multiple>
            @foreach ($roomsuitabilities as $roomsuitability)
                <option value="{{ $roomsuitability->id }}">{{ $roomsuitability->name }}</option>
            @endforeach
        </select>
    </div>
</div>
</form>

<script type="text/javascript">
    $(document).ready(function() {

        $(document).on('change','#subjectm', function(){
            if ($("#studymode").val()!="" && $("#academicsession_m").val()!=""){
                populateActivity($("#subjectm").val(),$("#studymode").val(),$("#academicsession_m").val());
            }
            checkLecturer($("#subjectm").val());
        });

        $(document).on('change','#academicsession_m', function(){
            if ($("#subjectm").val()!="" && $("#studymode").val()!=""){
                populateActivity($("#subjectm").val(),$("#studymode").val(),$("#academicsession_m").val());
            }
        });

        $(document).on('change','#studymode', function(){
            if ($("#subjectm").val()!="" && $("#academicsession_m").val()!=""){
                populateActivity($("#subjectm").val(),$("#studymode").val(),$("#academicsession_m").val());
            }
        });

        function populateActivity(subjectID,studymodeID,academicID){
            $("#teachinglearning1").html('');
            $.ajax({
                type : 'GET',
                url : '{{ route('subject.getsubjectactivity') }}',
                data : {'subject':subjectID, 'studymode':studymodeID, 'academic':academicID},
                success : function(data){
                    var op = '<option value="">Select Teaching & Learning Type</option>';
                    for (var i=0; i<data.length; i++){
                        op += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                    }

                    $("#teachinglearning1").html(op);
                },
                error : function(){
                    toastr.error("No activity found for this course", 'Failure!');
                }
            });
        }

        function checkLecturer(subjectID) {
            $.ajax({
                type : 'GET',
                url : '{{ route('subject.checklecturer') }}',
                data : {'subject':subjectID},
                success : function(data){
                    if(data) {
                        $('#submitMdl').attr('disabled',false);
                    } else {
                        $('#submitMdl').attr('disabled',true);
                        $('.modal-footer').append('<div class="pull-left text"><font color="red">There is no Lecturer(s) assign for this Course.<br>Please assign Lecturer(s) for this Course.</font></div>');
                    }
                },
                error : function(){
                    toastr.error('Failure!');
                }
            });
        }
    });
</script>
