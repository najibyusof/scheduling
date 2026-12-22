@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-sitemap',
    'title' => 'Department',
    'subtitle' => 'Manage departments and their campuses.',
    'chips' => ['Space Management' => 'fa fa-building'],
])
@endsection
@section('content')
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
                    	<i class="fa fa-list"></i> Department directory
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="hope-preset-actions">
	                    <a href="{{ route('department.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    	<span><i class="fa fa-plus"></i>Add</span>
	                    </a>
                        <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse" data-target="#searchBox"><span><i class="fa fa-search"></i>  Search</span></button>
                	</div>
                </div>
                @if(isset($formData))
                <div id="searchBox" class="box-body collapse in">
                    @else
                    <div id="searchBox" class="box-body collapse">
                        @endif
                        <form id="search-form" name="search-form" method="post" action="{{ route('department.view') }}">
                            {{csrf_field()}}
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Campus Name</label>
                                        <input type="text" class="form-control" name="campusname" value="{{ isset($formData)?$formData['campusname']:null }}" placeholder="Enter Campus Name">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Department Code</label>
                                        <input type="text" class="form-control" name="departmentcode" value="{{ isset($formData)?$formData['departmentcode']:null }}" placeholder="Enter Department Code">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Department Name</label>
                                        <input type="text" class="form-control" name="departmentname" value="{{ isset($formData)?$formData['departmentname']:null }}" placeholder="Enter Department Name">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Department Description</label>
                                        <input type="text" class="form-control" name="departmentdescription" value="{{ isset($formData)?$formData['departmentdescription']:null }}" placeholder="Enter Department Description">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Status</label>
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
                                            <a href="{{ route('department.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
            </div>
            <div class="box-body hope-preset-body">
              <div class="hope-preset-table-wrap">
            	<table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact">
        			<thead>
        			  <tr>
        			  	<th>Campus Name</th>
        			  	<th>Department Code</th>
        				<th>Department Name</th>
        				<th>Department Description</th>
        				<th>Status</th>
        				<th>Action</th>
        			  </tr>
        			</thead>
        			
        		</table>
              </div>
            </div>
		</div>
	</div>
</div>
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
                    "url": "{{ route('datatable.data', ['module' => 'department']) }}",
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

            $('body').on('click','.deleteDepartment',function(event){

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
							url: '{{ route('department.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('department.view') }}';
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
	            filename: 'Campus Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'Campus Information Report'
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
	                url : '{{ route('department.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('department.view') }}';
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
