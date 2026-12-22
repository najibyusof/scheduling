@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Time Slot',
    'subtitle' => 'Update the time slot details, recess hours and generated slots.',
    'chips' => [
        'Timetable Management' => 'fa fa-calendar-o',
        'Edit existing time slot' => 'fa fa-pencil',
    ],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-clock-o"></i> Time slot details</h3>
                    <p class="hope-card-subtitle">Update the time slot information and recess hours.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit time slot</span>
            </div>
        <form role="form" id="editTimeSlotForm">
            @csrf
            <div class="box-body hope-preset-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Timeslot Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control"  value="{{ $timeslots->name }}"/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Study Mode</label><span class="text-red">*</span>
                        <select class="form-control" id="studymode" name="studymode" required="required">
                            <option selected>Select Study Mode</option>
                            @foreach ($modes as $mode)
                            <option value="{{$mode->id}}" {{ $timeslots->study_mode_id==$mode->id? 'selected':'' }}>{{$mode->study_mode_code}} - {{$mode->study_mode_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus Name</label><span class="text-red">*</span>
                        <select class="form-control" id="campus" name="campus" required="required">
                            <option selected>Select Campus</option>
                            @foreach ($campus as $campus)
                            <option value="{{$campus->id}}" {{ $timeslots->campus_id==$campus->id? 'selected':'' }}>{{ $campus->code .' - '. $campus->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Pattern</label><span class="text-red">*</span>
                        <select class="form-control" id="patern" name="patern" required="required">
                            <option selected>Select Pattern</option>
                            @foreach ($paterns as $patern)
                            <option value="{{$patern->id}}" {{ $timeslots->patern==$patern->id? 'selected':'' }}>{{$patern->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group bootstrap-timepicker">
                        <label>Timeslot Start Time</label><span class="text-red">*</span>
                        <input type="text" id="start_time" name="start_time" required="true" class="form-control timepicker" value="{{ $timeslots->start_time }}" />
                    </div>
                    <div class="col-sm-6 form-group bootstrap-timepicker">
                        <label>Timeslot End Time</label><span class="text-red">*</span>
                        <input type="text" id="end_time" name="end_time" required="true" class="form-control timepicker" value="{{ $timeslots->end_time }}" />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Start Day</label><span class="text-red">*</span>
                        <select class="form-control" id="start_day" name="start_day" required="required">
                            <option selected>Select Start Day</option>
                            @foreach ($sdays as $sday)
                            <option value="{{$sday->id}}" {{ $timeslots->start_day==$sday->id? 'selected':'' }}>{{$sday->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Day</label><span class="text-red">*</span>
                        <select class="form-control" id="end_day" name="end_day" required="required">
                            <option selected>Select End Day</option>
                            @foreach ($sdays as $sday)
                            <option value="{{$sday->id}}" {{ $timeslots->end_day==$sday->id? 'selected':'' }}>{{$sday->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Duration</label><span class="text-red">*</span>
                        <select class="form-control" id="duration" name="duration" required="required">
                            <option selected>Select Duration</option>
                            <option value="30" {{$timeslots->duration==30? 'selected':''}}>30 Minutes</option>
                        </select>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Weekend</label><span class="text-red">*</span>
                        @foreach ($sdays as $sday)
                        <input type="checkbox" name="chkWeekend[]" style="margin-right: 10px; margin-left: 15px;" value="{{$sday->id}}"
                        @foreach ($weekends as $weekend)
                             @if ($weekend->weekend_id==$sday->id) checked   @endif
                        @endforeach
                        >{{$sday->name}}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-clock-o"></i> Recess Hour</h4><p>Manage recess hours for this time slot.</p></div>
            <button type="button" class="btn btn-primary btn-sm addRecess"><i class="fa fa-plus"></i> Add Recess Hour</button>
        </div>

        <div class="box box-success hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="col-md-12">
                    <table width="100%" cellpadding="10" cellspacing="50" id="tblRecess">
                        <tr>
                            <th class="col-md-3" style="padding: 10px">Day</th>
                            <th class="text-center col-md-4">Start Time</th>
                            <th class="text-center col-md-4">End Time</th>
                            <th>&nbsp;</th>
                        </tr>
                        @foreach ($rehats as $rehat)
                            <tr>
                                <td><select name="dayRecess" class="form-control">
                                        <option>Select Day</option>
                                        @foreach ($sdays as $sday)
                                            <option value="{{$sday->id}}" {{$sday->id==$rehat->day_id? 'selected':''}}>{{$sday->name}}</option>
                                        @endforeach
                                    </select></td>
                                <td class='text-center bootstrap-timepicker' style='padding: 10px'>
                                    <input type="text" class="form-control timepicker" name="recess_start" value="{{$rehat->start_time}}">
                                </td>
                                <td class='text-center bootstrap-timepicker' style='padding: 10px'>
                                    <input type="text" class="form-control timepicker" name="recess_end" value="{{$rehat->end_time}}">
                                </td>
                                <td align='right'>
                                    <button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button>
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-clock-o"></i> Slot Generated</h4><p>Generated start and end times for this time slot.</p></div>
        </div>

        <div class="box box-success hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="col-md-12">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Start Time</th>
                                <th class="text-center">End Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($slots as $slot)
                            <tr>
                                <td class="text-center">{{ $slot->start_time }}</td>
                                <td class="text-center">{{ $slot->end_time }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editTimeSlot"> Save</button>
                    <a href="{{ route('timeslot.edit',encrypt($timeslots->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('timeslot.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>

        </form>
    </div>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        function removeRow(obj){
            $(obj).closest('tr').remove();
        }

        $(document).ready(function() {
            $('.timepicker').timepicker({
              showInputs: false,
              showMeridian: false
            });

            $('body').on('click','.addRecess',function () {
                var obj = "<tr>";
                var str = "MONDAY|TUESDAY|WEDNESDAY|THURSDAY|FRIDAY|SATURDAY|SUNDAY";
                var arr = str.split("|");

                obj += "<td><select name='dayRecess' class='form-control'><option>Select Day</option>";
                for (var a=1;a<8;a++){
                    obj += "<option value='" + a + "'>" + arr[a-1] + "</option>";
                }
                obj += "</select></td>";
                obj += "<td class='text-center bootstrap-timepicker' style='padding: 10px'><input type='text' class='form-control timepicker' name='recess_start'></td>";
                obj += "<td class='text-center bootstrap-timepicker' style='padding: 10px'><input type='text' class='form-control timepicker' name='recess_end'></td>";
                obj += "<td align='right'><button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button></td>";
                obj += "</tr>";
                $("#tblRecess").append(obj);

                $('.timepicker').timepicker({
                  showInputs: false,
                  showMeridian: false
                });
            });

            $('.editTimeSlot').click(function(event){

                event.preventDefault();

                var table = document.getElementById("tblRecess");
                var data="";

                for (var i = 1; i< table.rows.length;  i++) {
                    row = table.rows[i];
                    for (var j=0; j<3;  j++) {
                        col = row.cells[j];
                        if (j==0){
                            if (data==""){
                                data += col.firstChild.value;
                            }  else {
                                data += "|" + col.firstChild.value;
                            }
                        }

                        if (j==1){
                            data += "~" + col.children[1].value;
                        }

                        if (j==2){
                            data += "~" + col.children[1].value;
                        }
                    }
                }

                var fd = new FormData($("#editTimeSlotForm")[0]);
                fd.append('recess',data);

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
                            url: '{{ route('timeslot.update',encrypt($timeslots->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('timeslot.view') }}';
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
