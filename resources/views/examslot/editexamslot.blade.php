@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Examination Time Slot</span>
    </h1>
@endsection
@section('content')
@php
    $monday=0;
    $tuesday=0;
    $wednesday=0;
    $thursday=0;
    $friday=0;
    $saturday=0;
    $sunday=0;
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="editExamTimetableForm">
        	@csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Slot Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required class="form-control" value="{{$timeslots->name}}" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Slot Count</label><span class="text-red">*</span>
                        <select class="form-control" id="slotcount" name="slotcount" required>
                            <option value="" selected> Select Slot Count</option>
                            @for($a=1;$a<11;$a++)
                            <option value="{{$a}}" {{$timeslots->slot_count==$a? 'selected':''}}> {{$a}} </option>
                            @endfor
                        </select>   
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Description</label><span class="text-red">*</span>
                        <textarea id="description" name="description" required class="form-control">{{$timeslots->description}}</textarea>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Day to exclude </label><span class="text-red">*</span> :
                        @foreach ($sdays as $sday)
                        <input type="checkbox" name="chkWeekend[]" style="margin-right: 10px; margin-left: 15px; cursor: pointer;" value="{{$sday->id}}"  
                        @foreach ($weekends as $weekend) 
                             @if ($weekend->weekend_id==$sday->id) 
                                checked
                                @php
                                    switch(intval($weekend->weekend_id)){
                                        case 1:
                                            $monday = 1;
                                            break;
                                        case 2:
                                            $tuesday = 1;
                                            break;
                                        case 3:
                                            $wednesday = 1;
                                            break;
                                        case 4:
                                            $thursday = 1;
                                            break;
                                        case 5:
                                            $friday = 1;
                                            break;
                                        case 6:
                                            $saturday = 1;
                                            break;
                                        case 7:
                                            $sunday = 1;
                                            break;
                                    }                                        
                                @endphp
                             @endif

                        @endforeach 
                        >{{$sday->name}}
                        @endforeach
                    </div>
                </div>                    
            </div>    		
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Time Slot Details
        </h4>

        <div class="box box-warning">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-12" id="divSlotDetails">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Day / Time</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <th class="text-center">Slot {{$d}}</th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                                @if ($monday==0)
                                <tr>
                                    <th>Monday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time1" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                                @if ($tuesday==0)
                                <tr>
                                    <th>Tuesday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time2" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                                @if ($wednesday==0)
                                <tr>
                                    <th>Wednesday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time3" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                                @if ($thursday==0)
                                <tr>
                                    <th>Thursday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time4" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                                @if ($friday==0)
                                <tr>
                                    <th>Friday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time5" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                                @if ($saturday==0)
                                <tr>
                                    <th>Saturday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time6" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                                @if ($sunday==0)
                                <tr>
                                    <th>Sunday</th>
                                    @for ($d=1;$d<=$timeslots->slot_count;$d++)
                                        <td class="text-center">
                                            <div class="bootstrap-timepicker">
                                                <input type="text" name="start_time7" class="form-control timepicker text-center">
                                            </div>
                                        </td>
                                    @endfor
                                </tr>
                                @endif
                            </tbody>                            
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save editExamSlot"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('examslot.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('examslot.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection
@section('scripts')
	<script type="text/javascript">
        var slots = {!! json_encode($slots->toArray(), JSON_HEX_TAG) !!};

        populateSlot({{$timeslots->slot_count}});

        function populateSlot(slot){
            var arr = [];
            var stime = '';
            var html = '<table class="table table-striped table-bordered">';
            html += '<thead><tr><th>Days /Time</th>';
            for (var i=1;i<=slot;i++){
                html += '<th class="text-center">Slot ' + i + '</td>';
            }

            if ({{$monday}}==0){
                html += '</tr><tbody><tr><th>Monday</th>'
                for (var x=0;x<slots.length;x++){
                    if (slots[x].day_id==1){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time1" value="' + stime + '"></div></td>';
                }
            }

            if ({{$tuesday}}==0){
                html += '</tr><tr><th>Tuesday</th>'
                arr = [];
                for (x=0;x<slots.length;x++){
                    if (slots[x].day_id==2){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time2" value="' + stime + '"></div></td>';
                }
            }

            if ({{$wednesday}}==0){
                html += '</tr><tr><th>Wednesday</th>'
                arr = [];
                for (x=0;x<slots.length;x++){
                    if (slots[x].day_id==3){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time3" value="' + stime + '"></div></td>';
                }
            }

            if ({{$thursday}}==0){
                html += '</tr><tr><th>Thursday</th>'
                arr = [];
                for (x=0;x<slots.length;x++){
                    if (slots[x].day_id==4){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time4" value="' + stime + '"></div></td>';
                }
            }

            if ({{$friday}}==0){
                html += '</tr><tr><th>Friday</th>'
                arr = [];
                for (x=0;x<slots.length;x++){
                    if (slots[x].day_id==5){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time5" value="' + stime + '"></div></td>';
                }
            }

            if ({{$saturday}}==0){
                html += '</tr><tr><th>Saturday</th>'
                arr = [];
                for (x=0;x<slots.length;x++){
                    if (slots[x].day_id==6){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time6" value="' + stime + '"></div></td>';
                }
            }

            if ({{$sunday}}==0){
                html += '</tr><tr><th>Sunday</th>'
                arr = [];
                for (x=0;x<slots.length;x++){
                    if (slots[x].day_id==7){
                        arr.push(slots[x].start_time);
                    }
                }
                for (var i=1;i<=slot;i++){
                    stime = '';
                    if (i<=arr.length && arr.length > 0){
                        stime = arr[i-1];
                    }
                    html += '<td class="text-center"><div class="bootstrap-timepicker"><input type="text" class="form-control timepicker text-center" name="start_time7" value="' + stime + '"></div></td>';
                }
            }

            html += '</tr></tbody></thead>';
            html += '</table>';

            $("#divSlotDetails").html('');
            $("#divSlotDetails").append(html);

            $('.timepicker').timepicker({
              showInputs: false,
              showMeridian: false,
              defaultTime: false
            });
        }

		$(document).ready(function() {
            $(document).on('change','#slotcount', function(){
                populateSlot($(this).val());
            });

            $('.editExamSlot').click(function(event){
                event.preventDefault();
                var fd = new FormData($("#editExamTimetableForm")[0]);
                if ({{$monday}}==0){
                    $("input:text[name=start_time1]").each(function(){
                        fd.append('start1[]', $(this).val());
                    });
                }

                if ({{$tuesday}}==0){
                    $("input:text[name=start_time2]").each(function(){
                        fd.append('start2[]', $(this).val());
                    });
                }

                if ({{$wednesday}}==0){
                    $("input:text[name=start_time3]").each(function(){
                        fd.append('start3[]', $(this).val());
                    });
                }

                if ({{$thursday}}==0){
                    $("input:text[name=start_time4]").each(function(){
                        fd.append('start4[]', $(this).val());
                    });
                }

                if ({{$friday}}==0){
                    $("input:text[name=start_time5]").each(function(){
                        fd.append('start5[]', $(this).val());
                    });
                }

                if ({{$saturday}}==0){
                    $("input:text[name=start_time6]").each(function(){
                        fd.append('start6[]', $(this).val());
                    });
                }

                if ({{$sunday}}==0){
                    $("input:text[name=start_time7]").each(function(){
                        fd.append('start7[]', $(this).val());
                    });
                }

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('examslot.update', encrypt($timeslots->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('examslot.view') }}';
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
                });
            });
	    });		
	</script>
@endsection