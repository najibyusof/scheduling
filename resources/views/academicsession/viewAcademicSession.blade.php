@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Academic Session</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="row">
	@if( session('successStatus') )
		<input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
		{{ session()->forget('successStatus') }}
	@else
		<input type="hidden" id="hidStatus" value="-">
	@endif
	<div class="col-md-12">
		<div class="box">
			<div class="box-header row">
                <div class="col-md-6">
                    <h3 class="box-title">
                    	<div class="fa fa-reorder"></div>&nbsp;List of Academic Session
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="pull-right">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
	                    <a href="{{ route('academicsession.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    	<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a>
                        @endif
                        <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse" data-target="#searchBox" style="height: 32px; padding: 5px 12px; font-size: 14px; border-radius: 1px"><span><i class="fa fa-search"></i>  Search</span></button>
                	</div>
                </div>
            </div>
            @if(isset($formData))
			<div id="searchBox" class="box-body collapse in">
			@else
			<div id="searchBox" class="box-body collapse">
			@endif
				<form id="search-form" name="search-form" method="post" action="{{ route('academicsession.view') }}">
					{{csrf_field()}}
					<div class="box-body">
						<div class="row">
							<div class="col-md-3">
								<label>Academic Session Code</label>
								<input type="text" class="form-control" name="code" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Activity Action By Name">
                            </div>
                            <div class="col-md-3">
								<label>Academic Session Name</label>
								<input type="text" class="form-control" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Activity Action By Name">
							</div>
							<div class="col-md-3">
								<label>Academic Session Description</label>
								<input type="text" class="form-control" name="description" value="{{ isset($formData)?$formData['description']:null }}" placeholder="Enter Activity Action By Description">
                            </div>
                            <div class="col-md-3">
                                <label>Academic Session Group</label>
                                <select class="form-control" name="group">
                                    <option value="" selected>Select Status</option>
                                    @if(isset($formData))
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}" {{ $formData['group']==$group->id?"selected":"" }}>{{ $group->academic_session_group_name }}</option>
                                        @endforeach
                                    @else
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}">{{ $group->academic_session_group_name }}</option>
                                        @endforeach
                                    @endif
                                </select>
							</div>
							<div class="col-md-3">
                                <label>Academic Session Status</label>
                                <select class="form-control" name="status">
                                    <option value="" selected>Select Status</option>
                                    @if(isset($formData))
                                        <option value="Y" {{ $formData['status']=="Y"?"selected":"" }}>Active</option>
                                        <option value="N" {{ $formData['status']=="N"?"selected":"" }}>Inactive</option>
                                    @else
                                        <option value="Y">Active</option>
                                        <option value="N">Inactive</option>
                                    @endif
                                </select>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12">
								<div class="pull-right">
									<button class="btn btn-primary" type="submit"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
									<a href="{{ route('academicsession.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
            <div class="box-body">
            	<table id="result" class="table table-striped">
        			<thead>
        			  <tr>
        				<th>Academic Session Code</th>
        				<th>Academic Session Name</th>
        				<th>Academic Session Description</th>
        				<th>Academic Session Group</th>
        				<th>Academic Session Start Date</th>
        				<th>Academic Session End Date</th>
        				@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
        					<th>Academic Session Status</th>
        				@endif
        				<th>Action</th>
        			  </tr>
        			</thead>
        			<tbody>
        			@foreach($academicsessions as $academicsession)
        				<tr>
        					<td>{{ $academicsession->academic_session_code }}</td>
        					<td>{{ $academicsession->academic_session_name }}</td>
    						<td>{{ $academicsession->academic_session_description }}</td>
    						<td>{{ optional($academicsession->academicsessiongroup)->academic_session_group_name }}</td>
    						<td>{{ $academicsession->start_date->format('d-m-Y') }}</td>
    						<td>{{ $academicsession->end_date->format('d-m-Y') }}</td>
    						@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
        						<td>
        							<input type="checkbox" id="active_status" data-key="{{ encrypt($academicsession->id) }}" name="active_status" {{ $academicsession->isActive=="Y"? 'checked':'' }} style="cursor:pointer"> {{ $academicsession->isActive=="Y"? 'Active':'Not Active' }}
        						</td>
        					@endif
        					<td>
                                {{-- @if (!$lecturerweeks->where('academic_session_id',$academicsession->id)->first())
						    	<button class="btn btn-primary generateLecturerWeek" data-id="{{ encrypt($academicsession->id) }}" type="button">
						        	<span class="btn-label">
										<i class="ti-trash"></i>
									</span>Generate Week
						        </button>
                                @endif
                                @if ($lecturerweeks->where('academic_session_id',$academicsession->id)->first())
						        <button class="btn btn-warning dropLecturerWeek" data-id="{{ encrypt($academicsession->id) }}" type="button">
                                    <span class="btn-label">
                                        <i class="ti-trash"></i>
									</span>Drop Week
						        </button>
                                @endif
						        @if ($lecturerweeks->where('academic_session_id',$academicsession->id)->first())
					        	<a href="{{ route('academicsession.viewdetail',encrypt($academicsession->id)) }}" class="btn btn-info">
					        		<span class="btn-label">
										<i class="ti-pencil"></i>
									</span>View
						    	</a>
						        @else --}}
                                    @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                                    <a href="{{ route('academicsession.edit',encrypt($academicsession->id)) }}" class="btn btn-default btn-fill">
                                        <span class="btn-label">
                                            <i class="ti-pencil"></i>
                                            Edit
                                        </span>
                                    </a>
                                    @endif
                                {{-- @endif --}}
                                @if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))
                                    {{-- @if (!$lecturerweeks->where('academic_session_id',$academicsession->id)->first()) --}}
                                    <button class="btn btn-danger btn-fill deleteAcademicSession" data-id="{{ encrypt($academicsession->id) }}" type="button">
                                        <span class="btn-label">
                                            <i class="ti-trash"></i>
                                            Delete
                                        </span>
                                    </button>
                                    {{-- @endif --}}
                                @endif
        					</td>
        				</tr>
        			@endforeach
        			</tbody>
        		</table>
            </div>
		</div>
	</div>
