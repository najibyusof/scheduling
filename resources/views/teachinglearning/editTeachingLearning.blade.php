@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit Teaching &amp; Learning</span></h1>
    <p class="hope-page-subtitle">Update the activity details, slot duration or required slots.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-graduation-cap"></i>Pre-settings</span>
        <span><i class="fa fa-pencil"></i>Edit existing activity</span>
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
                    <h3 class="box-title"><i class="fa fa-graduation-cap"></i> Teaching &amp; learning details</h3>
                    <p class="hope-card-subtitle">Update the information shown in the teaching and learning directory.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit activity</span>
            </div>
            <form role="form" id="editTeachingLearningActivityForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Class Activity</label><span class="text-red">*</span>
                            <select class="form-control" id="classactivity" name="classactivity" required="required">
                                <option value="" selected>Select Class Activity</option>
                                @foreach ($classactivity as $classactivity)
                                <option value="{{$classactivity->id}}" {{$teachinglearning->class_activity_id==$classactivity->id? 'selected':''}}>{{$classactivity->code}} - {{$classactivity->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Slot Duration</label><span class="text-red">*</span>
                            <select class="form-control" id="duration" name="duration" required="required">
                            <option value="" selected>Select Duration</option>
                                <option value="30" {{$teachinglearning->slot_duration==30? 'selected':''}}>30 Minutes</option>
                                <option value="60" {{$teachinglearning->slot_duration==60? 'selected':''}}>60 Minutes</option>
                                <option value="90" {{$teachinglearning->slot_duration==90? 'selected':''}}>90 Minutes</option>
                                <option value="120" {{$teachinglearning->slot_duration==120? 'selected':''}}>120 Minutes</option>
                                <option value="150" {{$teachinglearning->slot_duration==150? 'selected':''}}>150 Minutes</option>
                                <option value="180" {{$teachinglearning->slot_duration==180? 'selected':''}}>180 Minutes</option>
                                <option value="210" {{$teachinglearning->slot_duration==210? 'selected':''}}>210 Minutes</option>
                                <option value="240" {{$teachinglearning->slot_duration==240? 'selected':''}}>240 Minutes</option>
                                <option value="270" {{$teachinglearning->slot_duration==270? 'selected':''}}>270 Minutes</option>
                                <option value="300" {{$teachinglearning->slot_duration==300? 'selected':''}}>300 Minutes</option>
                                <option value="330"{{$teachinglearning->slot_duration==330? 'selected':''}}>330 Minutes</option>
                                <option value="360"{{$teachinglearning->slot_duration==360? 'selected':''}}>360 Minutes</option>
                                <option value="390"{{$teachinglearning->slot_duration==390? 'selected':''}}>390 Minutes</option>
                                <option value="420"{{$teachinglearning->slot_duration==420? 'selected':''}}>420 Minutes</option>
                                <option value="450"{{$teachinglearning->slot_duration==450? 'selected':''}}>450 Minutes</option>
                                <option value="480"{{$teachinglearning->slot_duration==480? 'selected':''}}>480 Minutes</option>
                                <option value="510"{{$teachinglearning->slot_duration==510? 'selected':''}}>510 Minutes</option>
                                <option value="540"{{$teachinglearning->slot_duration==540? 'selected':''}}>540 Minutes</option>
                                <option value="570"{{$teachinglearning->slot_duration==570? 'selected':''}}>570 Minutes</option>
                                <option value="600"{{$teachinglearning->slot_duration==600? 'selected':''}}>600 Minutes</option>
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Slot Require</label><span class="text-red">*</span>
                            <select class="form-control" id="slotrequire" name="slotrequire" required="required">
                                <option value="">Select Slot Require</option>
                                @for ($i = 1; $i < 10; $i++)
                                    <option value="{{$i}}" {{$teachinglearning->slot_require==$i? 'selected':''}}>{{$i}}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Teaching & Learning Name</label><span class="text-red">*</span>
                            <input class="form-control" type="text" name="name" value="{{$teachinglearning->name}}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Teaching & Learning Description</label><span class="text-red">*</span>
                            <textarea id="description" name="description" required="true" class="form-control">{{$teachinglearning->description}}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editTeachingLearningActivity"> Save</button>
                                <a href="{{ route('teachinglearning.edit',encrypt($teachinglearning->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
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

            $('.editTeachingLearningActivity').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#editTeachingLearningActivityForm")[0]);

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
                            url: '{{ route('teachinglearning.update',encrypt($teachinglearning->id)) }}',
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
                                        timeOut: 100000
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
