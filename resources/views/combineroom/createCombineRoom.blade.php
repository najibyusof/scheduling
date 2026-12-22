@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Combine Room',
    'subtitle' => 'Add a combined room with its room list and date range.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Required fields marked *' => 'fa fa-asterisk',
    ],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-object-group"></i> Combine room details</h3>
                    <p class="hope-card-subtitle">Choose the campus and department, then enter the room and date details.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New combine room</span>
            </div>
            <form role="form" id="createCombineRoomForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Campus Name</label><span class="text-red">*</span>
                            <select class="form-control" id="campus" name="campus" required="required">
                                <option value="">Select Campus</option>
                                @foreach ($campuses as $campus)
                                    <option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Department</label><span class="text-red"></span>
                            <select class="form-control" id="zone" name="zone">
                                <option value="">Select Department</option>
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Combine Room Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Combine Room Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Combine Room Start Date</label>
                            <input class="form-control datepicker" type="text" name="start_date" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Combine Room End Date</label>
                            <input class="form-control datepicker" type="text" name="end_date" required/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 form-group" id="divResult">
                            {{-- <label>Combine Room</label><span class="text-red">*</span>
                            <table id="result" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Campus</th>
                                        <th>Zone</th>
                                        <th>Building</th>
                                        <th>Level</th>
                                        <th>Room Code</th>
                                        <th>Room Name</th>
                                        <th>Room Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rooms as $room)
                                    <tr>
                                        <td>{{ optional(($room->building)->campus)->code .' - '. optional(($room->building)->campus)->name }}</td>
                                        <td>{{ optional(($room->building)->zone)->code .' - '. optional(($room->building)->zone)->name }}</td>
                                        <td>{{ optional($room->building)->name }}</td>
                                        <td>{{ optional($room->level)->name }}</td>
                                        <td>{{ $room->code }}</td>
                                        <td>{{ $room->name }}</td>
                                        <td>
                                            <input type="checkbox" id="availability" data-key="{{ encrypt($room->id) }}" name="availability" {{ $room->availability=="Y"? 'checked':'' }} style="cursor:pointer"> Available
                                        </td>
                                        <td><label class="checkbox-inline">
                                            <input type="checkbox" class="checkAllState" name="room[]" value="{{$room->id}}">
                                        </label></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table> --}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createCombineRoom"> Save</button>
                                <a href="{{ route('combineroom.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('combineroom.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
@include('partials.dateRangeValidation')

<script type="text/javascript">

var rooms = {!! json_encode($rooms->toArray(), JSON_HEX_TAG) !!};

