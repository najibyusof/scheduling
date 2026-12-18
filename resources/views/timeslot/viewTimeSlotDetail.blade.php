@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Time Slot</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
        <form role="form" id="editTimeSlotForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Timeslot Name</label><span class="text-red">*</span>
                        <input type="text" class="form-control" value="{{ $timeslots->name }}" readonly="" />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Campus Name</label><span class="text-red">*</span>
                        <input type="text" class="form-control" value="{{ $timeslots->campus->name }}" readonly="" />
                    </div>
                    <div class="col-sm-6 form-group bootstrap-timepicker">
                        <label>Timeslot Start Time</label><span class="text-red">*</span>
                        <input type="text" class="form-control" value="{{ $timeslots->start_time }}" readonly="" />
                    </div>
                    <div class="col-sm-6 form-group bootstrap-timepicker">
                        <label>Timeslot End Time</label><span class="text-red">*</span>
                        <input type="text" class="form-control" value="{{ $timeslots->end_time }}" readonly="" />
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Timeslot Start Day</label><span class="text-red">*</span>
                        <select class="form-control" id="start_day" name="start_day" disabled="">
                            <option selected>Select Start Day</option>
                            @foreach ($sdays as $sday)
                            <option value="{{$sday->id}}" {{ $timeslots->start_day==$sday->id? 'selected':'' }}>{{$sday->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>End Day</label><span class="text-red">*</span>
                        <select class="form-control" id="end_day" name="end_day" disabled="">
                            <option selected>Select End Day</option>
                            @foreach ($sdays as $sday)
                            <option value="{{$sday->id}}" {{ $timeslots->end_day==$sday->id? 'selected':'' }}>{{$sday->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Duration</label><span class="text-red">*</span>
                        <select class="form-control" id="duration" name="duration" disabled="">
                            <option selected>Select Duration</option>
                            <option value="5" {{$timeslots->duration==5? 'selected':''}}>5 Minutes</option>
                            <option value="10" {{$timeslots->duration==10? 'selected':''}}>10 Minutes</option>
                            <option value="15" {{$timeslots->duration==15? 'selected':''}}>15 Minutes</option>
                            <option value="20" {{$timeslots->duration==20? 'selected':''}}>20 Minutes</option>
                            <option value="30" {{$timeslots->duration==30? 'selected':''}}>30 Minutes</option>
                            <option value="60" {{$timeslots->duration==60? 'selected':''}}>60 Minutes</option>
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Patern</label><span class="text-red">*</span>
                        <select class="form-control" id="patern" name="patern" disabled="">
                            <option selected>Select Patern</option>
                            @foreach ($paterns as $patern)
                            <option value="{{$patern->id}}" {{ $timeslots->patern==$patern->id? 'selected':'' }}>{{$patern->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Weekend</label><span class="text-red">*</span>
                        @foreach ($sdays as $sday)
                        <input type="checkbox" name="chkWeekend[]" disabled="" style="margin-right: 10px; margin-left: 15px;" value="{{$sday->id}}"  
                        @foreach ($weekends as $weekend) 
                             @if ($weekend->weekend_id==$sday->id) checked   @endif                                 
                        @endforeach 
                        >{{$sday->name}}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Recess Hour
        </h4>
        
        <div class="box box-success">
            <div class="box-body">
                <div class="col-md-12">
                    <table width="100%" cellpadding="10" cellspacing="50" id="tblRecess">
                        <tr>
                            <th class="col-md-3" style="padding: 10px">Day</th>
                            <th class="text-center col-md-4">Start Time</th>
                            <th class="text-center col-md-4">End Time</th>
                        </tr>
                        @foreach ($rehats as $rehat)
                            <tr>
                                <td><select name="dayRecess" class="form-control" disabled="">
                                        <option>Select Day</option>
                                        @foreach ($sdays as $sday)
                                            <option value="{{$sday->id}}" {{$sday->id==$rehat->day_id? 'selected':''}}>{{$sday->name}}</option>
                                        @endforeach
                                    </select></td>
                                <td class='text-center bootstrap-timepicker' style='padding: 10px'>
                                    <input type="text" class="form-control timepicker" name="recess_start" value="{{$rehat->start_time}}" readonly="">
                                </td>
                                <td class='text-center bootstrap-timepicker' style='padding: 10px'>
                                    <input type="text" class="form-control timepicker" name="recess_end" value="{{$rehat->end_time}}" readonly="">
                                </td>
                            </tr>
                        @endforeach
                    </table>
                </div>                
            </div>        
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Slot Generated
        </h4>

        <div class="box box-success">
            <div class="box-body">
                <div class="col-md-12">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">Timeslot Start Time</th>
                                <th class="text-center">Timeslot End Time</th>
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
                <div class="pull-right">
                    <a href="{{ route('timeslot.view') }}" class="btn btn-default btn-lg fa fa-sign-out"><font style="font-family: arial">&nbsp; Back</font></a>
                </div>
            </div>
        </div>

        </form>
    </div>
</div>
@endsection