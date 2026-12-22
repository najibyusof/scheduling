@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Room',
    'subtitle' => 'Update room details, availability, suitability and timetable.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Edit existing room' => 'fa fa-pencil',
    ],
])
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
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-door-open"></i> Room details</h3>
                    <p class="hope-card-subtitle">Update the room information, availability, suitability and timetable.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit room</span>
            </div>
            <form role="form" id="editRoomForm">
            @csrf
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Campus</label><span class="text-red">*</span>
                        <input type="text" class="form-control" id="displaycampus" name="displaycampus" value="{{ optional($room->building->campus)->code }} - {{ optional($room->building->campus)->name }}" disabled>
                        <input type="hidden" class="form-control" id="campus" name="campus" value="{{ optional($room->building)->campus_id }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Department</label>
                        <input type="text" class="form-control" id="displayzone" name="displayzone" value="{{ optional($room->building->zone)->code }} - {{ optional($room->building->zone)->name }}" disabled>
                        <input type="hidden" class="form-control" id="zone" name="zone" value="{{ optional($room->building)->zone_id }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Building Name</label><span class="text-red">*</span>
                        <input type="text" class="form-control" id="displaybuilding" name="displaybuilding" value="{{ $room->building->code }} - {{ $room->building->name }}" disabled>
                        <input type="hidden" class="form-control" id="building" name="building" value="{{ $room->building->id }}">
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Level Name</label><span class="text-red">*</span>
                        <select class="form-control" id="level" name="level" required="required">
                            <option selected>Select Level</option>
                            @foreach ($levels as $level)
                            <option value="{{ $level->id }}" {{ $room->level_id==$level->id? 'selected':''}}>{{ $level->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Code</label><span class="text-red">*</span>
                        <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $room->code }}" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $room->name }}" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Description</label>
                        <textarea class="form-control" type="text" name="description" required="">{{ $room->description }}</textarea>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Room Type</label><span class="text-red">*</span>
                        <select class="form-control" id="room_type" name="room_type" required="required">
                            <option selected>Select Room Type</option>
                            @foreach ($room_types as $room_type)
                            <option value="{{$room_type->id}}" {{ $room->room_type_id==$room_type->id? 'selected':''}}>{{$room_type->room_type_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Own By</label>
                        <select class="form-control" id="faculty" name="faculty" required="required">
                            <option value="" selected>Select Faculty</option>
                            @foreach ($zones as $zone)
                            <option value="{{$zone->id}}" {{ $room->faculty_id==$zone->id? 'selected':''}}>{{$zone->code}} - {{$zone->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Can Combine Class</label>
                        <select class="form-control" name="combine">
                            <option value="" selected>Please Select</option>
                            <option value="Y" {{ $room->combine=="Y"?"selected":"" }}>Can Combine</option>
                            <option value="N" {{ $room->combine=="N"?"selected":"" }}>Cannot Combine</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-building-o"></i> Room Availability</h4><p>Set whether the room is available and add date details if needed.</p></div>
        </div>

        <div class="box box-warning hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>Room Availability</label>
                        <select class="form-control availability" name="availability">
                            <option value="" selected>Please Select</option>
                            <option value="Y" {{ $room->availability=="Y"?'selected':"" }}>Available</option>
                            <option value="N" {{ $room->availability=="N"?'selected':"" }}>Not Available</option>
                        </select>
                    </div>
                    <div class="col-sm-6 form-group wrap">
                        <label>Start Date</label>
                        <input type="text" id="start_date" name="start_date" class="form-control datepicker1" value="{{ $room->start_date }}"/>
                    </div>
                    <div class="col-sm-6 form-group wrap">
                        <label>Availability Remarks</label>
                        <textarea class="form-control" type="text" name="availability_remarks">{{ $room->availability_remarks }}</textarea>
                    </div>
                    <div class="col-sm-6 form-group wrap">
                        <label>End Date</label>
                        <input type="text" id="end_date" name="end_date" class="form-control datepicker1" value="{{ $room->end_date }}"/>
                    </div>
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-building-o"></i> List of Room Suitability</h4><p>Manage suitability types and capacities for this room.</p></div>
            <button type="button" class="btn btn-primary btn-sm addSuitability"><i class="fa fa-plus"></i> Add Suitability</button>
        </div>

        <div class="box box-warning hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12">
                      <div class="hope-preset-table-wrap">
                        <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact">
                            <thead>
                                <tr>
                                    <th>Suitability</th>
                                    <th>Capacity</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editRoom"> Save</button>
                    <a href="{{ route('room.edit',encrypt($room->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('room.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-calendar"></i> Room Timetable</h4><p>View scheduled timetable and examination bookings for this room.</p></div>
        </div>

        <div class="box box-warning hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

<div id="addMdl" class="modal fade hope-modal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            @include('adminLTE.partial.hopeModalHeader', ['icon' => 'fa fa-list-alt', 'titleId' => 'addMdlHeader', 'title' => 'Search Suitability', 'subtitle' => 'Choose a suitability type and capacity for this room.'])
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

@include('adminLTE.partial.delModal')
@endif
@endsection
@section('scripts')
@include('partials.dateRangeValidation')
    <script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>

    <script type="text/javascript">
        var arrEvent = {!! json_encode($datas) !!};

        $('#calendar').fullCalendar({
            defaultView: 'agendaWeek',
            defaultDate: '{{ $defaultDate }}',
            header: {
              left: 'month,agendaWeek,agendaDay custom1',
              center: 'title',
              right: 'custom2 prevYear,prev,next,nextYear'
            },
            events: arrEvent,

            eventRender: function(eventObj, $el) {
              $el.popover({
                html:true,
                title: eventObj.title,
                content: eventObj.description,
                trigger: 'hover',
                placement: 'top',
                container: 'body'
              });
            },
        });

        $('.datepicker1').datepicker({
            autoclose: true,
            format: 'dd/mm/yyyy'
        });

        var $dateStart = $('#start_date');
        var $dateEnd = $('#end_date');
        $dateStart.add($dateEnd).on('changeDate change', function(){
            if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
                hopeWarnEndBeforeStart($dateEnd, true);
            }
        });



        $(document).ready(function() {
            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            var value = $('.availability').val();
            if(value == 'N') {
                $('.wrap').css( 'display', 'block' );
            } else {
                $('.wrap').find('input:text').val('');
                $('.wrap').css( 'display', 'none' );
            }

            $(document).on('change','.availability', function(){
                var value = $('.availability').val();
                if(value == 'N') {
                    $('.wrap').css( 'display', 'block' );
                } else {
                    $('.wrap').find('input:text').val('');
                    $('.wrap').css( 'display', 'none' );
                }
            });

            $('body').on('click','.addSuitability',function () {
                var id = '{{ $room->id }}';
                $.get('/admin/room/searchSuitability/' + encodeURI(id),function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                });
            });

            $('body').on('click','#submitMdl',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);

                $.ajax({
                    type : 'POST',
                    url : '{{ route('room.storeSuitability') }}',
                    processData : false ,
                    contentType : false ,
                    data : dataFrm,
                    success : function(data){
                        toastr.success(data.message, 'Success!');
                        $('#addMdl').modal('hide');
                        $('#result').DataTable().ajax.reload( null, false );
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

            $(document).on('change','#building', function(){
                var buildingID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('level.buildinglevel') }}',
                    data : {'id':buildingID},
                    success : function(response){
                        var data = response.data;
                        op += '<option value="0">Select Level</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].id + '">' + data[i].name + '</option>';
                        }

                        $('#level').html('');
                        $('#level').append(op);

                        var faculty = response.faculty;
                        var selected = '';
                        if (faculty.length==1){
                            selected = 'selected';
                        }
                        op = '<option value="">Select Faculty</option>';
                        for (var i=0; i<faculty.length; i++){
                            op += '<option value="' + faculty[i].id + '" '+ selected + '>' + faculty[i].code + ' - ' + faculty[i].name + '</option>';
                        }

                        $('#faculty').html('');
                        $('#faculty').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            if(localStorage.getItem("stupdatedSuccess"))
            {
                swal({
                    title: 'Done!',
                    text: 'Data has been edited.',
                    type:'success',
                    showConfirmButton: false,
                    timer: 1500,
                })
                localStorage.clear();
            }

            $('.editRoom').click(function(event){

                event.preventDefault();

                if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
                    toastr.error('End date cannot be less than start date.', 'Failure!');
                    return;
                }

                var fd = new FormData($("#editRoomForm")[0]);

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
                            url: '{{ route('room.update',encrypt($room->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('room.view') }}';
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

            var table = $('#result').DataTable( {
                "processing" : true,
                "serverSide" : true,
                "responsive" : true ,
                "ajax": {
                    "url": "{{ route('room.viewSuitability') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($room->id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {   "data": "suitabilities.name" },
                    {   "data": "capacity" },
                    {
                        "data": "id",
                        "render": function ( data, type, row, meta ) {
                            return '<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/room/deleteSuitability/' + data + '">&nbsp; Delete</button>' + "&nbsp" ;
                        }
                    }
                ],
                'ordering' : false,
                "paging":   true,
                "pageLength": 10,
                "info":   false,
                "searching": false,
            });
        });
    </script>

@endsection
