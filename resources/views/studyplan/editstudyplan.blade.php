@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit Study Plan</span>
    </h1>
@endsection
@section('content')
<div class="row">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12">
        <div class="box box-primary">            
        	<form role="form" id="editStudyPlanForm">
            	@csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Program</label><span class="text-red">*</span>
                            <select class="form-control" id="program" name="program">
                                <option value="" selected> Select Program</option>
                                @foreach($programs as $program)
                                <option value="{{$program->id}}" {{ $studyplans->program_id==$program->id? 'selected':'' }}> {{$program->program_name}} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $studyplans->study_plan_code }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $studyplans->study_plan_name }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Description</label><span class="text-red">*</span>
                            <textarea id="description" name="description" class="form-control" required="">{{ $studyplans->study_plan_description }}</textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="pull-right">
                                <button type="submit" class="btn btn-primary btn-lg fa fa-save editStudyPlan"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                                <a href="{{ route('studyplan.edit',encrypt($studyplans->id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                                <a href="{{ route('studyplan.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                            </div>
                        </div>
                    </div>
                </div>
    		</form>
        </div>

        <h4 style="margin-bottom: 15px;">
            <i class="fa fa-file" style="margin-right: 10px; margin-left: 10px;"></i>Semester & Subject List        
            <span class="pull-right">
                <button class="btn btn-primary btn-sm addSubject"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Subject</button>
            </span>
        </h4>
        <div class="box box-primary">
            <div class="box-body">
                <table id="result" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Semester</th>
                            <th>Subject Code</th>
                            <th>Subject Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="addMdl" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" id="addMdlHeader">Subject</h4>
            </div>
            <div class="modal-body" id="addMdl_body">

            </div>
            <div class="modal-footer">
                <button type="button" id="submitMdl" class="btn btn-info">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

@include('adminLTE.partial.delModal')
@endsection
@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            $('body').on('click','.addSubject',function () {
                var id = "{{ $studyplans->id }}" ;
                $.get('/admin/studyplan/searchSubjectModal/' + encodeURI(id),function (data) {
                    $('#addMdl_body').html(data);
                    $('#addMdl').modal('show');
                });
            });

            $('body').on('click','#submitMdl',function () {
                var dataFrm = new FormData($('#sessionForm')[0]);

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            type : 'POST',
                            url : '{{ route('studyplan.storesubject') }}',
                            processData : false ,
                            contentType : false ,
                            data : dataFrm,
                            success : function(data){
                                toastr.success(data.message, 'Success!');
                                $('#addMdl').modal('hide');
                                $('#result').DataTable().ajax.reload( null, false );
                            },
                            error: function(jqXhr, json, errorThrown)
                            {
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
                    toastr.error('Subject not added.', 'Canceled!');
                });
            });

            $('.editStudyPlan').click(function(event){
                event.preventDefault();

                var fd = new FormData($("#editStudyPlanForm")[0]);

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
                            url: '{{ route('studyplan.update',encrypt($studyplans->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('studyplan.view') }}';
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

            var table = $('#result').DataTable( {
                "processing" : true,
                "serverSide" : true,
                "responsive" : true ,
                "ajax": {
                    "url": "{{ route('studyplan.viewStudyPlanSubject') }}",
                    "data": function ( d ) {
                        d.id = "{{encrypt($studyplans->id)}}"
                        d.src = "datatable" ;
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {   "data": "semester.name" },
                    {   "data": "subject.subject_code" },
                    {   "data": "subject.subject_name" },
                    {   "data": "isActive" },
                    {
                        "data": "id",
                        "render": function ( data, type, row, meta ) {
                            return '<button type="button" class="btn btn-danger btn-sm del-modal" value="/admin/studyplan/deleteSubject/' + data + '">&nbsp; Delete</button>' + "&nbsp" ;
                        }
                    }
                ],
                'ordering' : false,
                "paging":   true,
                "pageLength": 10,
                "info":   false,
            });
        });
    </script>
@endsection