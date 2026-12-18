@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Time Slot</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
        <form role="form" id="createTimeSlotForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Timeslot Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Study Mode</label><span class="text-red">*</span>
                        <select class="form-control" id="studymode" name="studymode" required="required">
                            <option selected>Select Study Mode</option>
                            @foreach ($modes as $mode)
                            <option value="{{$mode->id}}">{{$mode->study_mode_code}} - {{$mode->study_mode_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus Name</label><span class="text-red">*</span>
                        <select class="form-control" id="campus" name="campus" required="required">
                            <option selected>Select Campus</option>
                            @foreach ($campus as $campus)
                            <option value="{{$campus->id}}">{{ $campus->code .' - '. $campus->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Pattern</label><span class="text-red">*</span>
                        <select class="form-control" id="patern" name="patern" required="required">
                            <option selected>Select Pattern</option>
                            @foreach ($paterns as $patern)
                            <option value="{{$patern->id}}">{{$patern->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group bootstrap-timepicker">
                        <label>Slot Start Time</label><span class="text-red">*</span>
                        <input type="text" id="start_time" name="start_time" required="true" class="form-control timepicker" />
                    </div>
                    <div class="col-sm-6 form-group bootstrap-timepicker">
                        <label>Slot End Time</label><span class="text-red">*</span>
                        <input type="text" id="end_time" name="end_time" required="true" class="form-control timepicker" />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Start Day</label><span class="text-red">*</span>
                        <select class="form-control" id="start_day" name="start_day" required="required">
                            <option selected>Select Start Day</option>
                            @foreach ($sdays as $sday)
                            <option value="{{$sday->id}}">{{$sday->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Day</label><span class="text-red">*</span>
                        <select class="form-control" id="end_day" name="end_day" required="required">
                            <option selected>Select End Day</option>
                            @foreach ($sdays as $sday)
                            <option value="{{$sday->id}}">{{$sday->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Duration</label><span class="text-red">*</span>
                        <select class="form-control" id="duration" name="duration" required="required">
                            <option selected>Select Duration</option>
                            <option value="30">30 Minutes</option>
                        </select>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Weekend</label><span class="text-red">*</span><br/>
                        @foreach ($sdays as $sday)
                        <input type="checkbox" name="chkWeekend[]" style="margin-right: 10px; margin-left: 15px;" value="{{$sday->id}}">{{$sday->name}}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Recess Hour
            <span class="pull-right">
                <button type="button" class="btn btn-primary btn-sm addRecess"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Recess Hour</button>
            </span>
        </h4>

        <div class="box box-success">
            <div class="box-body">
                <div class="col-md-12">
                    <table width="100%" cellpadding="10" cellspacing="50" id="tblRecess">
                        <tr>
                            <th class="col-md-3" style="padding: 10px">Day</th>
                            <th class="text-center col-md-4">Start Time</th>
                            <th class="text-center col-md-4">End Time</th>
                            <th>&nbsp;</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createTimeSlot"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('timeslot.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('timeslot.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
        $('.timepicker').timepicker({
          showInputs: false,
          showMeridian: false
        });

        function removeRow(obj){
            $(obj).closest('tr').remove();
        }

        $(document).ready(function() {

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

            $('.createTimeSlot').click(function(event){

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

                var fd = new FormData($("#createTimeSlotForm")[0]);
                fd.append('recess',data);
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
                            url: '{{ route('timeslot.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                localStorage.setItem("atcreatedSuccess",response.OperationStatus);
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
