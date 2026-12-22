@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Timetable',
    'subtitle' => 'Add a timetable with its session, campus and generation criteria.',
    'chips' => [
        'Timetable Management' => 'fa fa-calendar-o',
        'Required fields marked *' => 'fa fa-asterisk',
    ],
])
@endsection
@section('content')
@include('timetable.partials.editTimetableStyles')
<style type="text/css">
    .te-page > #createTimetableForm {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
</style>
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-xs-12 text-center" id="divLoader">
        <button type="button" class="btn btn-default btn-lrg ajax" title="Ajax Request" style= "font-size: 150%; color: white; background-color: green">
            <i class="fa fa-spin fa-refresh"></i>&nbsp; Processing...
        </button>
    </div>
    <div class="col-md-12 hope-preset-page te-page">
        <nav class="te-subnav" aria-label="Timetable sections">
            <div class="te-subnav-links">
                <a href="#te-basics" class="te-subnav-link active" data-target="te-basics"><i class="fa fa-info-circle"></i> Profile</a>
                <a href="#te-details" class="te-subnav-link" data-target="te-details"><i class="fa fa-graduation-cap"></i> Placement</a>
                <a href="#te-criteria" class="te-subnav-link" data-target="te-criteria"><i class="fa fa-sliders"></i> Criteria</a>
            </div>
            <span class="te-subnav-meta"><i class="fa fa-plus-circle"></i> New timetable setup</span>
        </nav>
        <form role="form" id="createTimetableForm">
        @csrf
        <div class="box box-primary hope-preset-card te-section" id="te-basics">
            <div class="box-header hope-card-head">
                <div class="te-section-head">
                    <span class="te-section-icon"><i class="fa fa-calendar"></i></span>
                    <div>
                        <h3 class="te-section-title">Timetable profile</h3>
                        <p class="te-section-subtitle">Name and description for the new timetable.</p>
                    </div>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New timetable</span>
            </div>
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Timetable Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Timetable Description</label><span class="text-red">*</span>
                        <textarea id="description" name="description" required="true" class="form-control"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-warning hope-preset-card te-section" id="te-details">
            <div class="box-body hope-preset-body">
                <div class="te-section-head te-section-head-inline">
                    <span class="te-section-icon"><i class="fa fa-graduation-cap"></i></span>
                    <div>
                        <h3 class="te-section-title">Academic placement</h3>
                        <p class="te-section-subtitle">Choose the session, campus and faculty, then confirm the active date range.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Academic Session</label><span class="text-red">*</span>
                        <select class="form-control" id="academicsession" name="academicsession">
                            <option value="" selected> Select Academic Session</option>
                            @foreach($academicsessions as $academicsession)
                            <option value="{{$academicsession->id}}"> {{$academicsession->academic_session_name}} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus</label><span class="text-red">*</span>
                        <select class="form-control" id="campus" name="campus" required="required">
                            <option selected>Select Campus</option>
                            @foreach ($campus as $campus)
                            <option value="{{$campus->id}}">{{ $campus->code .' - '. $campus->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Faculty</label>
                        <select class="form-control" id="faculty" name="faculty">
                            <option value="" selected> Select Faculty</option>
                            @foreach($faculties as $faculty)
                                <option value="{{$faculty->id}}"> {{$faculty->code}} - {{$faculty->name}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Start Date</label>
                        <input class="form-control datepicker" type="text" id="start_date" name="start_date" required readonly />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Date</label>
                        <input class="form-control datepicker" type="text" id="end_date" name="end_date" required readonly />
                    </div>
                </div>
            </div>
        </div>

        <div class="box box-success hope-preset-card te-section" id="te-criteria">
            <div class="box-body hope-preset-body">
                <div class="te-section-head te-section-head-inline">
                    <span class="te-section-icon"><i class="fa fa-sliders"></i></span>
                    <div>
                        <h3 class="te-section-title">Generation criteria</h3>
                        <p class="te-section-subtitle">Tune how the scheduler rotates days, times and rooms.</p>
                    </div>
                </div>
                <div class="te-criteria-grid">
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkSpace" name="chkSpace">
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Slot to space</strong><small>Place each class into a room that fits its slot and capacity.</small></span>
                    </label>
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkRandomDay" name="chkRandomDay">
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Random day slotting</strong><small>Shuffle candidate days for more varied weekly layouts.</small></span>
                    </label>
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkRandomTime" name="chkRandomTime">
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Random time slotting</strong><small>Shuffle time slots instead of rotating them in order.</small></span>
                    </label>
                    <label class="te-toggle-card">
                        <input type="checkbox" id="chkRandomSpace" name="chkRandomSpace">
                        <span class="te-switch"></span>
                        <span class="te-toggle-copy"><strong>Random space slotting</strong><small>Shuffle eligible rooms when assigning preferred spaces.</small></span>
                    </label>
                </div>
            </div>
        </div>

        <div class="row te-action-row">
            <div class="col-md-12 form-group te-action-col">
                <div class="te-action-bar">
                    <div class="te-action-note">
                        <i class="fa fa-lightbulb-o"></i>
                        <span>Review the profile and criteria, then create the timetable. You can add classes and spaces after saving.</span>
                    </div>
                    <div class="te-action-buttons">
                        <button type="submit" class="btn te-btn-primary createTimetable"><i class="fa fa-save"></i> Save</button>
                        <a href="{{ route('timetable.create') }}" class="btn te-btn-outline"><i class="fa fa-refresh"></i> Reset</a>
                        <a href="{{ route('timetable.view') }}" class="btn te-btn-outline"><i class="fa fa-close"></i> Cancel</a>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>
<div id="processMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-xs-12 text-center hope-modal-loader" id="divLoader">
                        <button type="button" class="btn btn-default btn-lrg ajax hope-modal-loader-btn">
                            <i class="fa fa-spin fa-refresh" style="font-size: 36px"></i><br>&nbsp; Please wait, this process will take some <br>time to complete ...
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
    <script type="text/javascript">
        $("#divLoader").hide();
        $(document).ready(function() {
            $('.te-subnav-link').on('click', function(e){
                e.preventDefault();
                var target = $(this).data('target');
                var $section = $('#' + target);
                $('.te-subnav-link').removeClass('active');
                $(this).addClass('active');
                if ($section.length){
                    $('html, body').animate({ scrollTop: $section.offset().top - 110 }, 350);
                }
            });
            var $sections = $('.te-section');
            function teUpdateSubnav(){
                var pos = $(window).scrollTop() + 140;
                var current = $sections.first().attr('id');
                $sections.each(function(){
                    if ($(this).offset().top <= pos) current = $(this).attr('id');
                });
                $('.te-subnav-link').removeClass('active');
                $('.te-subnav-link[data-target="' + current + '"]').addClass('active');
            }
            $(window).on('scroll', teUpdateSubnav);

            //$('.datepicker').datepicker({
            //  autoclose: true,
            //  format: 'dd/mm/yyyy'
            //});

            $(document).on('change','#timetabletype', function(){
                if ($(this).val()=='Faculty'){
                    $("#devFaculty").show();
                    $("#devProgram").hide();
                }
                if ($(this).val()=='Program'){
                    $("#devFaculty").hide();
                    $("#devProgram").show();
                }

                $('#devCourse').html('');
                $('#devCourse').show();
            });

            $(document).on('change','#program', function(){
                var programID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('studyplan.getstudyplan') }}',
                    data : {'id':programID},
                    success : function(data){
                        console.log(data);
                        op += '<option value="0">Select Study Plan</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].study_plan_code + ' - ' + data[i].study_plan_name + '</option>';
                        }

                        $('#studyplan').html('');
                        $('#studyplan').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $(document).on('change','#faculty', function(){
                var facultyID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('subject.facultysubject') }}',
                    data : {'id':facultyID},
                    success : function(data){
                        console.log(data);
                        op += '<div class="col-sm-12 form-group">';
                        op += '<label>List of Subjects</label><br/>';
                        op += '<div class="row"><div class="col-sm-6"><div class="row"><div class="col-sm-12"><button type="button" class="btn btn-primary btn-lg fa fa-angle-right col-sm-6 addtoselect"><font style="font-family: arial"> &nbsp;</font></button><button type="submit" class="btn btn-primary btn-lg fa fa-angle-double-right col-sm-6 addalltoselect"><font style="font-family: arial">&nbsp;</font></button></div><div class="col-sm-12"><select id="cmbSubject1" class="form-control" style="height:200px" multiple="multiple">';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].subject_code + ' - ' + data[i].subject_name + '</option>';
                        }
                        op += '</select></div></div></div>';
                        op += '<div class="col-sm-6 form-group"><div class="row"><div class="col-sm-12"><button type="button" class="btn btn-primary btn-lg fa fa-angle-double-left col-sm-6 removealltoselect"><font style="font-family: arial"> &nbsp;</font></button><button type="submit" class="btn btn-primary btn-lg fa fa-angle-left col-sm-6 removetoselect"><font style="font-family: arial">&nbsp;</font></button></div><div class="col-sm-12"><select id="cmbSubject2" class="form-control" style="height:200px" multiple="multiple"></select></div></div></div>';
                        op += '</div></div>';
                        // op += '<ul class="col-sm-4">';
                        // for (var i=0; i<data.length; i++){
                        //     if (i==5 || i==10 || i==15 || i==20){
                        //         op += '</ul><ul class="col-sm-4">';
                        //     }
                        //     op += '<li><input type="checkbox" name="lstSubject" value="' + data[i].id + '" style="margin-right : 10px;" />' + data[i].subject_code + ' - ' + data[i].subject_name + '</li>';
                        // }
                        // op += '</ul></div>';
                        op += '</div>';

                        $('#devCourse').html('');
                        $('#devCourse').append(op);
                        $('#createTimetableForm')
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $(document).on('change','#studyplan', function(){
                var studyPlanID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('studyplan.studyplansubject') }}',
                    data : {'id':studyPlanID},
                    success : function(data){
                        op += '<div class="col-sm-12 form-group">';
                        op += '<label>List of Subjects</label>';
                        op += '<div class="row"><div class="col-sm-6"><div class="row"><div class="col-sm-12"><button type="button" class="btn btn-primary btn-lg fa fa-angle-right col-sm-6 addtoselect"><font style="font-family: arial"> &nbsp;</font></button><button type="submit" class="btn btn-primary btn-lg fa fa-angle-double-right col-sm-6 addalltoselect"><font style="font-family: arial">&nbsp;</font></button></div><div class="col-sm-12"><select id="cmbSubject1" class="form-control" style="height:200px" multiple="multiple">';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].subject_id + '">' + data[i].subject.subject_code + ' - ' + data[i].subject.subject_name + '</option>';
                        }
                        op += '</select></div></div></div>';
                        op += '<div class="col-sm-6 form-group"><div class="row"><div class="col-sm-12"><button type="button" class="btn btn-primary btn-lg fa fa-angle-double-left col-sm-6 removealltoselect"><font style="font-family: arial"> &nbsp;</font></button><button type="submit" class="btn btn-primary btn-lg fa fa-angle-left col-sm-6 removetoselect"><font style="font-family: arial">&nbsp;</font></button></div><div class="col-sm-12"><select id="cmbSubject2" class="form-control" style="height:200px" multiple="multiple"></select></div></div></div>';
                        op += '</div></div>';
                        // op += '<ul class="col-sm-4">';
                        // for (var i=0; i<data.length; i++){
                        //     if (i==5 || i==10 || i==15 || i==20){
                        //         op += '</ul><ul class="col-sm-4">';
                        //     }
                        //     op += '<li><input type="checkbox" name="lstSubject" value="' + data[i].subject_id + '" style="margin-right : 10px;" />' + data[i].subject.subject_code + ' - ' + data[i].subject.subject_name + '</li>';
                        // }
                        // op += '</ul></div>';
                        op += '</div>';

                        $('#devCourse').html('');
                        $('#devCourse').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $(document).on('change','#academicsession', function(){
                changeAcademicSession($(this).val());
            });

            $(document).on('click','.addtoselect', function(){
                var objhtml = "";
                $("#cmbSubject1").children("option:selected").each(function(){
                    var $this = $(this);
                    objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                    this.remove();
                });

                $("#cmbSubject2").append(objhtml);

            });

            $(document).on('click','.addalltoselect', function(){
                var objhtml = "";
                $("#cmbSubject1").children("option").each(function(){
                    var $this = $(this);
                    objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                    this.remove();
                });

                $("#cmbSubject2").append(objhtml);
            });

            $(document).on('click','.removetoselect', function(){
                var objhtml = "";
                $("#cmbSubject2").children("option:selected").each(function(){
                    var $this = $(this);
                    objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                    this.remove();
                });

                $("#cmbSubject1").append(objhtml);

            });

            $(document).on('click','.removealltoselect', function(){
                var objhtml = "";
                $("#cmbSubject2").children("option").each(function(){
                    var $this = $(this);
                    objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
                    this.remove();
                });

                $("#cmbSubject1").append(objhtml);
            });

            function changeAcademicSession(id){
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('academicsession.getStartEndDate') }}',
                    data : {'id':id},
                        success : function(data){
                            $('#start_date').val(properDateDisplay(data.start_date));
                            $('#end_date').val(properDateDisplay(data.end_date));
                        },
                        error : function(jqXhr, json, errorThrown){
                            var errors = jqXhr.responseJSON;
                            console.log(errors.message);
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

            function properDateDisplay(pDate){
                if (pDate==null || pDate==='') {
                    return "";
                }

                var value = String(pDate);
                var plain = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
                if (plain) {
                    return plain[3] + '/' + plain[2] + '/' + plain[1];
                }

                var parsed = new Date(value);
                if (!isNaN(parsed.getTime())) {
                    var day = ('0' + parsed.getDate()).slice(-2);
                    var month = ('0' + (parsed.getMonth() + 1)).slice(-2);
                    return day + '/' + month + '/' + parsed.getFullYear();
                }

                var leading = value.match(/^(\d{4})-(\d{2})-(\d{2})/);
                if (leading) {
                    return leading[3] + '/' + leading[2] + '/' + leading[1];
                }

                return value;
            }

            // $(document).on('click','.addAllSubject', function(){
            //     $("input:checkbox[name=lstSubject]").each(function(){
            //         $(this).prop('checked',true);
            //     });
            // });

            // $(document).on('click','.delAllSubject', function(){
            //     $("input:checkbox[name=lstSubject]").each(function(){
            //         $(this).prop('checked',false);
            //     });
            // });

            function disableField() {
                $('#divLoader').show();
                $('#createTimetableForm *').attr('disabled',true);
                $('#academicsession').attr('disabled',true);
                $('#campus').attr('disabled',true);
                $('#faculty').attr('disabled',true);
                $('#chkSpace').attr('disabled',true);
                $('#chkRandomDay').attr('disabled',true);
                $('#chkRandomTime').attr('disabled',true);
                $('#chkRandomSpace').attr('disabled',true);
            }
            function enableField() {
                $('#divLoader').show();
                $('#createTimetableForm *').attr('disabled',false);
                $('#academicsession').attr('disabled',false);
                $('#campus').attr('disabled',false);
                $('#faculty').attr('disabled',false);
                $('#chkSpace').attr('disabled',false);
                $('#chkRandomDay').attr('disabled',false);
                $('#chkRandomTime').attr('disabled',false);
                $('#chkRandomSpace').attr('disabled',false);
            }

            $('.createTimetable').click(function(event){
                event.preventDefault();
                var fd = new FormData($("#createTimetableForm")[0]);
                // $("input:checkbox[name=lstSubject]").each(function(){
                //     if($(this).prop('checked')){
                //         fd.append('lstSubject[]', $(this).val());
                //     }
                // });

                $("#cmbSubject2").children("option").each(function(){
                    var $this = $(this);
                    fd.append('lstSubject[]', $(this).val());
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
                            url: '{{ route('timetable.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            beforeSend: function(){
                                disableField();
                                $('#processMdl').modal('show');
                            },
                            success: function(response) {
                                var id = response['timetableID'];
                                $('#processMdl').modal('hide');
                                window.location.href = '/admin/timetable/edit/' + id;
                                enableField();
                            },
                            error: function(jqXhr, json, errorThrown){
                                enableField();
                                $('#processMdl').modal('hide');
                                var errors = jqXhr.responseJSON;
                                $.each(errors['errors'], function (index, value)
                                {
                                    setTimeout(function() {
                                        toastr.options = {
                                        closeButton: true,
                                        progressBar: true,
                                        showMethod: 'slideDown',
                                        positionClass : 'toast-bottom-right',
                                        timeOut: 6000
                                        };
                                        toastr.error(value);
                                    }, 100);
                                });
                            }
                        });
                    }
                }).catch(function(){
                    toastr.error('Data not created.', 'Canceled!');
                });
            });
        });
    </script>
@endsection
