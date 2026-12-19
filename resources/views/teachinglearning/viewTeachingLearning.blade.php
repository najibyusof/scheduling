@extends('layouts.master')
@section('contentHeader')
@php
    $totalActivities = $teachinglearning->count();
    $activeActivities = $teachinglearning->filter(function ($item) { return strtoupper((string) $item->isActive) === 'Y'; })->count();
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-graduation-cap"></i> Teaching &amp; Learning</span></h1>
    <p class="hope-page-subtitle">Manage teaching and learning activities, slot duration and required slots.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-list"></i>{{ number_format($totalActivities) }} {{ $totalActivities === 1 ? 'activity' : 'activities' }}</span>
        <span><i class="fa fa-check-circle"></i>{{ number_format($activeActivities) }} active</span>
        <span><i class="fa fa-ban"></i>{{ number_format($totalActivities - $activeActivities) }} inactive</span>
    </div>
</div>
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
	<div class="col-md-12 hope-preset-page">
		<div class="box hope-preset-card">
			<div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                    	<i class="fa fa-list"></i> Teaching &amp; learning directory
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="hope-preset-actions">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
	                    <a href="{{ route('teachinglearning.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    	<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a>
                        @endif
                	</div>
                </div>
            </div>
	        <div class="box-body">
	        	<table id="result" class="table table-striped table-hover hope-preset-table">
					<thead>
				      <tr>
				      	<th>Teaching & Learning Name</th>
                        <th>Teaching & Learning Description</th>
	    				<th>Teaching & Learning Slot Duration</th>
	    				<th>Class Activity</th>
	    				<th>Slot Require</th>
                        @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                            <th>Teaching & Learning Status</th>
                        @endif
	    				<th>Action</th>
				      </tr>
				    </thead>
				    <tbody>
				    	@foreach($teachinglearning as $teachinglearning)
	    				<tr>
	    					<td>{{ $teachinglearning->name }}</td>
                            <td>{{ $teachinglearning->description }}</td>
	    					<td>{{ optional($teachinglearning)->slot_duration }}</td>
	    					<td>{{ $teachinglearning->activity->name }}</td>
                            <td>{{ $teachinglearning->slot_require }}</td>
                            @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                                <td>
                                    <label class="hope-status-switch"><input type="checkbox" id="active_status" class="active-status" data-key="{{ encrypt($teachinglearning->id) }}" name="active_status" {{ $teachinglearning->isActive=="Y"? 'checked':'' }}><span>{{ strtoupper((string) $teachinglearning->isActive) === 'Y' ? 'Active' : 'Inactive' }}</span></label>
                                </td>
                            @endif
						    <td>
                                @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                                    <a href="{{ route('teachinglearning.edit',encrypt($teachinglearning->id)) }}" class="btn btn-default">
                                        <span class="btn-label">
                                            <i class="fa fa-pencil"></i>
                                        </span>Edit
                                    </a>
                                @endif
                                @if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))
                                    <button class="btn btn-danger deleteTeachingLearning" data-id="{{ encrypt($teachinglearning->id) }}" type="button">
                                        <span class="btn-label">
                                            <i class="fa fa-trash"></i>
                                        </span>Delete
                                    </button>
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
	<!-- SlimScroll -->
    <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
    <!-- FastClick -->
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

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
	                { "orderable": false, "targets": [] }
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

			$('#result').on('click', '.deleteTeachingLearning', function(event){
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
							url: '{{ route('teachinglearning.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('teachinglearning.view') }}';
							},
							error: function(response) {
								toastr.error('Data not deleted. Please contact administrator for further assistance.', 'Error!');
							}
						});
					}
				}).catch(function(){
					toastr.error('Data not deleted.', 'Canceled!');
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
	            filename: 'Teaching & Learning Activity Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'Teaching & Learning Activity Information Report'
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
	                url : '{{ route('teachinglearning.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('teachinglearning.view') }}';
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
