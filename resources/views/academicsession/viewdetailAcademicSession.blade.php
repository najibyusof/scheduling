@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-calendar"></i> View Academic Session</span></h1>
    <p class="hope-page-subtitle">View the academic session details and its lecturer weeks.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar"></i>Academic Calendar</span>
        <span><i class="fa fa-eye"></i>Read only</span>
    </div>
</div>
@endsection
@section('content')
<div class="hope-preset-page">
    <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-calendar"></i> Academic session details</h3>
                <p class="hope-card-subtitle">Session information for {{ $academicsessions->academic_session_name }}.</p>
            </div>
            <span class="hope-preset-badge"><i class="fa fa-info-circle"></i> {{ $academicsessions->academic_session_code }}</span>
        </div>
        <div class="box-body hope-preset-body">
            <div class="row">
                <div class="col-sm-6 form-group">
                    <label>Academic Session Code</label><span class="text-red">*</span>
                    <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $academicsessions->academic_session_code }}" readonly/>
                </div>
                <div class="col-sm-6 form-group">
                    <label>Academic Session Name</label><span class="text-red">*</span>
                    <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $academicsessions->academic_session_name }}" readonly/>
                </div>
                <div class="col-sm-6 form-group">
                    <label>Academic Session Group</label>
                    <select class="form-control" name="group" disabled>
                        <option value="" selected>Select Group</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ $academicsessions->academic_session_group_id==$group->id?"selected":"" }}>{{ $group->academic_session_group_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 form-group">
                    <label>Academic Session Start Date</label>
                    <input class="form-control" type="text" name="start_date" value="{{ $academicsessions->start_date->format('d/m/Y') }}" readonly/>
                </div>
                <div class="col-sm-6 form-group">
                    <label>Academic Session Description</label><span class="text-red">*</span>
                    <textarea class="form-control" type="text" name="description" readonly>{{ $academicsessions->academic_session_description }}</textarea>
                </div>
                <div class="col-sm-6 form-group">
                    <label>Academic Session End Date</label>
                    <input class="form-control" type="text" name="end_date" value="{{ $academicsessions->end_date->format('d/m/Y') }}" readonly/>
                </div>
            </div>
        </div>
    </div>

    <div class="box hope-preset-card">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-building-o"></i> Academic session lecturer week</h3>
                <p class="hope-card-subtitle">List of lecturer weeks for this academic session.</p>
            </div>
        </div>
        <div class="box-body hope-preset-body">
            <div class="hope-preset-table-wrap">
                <table id="result" class="table table-striped table-hover hope-preset-table">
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
                            <td>{{ optional($lecturerweek->lecturer_week_start_date)->format('d-M-Y') }}</td>
                            <td>{{ optional($lecturerweek->lecturer_week_end_date)->format('d-M-Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box-footer hope-preset-list-footer">
            <a href="{{ route('academicsession.view') }}" class="btn btn-default btn-fill pull-right">
                <i class="fa fa-arrow-left"></i>
                Back
            </a>
        </div>
    </div>
</div>
@endsection
