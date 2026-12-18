@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; View Academic Session</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Code</label><span class="text-red">*</span>
                        <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $academicsessions->academic_session_code }}" readonly/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $academicsessions->academic_session_name }}" readonly/>
                    </div>
                    <div class="col-md-6 form-group">
                        <label>Academic Session Group</label>
                        <select class="form-control" name="group" readonly>
                            <option value="" selected>Select Status</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ $academicsessions->delivery_period_group_id==$group->id?"selected":"" }}>{{ $group->delivery_period_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Start Date</label>
                        <input class="form-control datepicker" type="text" name="start_date" value="{{ $academicsessions->start_date->format('d/m/Y') }}" readonly/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session Description</label><span class="text-red">*</span>
                        <textarea class="form-control" type="text" name="description" readonly>{{ $academicsessions->academic_session_description }}</textarea>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Academic Session End Date</label>
                        <input class="form-control datepicker" type="text" name="end_date" value="{{ $academicsessions->end_date->format('d/m/Y') }}" readonly/>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-building-o" style="margin-right: 10px; margin-left: 10px;"></i>Academic Session Lecturer Week
        </h4>

        <div class="box box-warning">
            <div class="box-body">
                <div class="row">
                   <div class="col-sm-12">
                        <table id="result" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Lecturer Week Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lecturerweeks as $lecturerweek)
                                <tr>
                                    <td>{{ $lecturerweek->lecturer_week_name }}</td>
                                    <td>{{ $lecturerweek->lecturer_week_start_date->format('d-M-Y') }}</td>
                                    <td>{{ $lecturerweek->lecturer_week_end_date->format('d-M-Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
@endsection