</div>
@endif
@endsection
@section('scripts')

	<script type="text/javascript">
		$(document).ready(function() {

			if ($("#hidStatus").val()!="-"){
				toastr.success($("#hidStatus").val(), 'Success!');
				$("#hidStatus").val("-");
			}

			var table = $('#result').DataTable( {
	            "aaSorting": [0, 'desc'],
	            "paging":   true,
	            "ordering": true,
	            "info":     true,
	            "searching" : true,
	            "columnDefs": [
	                { "orderable": false, "targets": [] },
	                { "visible": false, "targets": [2,4,5] }
	            ],
	            "pagingType": "simple_numbers",
	            "lengthMenu": [ 10, 25, 50, 75, 100 ] ,
	            "lengthChange": true ,
	            "pageLength" : 10 ,
	            "language": {
	                "paginate": {
	                    "next": ">",
	                    "previous" : "<"
	                }
            	}
        	});

            $('.generateLecturerWeek').click(function(event){
        		event.preventDefault();
				var id = $(this).data("id");

				swal({
					title: 'Are you sure?',
					text: "You won't be able to revert this!",
					type: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Yes, generate it!'
				}).then((result) => {
					if (result.value == true) {
						$.ajax({
							url: '{{ route('academicsession.generate') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('academicsession.view') }}';
							},
							error: function(response) {
								toastr.error('Data not generated. Please contact administrator for further assistance.', 'Error!');
							}
						});
					}
				}).catch(function(){
					toastr.error('Data not generated.', 'Canceled!');
				})
        	});

        	$('.dropLecturerWeek').click(function(event){
        		event.preventDefault();
				var id = $(this).data("id");

				swal({
					title: 'Are you sure?',
					text: "You won't be able to revert this!",
					type: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Yes, drop it!'
				}).then((result) => {
					if (result.value == true) {
						$.ajax({
							url: '{{ route('academicsession.drop') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('academicsession.view') }}';
							},
							error: function(response) {
								toastr.error('Data not droped. Please contact administrator for further assistance.', 'Error!');
							}
						});
					}
				}).catch(function(){
					toastr.error('Data not droped.', 'Canceled!');
				})
        	});

			$('.deleteAcademicSession').click(function(event){

				event.preventDefault();

				var id = $(this).data("id");

				swal({
					title: 'Are you sure?',
					text: "You won't be able to revert this!",
					type: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Yes, delete it!'
				}).then((result) => {

					if (result.value == true) {
						$.ajax({
							url: '{{ route('academicsession.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('academicsession.view') }}';
							},
							error: function(response) {
								toastr.error("Data can't be deleted", 'Failure!');
							}
						});
					}
				}).catch(function(){
					toastr.error('Data not deleted', 'Canceled!');
				})
			});

			var buttons = new $.fn.dataTable.Buttons(table, {
        	buttons: [
	        {
	            extend: 'excelHtml5',
	            text:'Excel <i class="fa fa-file-excel-o"></i>',
	            exportOptions: {
	                columns: ':visible:not(.not-export-col)'
	            }
	        },
	        {
	            extend: 'pdfHtml5',
	            text:'PDF <i class="fa fa-file-pdf-o"></i>',
	            exportOptions: {
	                columns: ':visible:not(.not-export-col)',
	            },
	            filename: 'Academic Session Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'Academic Session Information Report'
	        },
	        'colvis'
	        ]

	        }).container().appendTo($('#button'));

	        $('body').on('click','#active_status',function () {
				var status = "";
				if (this.checked) {
					status = "Y";
				} else {
					status = "N";
				}

				var token = '{{ csrf_token() }}';
				var id = $(this).data('key');
				var dataFrm = new FormData();
				dataFrm.append('id',id);
				dataFrm.append('status',status);
				dataFrm.append('_token',token);

				$.ajax({
	                type : 'POST',
	                url : '{{ route('academicsession.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('academicsession.view') }}';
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
			});
		});

	</script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
	<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
	<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css">
	<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>

	<style type="text/css">
	.dt-button-collection a.buttons-columnVisibility:before,
	.dt-button-collection a.buttons-columnVisibility.active span:before {
	    display:block;
	    position:absolute;
	    top:1.2em;
	    left:0;
	    width:12px;
	    height:12px;
	    box-sizing:border-box;
	}

	.dt-button-collection a.buttons-columnVisibility:before {
	    content:' ';
	    margin-top:-6px;
	    margin-left:10px;
	    border:1px solid black;
	    border-radius:3px;
	}

	.dt-button-collection a.buttons-columnVisibility.active span:before {
	    color: red;
	    content:'\2714';
	    margin-top:-11px;
	    margin-left:12px;
	    text-align:center;
	    text-shadow:1px 1px #DDD, -1px -1px #DDD, 1px -1px #DDD, -1px 1px #DDD;
	}

	.dt-button-collection a.buttons-columnVisibility span {
	    margin-left:20px;
	}

	.thcustom {
	    text-align: center;
	    vertical-align: top;
	  }
	</style>

@endsection

