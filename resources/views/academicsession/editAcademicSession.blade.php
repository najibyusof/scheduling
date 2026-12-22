@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Academic Session</span></h1>
    <p class="hope-page-subtitle">Update the session details and lecturer week dates for {{ $academicsessions->academic_session_name }}.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-calendar"></i>Academic Calendar</span>
        <span><i class="fa fa-pencil"></i>Edit existing session</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-calendar"></i> Academic session details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the academic session directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit session</span>
            </div>
            <form role="form" id="editAcademicSessionForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $academicsessions->academic_session_code }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $academicsessions->academic_session_name }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Group</label>
                            <select class="form-control" name="group">
                                <option value="" selected>Select Group</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}" {{ $academicsessions->academic_session_group_id==$group->id?"selected":"" }}>{{ $group->academic_session_group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Start Date</label><span class="text-red">*</span>
                            <input class="form-control datepicker" type="text" name="start_date" value="{{ $academicsessions->start_date->format('d/m/Y') }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required>{{ $academicsessions->academic_session_description }}</textarea>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Academic Session End Date</label><span class="text-red">*</span>
                            <input class="form-control datepicker" type="text" name="end_date" value="{{ $academicsessions->end_date->format('d/m/Y') }}" required/>
                        </div>
                    </div>
                </div>

                <div class="box-body hope-preset-body">
                    <div class="hope-preset-section">
                        <div class="hope-preset-section-head">
                            <div>
                                <h4><i class="fa fa-building-o"></i> Academic session lecturer week</h4>
                                <p>Update the start and end date for each of the 14 lecturer weeks.</p>
                            </div>
                        </div>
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
                                    @for($i=1;$i<=14;$i++)
                                        @php $lecturerweek = $lecturerweeks->where('lecturer_week_name','Week '.$i)->first(); @endphp
                                        <tr>
                                            <td>Week {{ $i }}<input type="hidden" name="week_{{ $i }}" value="{{ optional($lecturerweek)->lecturer_week_name }}"></td>
                                            <td><input class="form-control datepicker" type="text" name="start_date_week[{{ $i }}]" value="{{ optional(optional($lecturerweek)->lecturer_week_start_date)->format('d/m/Y') }}"/></td>
                                            <td><input class="form-control datepicker" type="text" name="end_date_week[{{ $i }}]" value="{{ optional(optional($lecturerweek)->lecturer_week_end_date)->format('d/m/Y') }}"/></td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editAcademicSessions"> Save</button>
                                <a href="{{ route('academicsession.edit',encrypt($academicsessions->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('academicsession.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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
        $(document).ready(function() {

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

            $('.datepicker').datepicker({
              autoclose: true,
              format: 'dd/mm/yyyy'
            });

            function academicDatePairs(){
                var pairs = [[$('input[name="start_date"]').first(), $('input[name="end_date"]').first()]];
                for (var i = 1; i <= 14; i++) {
                    pairs.push([
                        $('input[name="start_date_week[' + i + ']"]').first(),
                        $('input[name="end_date_week[' + i + ']"]').first()
                    ]);
                }
                return pairs;
            }

            function academicDateRangeInvalid(){
                var pairs = academicDatePairs();
                for (var i = 0; i < pairs.length; i++) {
                    if (pairs[i][0].length && pairs[i][1].length && hopeIsEndBeforeStart(pairs[i][0].val(), pairs[i][1].val())) {
                        return true;
                    }
                }
                return false;
            }

            $('.datepicker').on('changeDate change', function(){
                var $input = $(this);
                var name = $input.attr('name') || '';
                var $start = null;
                var $end = null;
                if (name === 'start_date') {
                    $start = $input;
                    $end = $('input[name="end_date"]').first();
                } else if (name === 'end_date') {
                    $end = $input;
                    $start = $('input[name="start_date"]').first();
                } else {
                    var m = name.match(/^start_date_week\[(\d+)\]$/);
                    if (m) {
                        $start = $input;
                        $end = $('input[name="end_date_week[' + m[1] + ']"]').first();
                    }
                    m = name.match(/^end_date_week\[(\d+)\]$/);
                    if (m) {
                        $end = $input;
                        $start = $('input[name="start_date_week[' + m[1] + ']"]').first();
                    }
                }
                if ($start && $end && $start.length && $end.length && hopeIsEndBeforeStart($start.val(), $end.val())) {
                    hopeWarnEndBeforeStart($end, true);
                }
            });

            $('.editAcademicSessions').click(function(event){

                event.preventDefault();

                if (academicDateRangeInvalid()) {
                    toastr.error('End date cannot be less than start date.', 'Failure!');
                    return;
                }

                var fd = new FormData($("#editAcademicSessionForm")[0]);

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
                            url: '{{ route('academicsession.update',encrypt($academicsessions->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('academicsession.view') }}';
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
                                        positionClass : 'toast-top-right',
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
        });
    </script>

@endsection