$(document).ready(function() {
    var zone = '';
    $.ajax({
        type : 'GET',
        url : '{{ route('zone.campuszone') }}',
        data : {'id':0},
        success : function(data){
            zone += '<option value="">Select Department</option>';
            for (var i=0; i<data.length; i++){
                zone += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
            }

            $('#zone').html('');
            $('#zone').append(zone);
        },
        error : function(){
            alert('Failed');
        }
    });

    $('#campus').addClass('selection');
    $('#zone').addClass('selection');

    $(document).on('change','.selection', function(){
        var campus = $('#campus').val();
        var zone = $('#zone').val();
        console.log(campus,zone);
        if(campus == '')
            campus = null;
        if(zone == '')
            zone = null;

        result = '<label>Room list to combine</label><span class="text-red">*</span><table id="result" class="table table-striped">'+
            '<thead><tr><th>Room Code</th><th>Room Name</th><th>Campus</th><th>Department</th><th>Building</th><th>Level</th><th>Action</th</tr></thead><tbody>';
        console.log(campus,zone);

        if(campus!=null || zone!=null){
            for(var i = 0; i < rooms.length; i++){
                var roomcampus = rooms[i].building.campus_id;
                var roomzone = null;
                if(rooms[i].zone_id){
                    roomzone = rooms[i].zone_id;
                } else {
                    if(rooms[i].building.zone_id){
                        roomzone = rooms[i].building.zone_id;
                    }
                }

                if(campus==roomcampus && zone==null){
                    result += '<tr>';
                    result += '<td>'+rooms[i].code+'</td>';
                    result += '<td>'+rooms[i].name+'</td>';
                    result += '<td>'+rooms[i].building.campus.code+' - '+rooms[i].building.campus.name+'</td>';
                    if(rooms[i].faculty_id!=null){
                        result += '<td>'+rooms[i].zone.code+' - '+rooms[i].zone.name+'</td>';
                    }else{
                        if(rooms[i].building.zone_id!=null){
                            result += '<td>'+rooms[i].building.zone.code+' - '+rooms[i].building.zone.name+'</td>';
                        }else{
                            result += '<td>-</td>';
                        }
                    }
                    result += '<td>'+rooms[i].building.name+'</td>';
                    result += '<td>'+rooms[i].level.name+'</td>';
                    result += '<td><input type="checkbox" class="checkAllState" name="room[]" value="'+rooms[i].id+'"></td>';
                    result +='</tr>';
                }
                if(campus==null && zone==roomzone){
                    result += '<tr>';
                    result += '<td>'+rooms[i].code+'</td>';
                    result += '<td>'+rooms[i].name+'</td>';
                    result += '<td>'+rooms[i].building.campus.code+' - '+rooms[i].building.campus.name+'</td>';
                    if(rooms[i].faculty_id!=null){
                        result += '<td>'+rooms[i].zone.code+' - '+rooms[i].zone.name+'</td>';
                    }else{
                        if(rooms[i].building.zone_id!=null){
                            result += '<td>'+rooms[i].building.zone.code+' - '+rooms[i].building.zone.name+'</td>';
                        }else{
                            result += '<td>-</td>';
                        }
                    }
                    result += '<td>'+rooms[i].building.name+'</td>';
                    result += '<td>'+rooms[i].level.name+'</td>';
                    result += '<td><input type="checkbox" class="checkAllState" name="room[]" value="'+rooms[i].id+'"></td>';
                    result +='</tr>';
                }
                if(campus!=null && zone!=null){
                    if(campus==roomcampus && zone==roomzone){
                        result += '<tr>';
                        result += '<td>'+rooms[i].code+'</td>';
                        result += '<td>'+rooms[i].name+'</td>';
                        result += '<td>'+rooms[i].building.campus.code+' - '+rooms[i].building.campus.name+'</td>';
                        if(rooms[i].faculty_id!=null){
                            result += '<td>'+rooms[i].zone.code+' - '+rooms[i].zone.name+'</td>';
                        }else{
                            if(rooms[i].building.zone_id!=null){
                                result += '<td>'+rooms[i].building.zone.code+' - '+rooms[i].building.zone.name+'</td>';
                            }else{
                                result += '<td>-</td>';
                            }
                        }
                        result += '<td>'+rooms[i].building.name+'</td>';
                        result += '<td>'+rooms[i].level.name+'</td>';
                        result += '<td><input type="checkbox" class="checkAllState" name="room[]" value="'+rooms[i].id+'"></td>';
                        result +='</tr>';
                    }
                }
            }
        }

        result += '</tbody></table>';
        $('#divResult').html(result);
            var table = $('#result').DataTable( {
            "aaSorting": [0, 'desc'],
            "paging":   true,
            "ordering": false,
            "info":     false,
            "searching" : true,
            "bFilter" : true,
            "columnDefs": [
                { "orderable": false, "targets": [] }
            ],
            "pagingType": "simple_numbers",
            "lengthMenu": [ 10, 25, 50, 75, 100 ] ,
            "lengthChange": false ,
            "pageLength" : 10 ,
            "language": {
                "paginate": {
                    "next": ">",
                    "previous" : "<"
                }
            }
        });
    });

    var allStateChecked = $('.checkAllState:checked').length;
    var allState = $('.checkAllState').length;

    if(allStateChecked == allState){
        $('.toggleState').prop('checked', true);
    }

    // check all state
    $('.toggleState').click(function(event) {
        if(this.checked) {
            // Iterate each checkbox
            $('.checkAllState').each(function() {
                this.checked = true;
            });
        }
        else {
            $('.checkAllState').each(function() {
                this.checked = false;
            });
        }
    });

    $('.datepicker').datepicker({
        autoclose: true,
        format: 'dd/mm/yyyy'
    });

    var $dateStart = $('input[name="start_date"]').first();
    var $dateEnd = $('input[name="end_date"]').first();
    $dateStart.add($dateEnd).on('changeDate change', function(){
        if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
            hopeWarnEndBeforeStart($dateEnd, true);
        }
    });

    $('.createCombineRoom').click(function(event){

        event.preventDefault();

        if (hopeIsEndBeforeStart($dateStart.val(), $dateEnd.val())) {
            toastr.error('End date cannot be less than start date.', 'Failure!');
            return;
        }

        var fd = new FormData($("#createCombineRoomForm")[0]);
        console.log(...fd);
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
                    url: '{{ route('combineroom.store') }}',
                    data: fd,
                    dataType:'JSON',
                    type:'POST',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        window.location.href = '{{ route('combineroom.view') }}';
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
