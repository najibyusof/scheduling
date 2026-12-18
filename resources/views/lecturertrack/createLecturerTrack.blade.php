@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Lecturer Track</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
        <form role="form" id="createLecturerTrackForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    <!-- <div class="col-sm-6 form-group">
                        <label>Faculty</label><span class="text-red">*</span>
                        <select class="form-control" id="faculty" name="faculty" required>
                            <option selected>Select Faculty</option>
                            @foreach ($facultys as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->code .' - '. $faculty->name }}</option>
                            @endforeach
                        </select>
                    </div> -->
                    <div class="col-sm-6 form-group">
                        <label>Grade</label><span class="text-red">*</span>
                        <select class="form-control" id="grade" name="grade" required>
                            <option selected>Select Grade</option>
                            @foreach ($grades as $grade)
                                @if($grade)
                                    <option value="{{ $grade }}">{{ $grade }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Lecturer Track</label><span class="text-red">*</span>
                        <select id="lecturertrack" name="lecturertrack" class="form-control" required>
                            <option value="">Select Lecturer Track</option>
                            @foreach($lecturertrackpresettings as $lecturertrackpresetting)
                                <option value="{{ $lecturertrackpresetting->id }}">
                                    {{ $lecturertrackpresetting->lecturer_track_presetting_code }} - {{ $lecturertrackpresetting->lecturer_track_presetting_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Hour Per Day</label><span class="text-red">*</span>
                        <select id="hourperday" name="hourperday" class="form-control" required>
                            @for ($i=0;$i<=24;$i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Hour Per Week</label><span class="text-red">*</span>
                        <select id="hourperweek" name="hourperweek" class="form-control" required>
                            @for ($i=0;$i<=100;$i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-clock-o" style="margin-right: 10px; margin-left: 10px;"></i>Block Slot Time
        </h4>
        <div class="box box-success">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="result" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th class="text-center">All Day</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Monday</td>
                                    <td>
                                        <select id="mondayStart" name="mondayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="mondayEnd" name="mondayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkMonday"  style="cursor: pointer;"></td>
                                </tr>
                                <tr>
                                    <td>Tuesday</td>
                                    <td>
                                        <select id="tuesdayStart" name="tuesdayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="tuesdayEnd" name="tuesdayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkTuesday"  style="cursor: pointer;"></td>
                                </tr>
                                <tr>
                                    <td>Wednesday</td>
                                    <td>
                                        <select id="wednesdayStart" name="wednesdayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="wednesdayEnd" name="wednesdayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkWednesday"  style="cursor: pointer;"></td>
                                </tr>
                                <tr>
                                    <td>Thursday</td>
                                    <td>
                                        <select id="thursdayStart" name="thursdayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="thursdayEnd" name="thursdayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkThursday"  style="cursor: pointer;"></td>
                                </tr>
                                <tr>
                                    <td>Friday</td>
                                    <td>
                                        <select id="fridayStart" name="fridayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="fridayEnd" name="fridayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkFriday"  style="cursor: pointer;"></td>
                                </tr>
                                <tr>
                                    <td>Saturday</td>
                                    <td>
                                        <select id="saturdayStart" name="saturdayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="saturdayEnd" name="saturdayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkSaturday"  style="cursor: pointer;"></td>
                                </tr>
                                <tr>
                                    <td>Sunday</td>
                                    <td>
                                        <select id="sundayStart" name="sundayStart" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td>
                                        <select id="sundayEnd" name="sundayEnd" class="form-control">
                                            <option>-</option>
                                            @for ($i=7;$i<24;$i++)
                                                <option value="{{ $i.':00' }}">{{ $i.':00'}}</option>
                                            @endfor
                                        </select>
                                    </td>
                                    <td  class="text-center"><input type="checkbox" name="chkSunday"  style="cursor: pointer;"></td>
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
                <div class="pull-right">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createLecturerTrack"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('lecturertrack.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('lecturertrack.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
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
        $(document).ready(function() {

            $('.createLecturerTrack').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createLecturerTrackForm")[0]);
                console.log(fd);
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
                            url: '{{ route('lecturertrack.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('lecturertrack.view') }}';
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
      });
    </script>
@endsection
