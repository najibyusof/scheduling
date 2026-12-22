@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-th-large',
    'title' => 'Room Type',
    'subtitle' => 'Manage room types used to classify spaces.',
    'chips' => ['Space Management' => 'fa fa-building'],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model))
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
                    	<i class="fa fa-list"></i> Room type directory
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="hope-preset-actions">
                		@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
	                    	<a href="{{ route('roomtype.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    		<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
	                    	</a>
	                    @endif
                	</div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="get" action="{{ route('roomtype.view') }}">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Room Type</label>
                            <select class="form-control" id="room_type" name="room_type">
                                <option value="">Select Room Type</option>
                                @foreach($room_types as $room_type)
                                    <option value="{{ $room_type->id }}">{{ $room_type->room_type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('roomtype.view') }}" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="box-body hope-preset-body">
              <div class="hope-preset-table-wrap">
            	<table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact">
                    <thead>
                        <tr>
                            <th>Room Type Name</th>
                            @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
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
                    "url": "{{ route('datatable.data', ['module' => 'roomtype']) }}",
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

            $('.goSearch').click(function () {
                table.draw();
            });

            $('#search-form').on('submit', function (event) {
                event.preventDefault();
                table.draw();
            });

			$('body').on('click','.deleteRoomType',function(event){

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
							url: '{{ route('roomtype.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('roomtype.view') }}';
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
	            filename: 'Room Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'Room Information Report'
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
                $(this).attr('disabled','disabled');
				var dataFrm = new FormData();
				dataFrm.append('id',id);
				dataFrm.append('status',status);
				dataFrm.append('_token',token);

				$.ajax({
	                type : 'POST',
	                url : '{{ route('roomtype.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('roomtype.view') }}';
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
