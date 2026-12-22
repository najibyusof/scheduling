@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Lecturer Configuration',
    'subtitle' => 'Set teaching limits, track, rooms, subjects and block slots for a lecturer.',
    'chips' => [
        'Timetable Management' => 'fa fa-calendar-o',
        'Required fields marked *' => 'fa fa-asterisk',
    ],
])
@endsection
@section('customCssImport')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-sliders"></i> Lecturer configuration details</h3>
                    <p class="hope-card-subtitle">Choose the lecturer and set the teaching hour limits and class activities.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New configuration</span>
            </div>
            <form role="form" id="createLecturerConfigForm">
            @csrf
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Lecturer Name</label><span class="text-red">*</span>
                        <select class="form-control selecttwo lecturer" id="lecturer" name="lecturer" style="width: 100%;">
                            <option selected value="">Select Lecturer</option>
                            @foreach($educators as $educator)
                               <option value="{{ $educator->users_id }}">{{ $educator->name }} - ({{$educator->username}})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus</label></span>
                        <input type="text" name="campus" id="campus" class="form-control" placeholder="Campus" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Faculty</label></span>
                        <input type="text" name="faculty" id="faculty" class="form-control" placeholder="Faculty" readonly>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Teaching Hour Limit</label><span class="text-red">*</span>
                        <div class="row">
                            <div class="col-sm-2 text-left">Daily :</div>
                            <div class="col-sm-4">
                                <input type="text" name="dailyhour" id="dailyhour" class="form-control" placeholder="Daily Hour">
                            </div>
                            <div class="col-sm-2 text-left">Weekly :</div>
                            <div class="col-sm-4">
                                <input type="text" name="weeklyhour" id="weeklyhour" class="form-control" placeholder="Weekly Hour">
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Class Activity</label><span class="text-red">*</span>
                        <div class="row">
                            @foreach ($activities as $activity)
                                <label class="checkbox-inline"><input type="checkbox" name="classactivity[]" value="{{ $activity->id }}"> {{ $activity->name }}</label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-clock-o"></i> Lecturer Track</h4><p>Available tracks for the selected lecturer grade.</p></div>
        </div>

        <div class="box box-success hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row" id="chkTracks">
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-clock-o"></i> Block Slot Time</h4><p>Add blocked times for this lecturer.</p></div>
            <button type="button" class="btn btn-primary btn-sm addBlockSlot"><i class="fa fa-plus"></i> Add Block Slot</button>
        </div>

        <div class="box box-success hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12">
                      <div class="hope-preset-table-wrap">
                        <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th class="text-center">All Day</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td align="right"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12 form-group">
                        <input type="checkbox" name="chkbacktoback" style="margin-right: 10px; cursor: pointer;">&nbsp; <label>Can have back to back classes ?</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="hope-preset-form-footer">
            <button type="submit" class="btn btn-primary btn-lg fa fa-save createLecturerConfig"> Save</button>
            <a href="{{ route('lecturerconfig.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
            <a href="{{ route('lecturerconfig.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
        </div>
        </form>
    </div>
</div>

<!-- Modal -->
<div id="addMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-building-o', 'titleId' => 'addMdlHeader', 'title' => 'Choose Room', 'subtitle' => 'Add a preferred room and give a reason for the request.'])
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info btn-lg fa fa-save">&nbsp; Save</button>
                <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
            </div>
        </div>
    </div>
</div>

<div id="addMdl2" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-clock-o', 'titleId' => 'addMdlHeader1', 'title' => 'Choose Block Slot Time', 'subtitle' => 'Block a day or time range for this lecturer.'])
            <div class="modal-body" id="addMdl_body2">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl2" class="btn btn-info btn-lg fa fa-save">&nbsp; Save</button>
                <button type="button" class="btn btn-default btn-lg fa fa-remove" data-dismiss="modal">&nbsp; Close</button>
            </div>
        </div>
    </div>
