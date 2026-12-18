@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Examination Time Slot</span>
    </h1>
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="createExamTimeSlotForm">
        	@csrf
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-6 form-group">
                        <label>Slot Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Slot Count</label><span class="text-red">*</span>
                        <select class="form-control" id="slotcount" name="slotcount" required>
                            <option value="" selected> Select Slot Count</option>
                            @for($a=1;$a<11;$a++)
                            <option value="{{$a}}"> {{$a}} </option>
                            @endfor
                        </select>   
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Description</label><span class="text-red">*</span>
                        <textarea id="description" name="description" required="true" class="form-control"></textarea>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Day to exclude</label><span class="text-red">* </span>:
                        @foreach ($sdays as $sday)
                        <input type="checkbox" name="chkWeekend[]" style="margin-right: 10px; margin-left: 15px; cursor: pointer;" value="{{$sday->id}}">{{$sday->name}}
                        @endforeach
                    </div>
                </div>                    
            </div>    		
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" class="btn btn-primary btn-lg fa fa-save createExamSlot"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('examslot.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('examslot.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection
@section('scripts')
	<script type="text/javascript">
		$(document).ready(function() {
            $('.createExamSlot').click(function(event){
                event.preventDefault();
                var fd = new FormData($("#createExamTimeSlotForm")[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('examslot.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('examslot.view') }}';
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
	    });		
	</script>
@endsection