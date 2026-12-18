@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Student Subject</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="createStudentSubjectForm">
            	@csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Student Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Student ID</label><span class="text-red">*</span>
                            <input type="text" id="studentID" name="studentID" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Program</label><span class="text-red">*</span>
                            <select class="form-control" id="program" name="program">
                                <option value="" selected> Select Program</option>
                                @foreach($programs as $program)
                                <option value="{{$program->id}}"> {{$program->program_name}} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Subject</label><span class="text-red">*</span>
                            <select class="form-control" id="subject" name="subject">
                                <option value="" selected> Select Subject</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save createStudentSubject"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('studentsubject.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('studentsubject.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                            </div>
                        </div>
                    </div>
                </div>
    		</form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('.createStudentSubject').click(function(event){
                event.preventDefault();

                var fd = new FormData($("#createStudentSubjectForm")[0]);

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
                            url: '{{ route('studentsubject.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('studentsubject.view') }}';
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

            $(document).on('change','#program', function(){
                var programID = $(this).val();
                var div = $(this).parent();
                var op = '';

                $.ajax({
                    type : 'GET',
                    url : '{{ route('subject.programsubject') }}',
                    data : {'id':programID},
                    success : function(data){
                        console.log(data);
                        op += '<option value="0">Select Subject</option>';
                        for (var i=0; i<data.length; i++){
                            op += '<option value="' + data[i].subject.id + '">' + data[i].subject.subject_code + ' - ' + data[i].subject.subject_name + '</option>';
                        }

                        $('#subject').html('');
                        $('#subject').append(op);
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });
        });
    </script>
@endsection