</div>
@include('adminLTE.partial.delModal')
@endif
@endsection
@section('scripts')
    <script src="{{ asset('js/select2.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('body').on('click','.addRoom',function () {
                $.get('/admin/lecturerconfig/searchRoomModal/',function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                });
            });

            $('body').on('click','.addBlockSlot',function () {
                $.get('/admin/lecturerconfig/addBlockSlotModal',function (data) {
                    $('#addMdl_body2').html(data);
                    $('#addMdl2').modal('show');
                });
            });

            var table = $("#result").DataTable({
                order: [[0, "desc"]]
            });

            $('body').on('click', '#submitMdl2', function(){
                var day = $('#t_day option:selected').text();
                if($('#allday').is(':checked')){
                    var allday = 'YES';
                }else{
                    var allday = 'NO';
                }
                var checkday= false;
                var checkallday = false;
                var cellday = table
                            .columns(0)
                            .data()
                            .toArray()[0];      // Reduce the 2D array into a 1D array of data
                var cellallday = table
                            .columns(3)
                            .data()
                            .toArray()[0];
                var rowcount = table.data().length;

                for(var i=0; i<rowcount; i++){
                    if(day==cellday[i] && cellallday[i]=="YES"){
                        checkday=true;
                        checkallday=true;
                        return false;
                    }
                }

                if(checkday==false && checkallday==false){
                    table.row.add([
                        day,
                        $('#t_start_time').val(),
                        $('#t_end_time').val(),
                        allday,
                        "<button type='button' class='btn btn-danger btn-sm' id='DeleteButton'>Delete</button>"
                    ]).draw(false);
                    $('#addMdl2').modal('hide');
                }
                else{
                    alert("Day "+day+" has been selected for all day. Please choose different day");
                }
            });

            $('body').on('click', '#result #DeleteButton', function () {
                table
                    .row( $(this).parents('tr') )
                    .remove()
                    .draw();
            } );

            $('body').on('click','.createLecturerConfig',function(event){
                event.preventDefault();
                var checkbox = document.getElementsByName('lecturertracks[]');
                var arr = new Array();
                for(i=0;i<checkbox.length;i++){
                    if(checkbox[i].checked) {
                        arr.push(checkbox[i].value);
                    }
                }

                var days = table
                            .columns(0)
                            .data()
                            .toArray()[0];
                var stimes = table
                            .columns(1)
                            .data()
                            .toArray()[0];
                var etimes = table
                            .columns(2)
                            .data()
                            .toArray()[0];
                var alldays = table
                            .columns(3)
                            .data()
                            .toArray()[0];

                var fd = new FormData($("#createLecturerConfigForm")[0]);
                fd.append('lecturertracks',arr);
                fd.append('days', days);
                fd.append('stimes', stimes);
                fd.append('etimes', etimes);
                fd.append('alldays', alldays);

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
                            url: '{{ route('lecturerconfig.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('lecturerconfig.view') }}';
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

            $('body').on('change','.lecturer', function() {
                var id = $(this).val();
                $.ajax({
                    url: '{{ route('lecturerconfig.gettrack') }}',
                    data: { id:id },
                    dataType:'JSON',
                    type:'POST',
                    success: function(data) {
                        const chkTracks = document.getElementById('chkTracks');
                        while (chkTracks.firstChild) {
                            chkTracks.removeChild(chkTracks.firstChild);
                        }
                        $('#campus').val(data.cmpsfclty['campus']);
                        $('#faculty').val(data.cmpsfclty['faculty']);
                        $.each(data.datas, function(key, value) {
                            var obj = '<div class="col-sm-3">'
                            obj += '<input type="checkbox" name="lecturertracks[]" style="margin-right: 10px; margin-left: 15px;" value="' + value.id + '">' + value.lecturer_track_code + ' - ' + value.lecturer_track_name;
                            obj += '</div>'
                            $('#chkTracks').append(obj);
                        });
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
            });

            $('.selecttwo').select2();
        });

    </script>

@endsection
