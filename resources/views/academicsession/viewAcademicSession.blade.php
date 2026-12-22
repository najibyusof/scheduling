@extends('layouts.master')
@section('contentHeader')
@php
    $totalSessions = $academicsessions->count();
    $activeSessions = $academicsessions->filter(function ($item) { return strtoupper((string) $item->isActive) === 'Y'; })->count();
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-calendar"></i> Academic Session</span></h1>
    <p class="hope-page-subtitle">Manage academic sessions, their group, dates and lecturer weeks.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-list"></i>{{ number_format($totalSessions) }} {{ $totalSessions === 1 ? 'session' : 'sessions' }}</span>
        <span><i class="fa fa-check-circle"></i>{{ number_format($activeSessions) }} active</span>
        <span><i class="fa fa-ban"></i>{{ number_format($totalSessions - $activeSessions) }} inactive</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="hope-preset-page">
	@if( session('successStatus') )
		<input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
		{{ session()->forget('successStatus') }}
	@else
		<input type="hidden" id="hidStatus" value="-">
	@endif
	<div class="box hope-preset-card">
		<div class="box-header row hope-card-head">
			<div class="col-md-6">
				<h3 class="box-title"><i class="fa fa-list"></i> Academic session directory</h3>
				<p class="hope-card-subtitle">Search sessions, update status and edit or delete a session.</p>
			</div>
			<div class="col-md-6">
				<div class="hope-head-actions hope-preset-actions">
					@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
					<a href="{{ route('academicsession.create') }}" class="btn btn-primary btn-edt-add">
						<i class="fa fa-plus"></i> Add session
					</a>
					@endif
					<button id="act" type="button" class="btn btn-default" data-toggle="collapse" data-target="#presetFilters" aria-controls="presetFilters" aria-expanded="{{ isset($formData) ? 'true' : 'false' }}"><i class="fa fa-sliders"></i> Filters</button>
					<div id="button" class="hope-export-actions"></div>
				</div>
			</div>
		</div>
		<div id="presetFilters" class="hope-preset-filters collapse {{ isset($formData) ? 'in' : '' }}">
			<form id="search-form" name="search-form" method="post" action="{{ route('academicsession.view') }}">
				{{ csrf_field() }}
				<div class="hope-preset-filter-grid">
					<div class="form-group">
						<label>Academic Session Code</label>
						<input type="text" class="form-control" name="code" value="{{ isset($formData['code']) ? $formData['code'] : null }}" placeholder="Enter session code">
					</div>
					<div class="form-group">
						<label>Academic Session Name</label>
						<input type="text" class="form-control" name="name" value="{{ isset($formData['name']) ? $formData['name'] : null }}" placeholder="Enter session name">
					</div>
					<div class="form-group">
						<label>Academic Session Description</label>
						<input type="text" class="form-control" name="description" value="{{ isset($formData['description']) ? $formData['description'] : null }}" placeholder="Enter description">
					</div>
					<div class="form-group">
						<label>Academic Session Group</label>
						<select class="form-control" name="group">
							<option value="" selected>Select Group</option>
							@foreach($groups as $group)
								<option value="{{ $group->id }}" {{ isset($formData['group']) && $formData['group']==$group->id ? 'selected' : '' }}>{{ $group->academic_session_group_name }}</option>
							@endforeach
						</select>
					</div>
					<div class="form-group">
						<label>Academic Session Status</label>
						<select class="form-control" name="status">
							<option value="" selected>Select Status</option>
							<option value="Y" {{ isset($formData['status']) && $formData['status']=="Y" ? 'selected' : '' }}>Active</option>
							<option value="N" {{ isset($formData['status']) && $formData['status']=="N" ? 'selected' : '' }}>Inactive</option>
						</select>
					</div>
					<div class="hope-preset-filter-actions">
						<button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
						<a href="{{ route('academicsession.view') }}" role="button" class="btn btn-default"><i class="fa fa-repeat"></i> Reset</a>
					</div>
				</div>
			</form>
		</div>
		<div class="box-body hope-preset-body">
			<div class="hope-preset-table-wrap">
				<table id="result" class="table table-striped table-hover hope-preset-table">
					<thead>
					  <tr>
						<th>Academic Session Code</th>
						<th>Academic Session Name</th>
						<th>Academic Session Description</th>
						<th>Academic Session Group</th>
						<th>Academic Session Start Date</th>
						<th>Academic Session End Date</th>
						@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
							<th>Status</th>
						@endif
						<th>Action</th>
					  </tr>
					</thead>
					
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

			var table = $('#result').DataTable({
                "serverSide": true,
                "processing": true,
                "serverMethod": "post",
                "responsive": true,
                "ordering": true,
                "paging": true,
                "info": true,
                "searching": true,
                "pageLength": 10,
                "pagingType": "full_numbers",
                "lengthMenu": [ 10, 25, 50, 75, 100 ],
                "columnDefs": [{ "orderable": false, "targets": -1 }],
                "ajax": {
                    "url": "{{ route('datatable.data', ['module' => 'academicsession']) }}",
                    "data": function (d) {
                        var $scope = $('#search-form').length ? $('#search-form') : $('form').first();
                        $scope.find('input[name],select[name],textarea[name]').each(function () {
                            var name = $(this).attr('name') || this.id;
                            if (name && name !== '_token') { d[name] = $(this).val(); }
                        });
                    },
                    "dataSrc": "data"
                }
            });

            $('body').on('click', '.generateLecturerWeek', function(event){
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

        	$('body').on('click', '.dropLecturerWeek', function(event){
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

			$('body').on('click', '.deleteAcademicSession', function(event){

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
