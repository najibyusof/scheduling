@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-plus-circle"></i> Create Teaching &amp; Learning</span></h1>
    <p class="hope-page-subtitle">Add a teaching and learning activity with its slot duration and requirements.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-graduation-cap"></i>Pre-settings</span>
        <span><i class="fa fa-asterisk"></i>Required fields marked *</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page hope-preset-form-page">
        <div class="box hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-graduation-cap"></i> Teaching &amp; learning details</h3>
                    <p class="hope-card-subtitle">Choose the class activity, slot rules and activity name.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New activity</span>
            </div>
            <form role="form" id="createTeachingLearningActivityForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Class Activity</label><span class="text-red">*</span>
                            <select class="form-control" id="classactivity" name="classactivity" required="required">
                                <option value="" selected>Select Class Activity</option>
                                @foreach ($classactivity as $classactivity)
                                <option value="{{$classactivity->id}}">{{$classactivity->code}} - {{$classactivity->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Slot Duration</label><span class="text-red">*</span>
                            <select value="" class="form-control" id="duration" name="duration" required="required">
                            <option selected>Select Duration</option>
                                <option value="30">30 Minutes</option>
                                <option value="60">60 Minutes</option>
                                <option value="90">90 Minutes</option>
                                <option value="120">120 Minutes</option>
                                <option value="150">150 Minutes</option>
                                <option value="180">180 Minutes</option>
                                <option value="210">210 Minutes</option>
                                <option value="240">240 Minutes</option>
                                <option value="270">270 Minutes</option>
                                <option value="300">300 Minutes</option>
                                <option value="330">330 Minutes</option>
                                <option value="360">360 Minutes</option>
                                <option value="390">390 Minutes</option>
                                <option value="420">420 Minutes</option>
                                <option value="450">450 Minutes</option>
                                <option value="480">480 Minutes</option>
                                <option value="510">510 Minutes</option>
                                <option value="540">540 Minutes</option>
                                <option value="570">570 Minutes</option>
                                <option value="600">600 Minutes</option>
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Slot Require</label><span class="text-red">*</span>
                            <select class="form-control" id="slotrequire" name="slotrequire" required="required">
                                <option value="" selected>Select Slot Require</option>
                                @for ($i = 1; $i < 10; $i++)
                                    <option value="{{$i}}">{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Teaching & Learning Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Teaching & Learning Description</label><span class="text-red">*</span>
                            <textarea id="description" name="description" required="true" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createTeachingLearningActivity"> Save</button>
                                <a href="{{ route('teachinglearning.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('teachinglearning.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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

    <script type="text/javascript">
        $(document).ready(function() {

            $('.createTeachingLearningActivity').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createTeachingLearningActivityForm")[0]);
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
                            url: '{{ route('teachinglearning.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('teachinglearning.view') }}';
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
