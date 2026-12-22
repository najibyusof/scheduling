@extends('layouts.master')

@section('content')
<div class="card">
	<div class="card-content">
		<h3 class="card-title">Course List</h3>
			<a href="{{ route('course.create') }}">
				<button type="button" class="btn btn-info btn-fill pull-right">
					<span class="btn-label">
						<i class="ti-check"></i>
						Create Course
					</span>
				</button>
			</a>
	</div>
    <div class="clearfix"></div>
    <div class="card-body">
        <div class="card-content">
    		<table class="table table-striped">
    			<thead>
    			  <tr>
    			  	<th>Code</th>
    				<th>Name</th>
    				<th>Description</th>
    				<th>Status</th>
    				<th>Action</th>
    			  </tr>
    			</thead>
    			<tbody>
			 	@php $i = 0; @endphp 
    			@foreach($courses as $course)
    				<tr>
    					<td>{{ $course->code }}</td>
    					<td>{{ $course->name }}</td>
    					<td>{{ $course->description }}</td>
    					<td>
    						<input name="toggleStatus" class="toggle" id="toggle-{{ $i }}" data-index="{{ $i }}" type="checkbox" data-id="{{ encrypt($course->id) }}" {{ $course->isActive == 'Y' ? "checked" : "" }}>
    					</td>
    					<td>
    						<a href="{{ route('course.edit',encrypt($course->id)) }}" class="btn btn-warning btn-fill">
    							<span class="btn-label">
    								<i class="ti-pencil"></i>
    								Edit                            
    							</span>
    						</a>
    						<button class="btn btn-danger btn-fill deleteStatus" data-id="{{ encrypt($course->id) }}" type="button">
    							<span class="btn-label">
    								<i class="ti-trash"></i>
    								Delete
    							</span>
    						</button>
    					</td>

    				</tr>
    			@php $i++; @endphp
    			@endforeach
    			</tbody>
    		</table>
         </div>
    </div>   
</div>

@endsection
@push('scripts')
	
	<script type="text/javascript">
		$(document).ready(function() {
			 

			if(localStorage.getItem("stdeletedSuccess"))
			{
				swal({
					title: 'Done!',
					text: 'Data has been deleted.',
					type:'success',
					showConfirmButton: false,
					timer: 1500,
				})  
				localStorage.clear();
			}           
			if(localStorage.getItem("stcreatedSuccess"))
			{
				swal({
					title: 'Done!',
					text: 'Data has been created.',
					type: 'success',
					showConfirmButton: false,
					timer: 1500,
				})  
				localStorage.clear();
			}

			            $('body').on('click', '.deleteStatus', function(event){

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
					
					if (result == true) {
						$.ajax({
							url: '{{ route('course.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								localStorage.setItem("stdeletedSuccess",response.OperationStatus);
								window.location.href = '{{ route('course.view') }}';
							}, 
							error: function(response) {                             
								swal({
									title: 'Error!',
									text: 'Data not deleted. Please contact administrator for further assistance.',
									type:'error',
									showConfirmButton: false,
									timer: 1500,
								})
							}
						});
					}
				}).catch(function(){
					swal({
						title: 'Canceled!',
						text: 'Data not deleted.',
						type:'error',
						showConfirmButton: false,
						timer: 1500,
					})  
				})
			});
		$(".toggle").bootstrapSwitch();

		$(".toggle").on('switchChange.bootstrapSwitch', function (e, data) {

					var index = $(this).data("index");

					console.log(index);
					$(this).bootstrapSwitch('state', !data, true);

					var id = $("#toggle-"+index).data("id");
					var status = ($("#toggle-"+index).is(':checked'));

					console.log(id,status);

					swal({
						title: 'Are you sure?',
						text: "You want to update status!",
						type: 'warning',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Yes, update it!'
					}).then((result) => {

						if (result == true) {
							$.ajax({
								url: '{{ route('course.updatestatus') }}',
								data: {
									"id": id,
									"status" : status,
								},
								dataType:'JSON',
								type:'POST',
								success: function(response) {
									swal({
										title: 'Done!',
										text: 'Data has been updated.',
										type: 'success',
										showConfirmButton: false,
										timer: 1500,
									});
									$("#toggle-"+index).bootstrapSwitch('toggleState', true, true);
								},
								error: function(response) {
									swal({
										title: 'Error!',
										text: 'Data not updated. Please contact administrator for further assistance.',
										type:'error',
										showConfirmButton: false,
										timer: 1500,
									})
								}
							});
						}
					}).catch(function(){
						swal({
							title: 'Canceled!',
							text: 'Data not updated.',
							type:'error',
							showConfirmButton: false,
							timer: 1500,
						})
					})
			});

		});

	</script>

@endpush

