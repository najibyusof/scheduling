@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-sitemap"></i> Program</span></h1>
    <p class="hope-page-subtitle">Maintain programs offered by each faculty and control which programs are active.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-sitemap"></i>Pre-settings</span>
        <span><i class="fa fa-university"></i>Faculty programs</span>
        <span><i class="fa fa-check-circle"></i>Status control</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="hope-preset-page">
<div class="row">
	@if( session('successStatus') )
		<input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
		{{ session()->forget('successStatus') }}
	@else
		<input type="hidden" id="hidStatus" value="-">
	@endif
	<div class="col-md-12">
		<div class="box hope-preset-card">
			<div class="box-header row hope-card-head">
                <div class="col-md-6">
                    <h3 class="box-title">
                    	<i class="fa fa-list"></i> Program directory
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="hope-preset-actions">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
                        <!-- <a href="{{ route('program.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    	<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a> -->
                        @if(integrationEnabled('integration_data_sync_enabled'))
                        <a href="#" onclick="syncData()" class="btn btn-primary pull-right btn-sync" style="margin-right:3px">
	                    	<span><i class="fa fa-download" style="margin-right: 5px;"></i>Synchronize Data</span>
                        </a>
                        @endif
                        @endif
                        <button type="button" class="btn btn-default" data-toggle="collapse" data-target="#presetFilters" aria-controls="presetFilters" aria-expanded="false"><i class="fa fa-sliders"></i> Filters</button>
                	</div>
                </div>
            </div>
            <div class="col-xs-12 text-center" style="margin-top:3px; margin-bottom:3px; display:none" id="divSync">
                <button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting" style= "font-size: 150%; color: white; background-color: green">
                    <i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Synchronization process in progress, please wait  ...
                </button>
            </div>
                <div id="presetFilters" class="hope-preset-filters collapse">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Faculty</label>
                            <select id="faculty" class="form-control" name="faculty">
                                @if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                <option value="">Select Faculty</option>
                                @endif
                                @foreach($facultys as $faculty)
                                <option value="{{ $faculty->id }}">{{ $faculty->code.' - '.$faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Program Code</label>
                            <input type="text" class="form-control" id="code" name="code" placeholder="Enter Program Code">
                        </div>
                        <div class="col-md-3">
                            <label>Program Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Program Name">
                        </div>
                        <div class="col-md-3">
                            <label>Program Description</label>
                            <input type="text" class="form-control" id="desc" name="desc" placeholder="Enter Program Description">
                        </div>
                        <div class="col-md-3">
                            <label>Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="" selected>Select Status</option>
                                <option value="Y">Active</option>
                                <option value="N">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="hope-preset-filter-actions">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('program.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="searchBox" class="box-body hope-preset-body">
                        <div class="hope-preset-table-wrap">
                            <table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact"></table>
                        </div>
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
        $("#divSync").hide();
        function syncData(){
			swal({
				title: 'Are you sure?',
				text: "You won't be able to revert this!",
				type: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Yes, synchronize it!'
			}).then((result) => {
				if (result.value == true) {
					$("#divSync").show();
					$.ajax({
						url: '{{ route('program.sync') }}',
						dataType:'JSON',
						type:'POST',
						success: function(response) {
							if (response.success){
								if (response.datacount>0){
									toastr.success(response.message,"Success!"); 
								} else {
									toastr.info(response.message,"Info!"); 
								}									
							} else {
								toastr.error(response.message,"Error!"); 
							}
							$("#divSync").hide();
						},
						error: function(response) {
							console.log(response);
							toastr.error('Error while synchronizing data!.', 'Error!');
							$("#divSync").hide();
						}
					});
				}
			});			
        }
        
		$(document).ready(function() {

			if ($("#hidStatus").val()!="-"){
				toastr.success($("#hidStatus").val(), 'Success!');
				$("#hidStatus").val("-");
			}

			var table = $('#result').DataTable({
                "serverSide" : true,
                "processing": true,
                "responsive" : true,
                'ordering' : true,
                "paging":   true,
                "info":   true,
                "searching": true,
                "pageLength": 10,
                "pagingType": "full_numbers",
                "lengthMenu": [ 10, 25, 50, 75, 100 ],
                "serverMethod": "post",
                "ajax": {
                    "url": "{{ route('program.list') }}",
                    "data": function ( d ) {
                        d.src = "datatable" ;
                        d.faculty = $("#faculty").val();
                        d.code = $("#code").val();
                        d.name = $("#name").val();
                        d.description = $("#desc").val();
                        d.status = $("#status").val();
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    {
                        "data": "faculty", "title":"Faculty",
                        "render":  function ( data, type, row, meta ) {
                            return data.code + " - " + data.name;
                        },
                    },
                    {   "data": "program_code", "title":"Program Code" },
                    {   "data": "program_name", "title":"Program Name" },
                    {   "data": "program_description", "title":"Program Description" },
                    {   "data": "isActive", "title":"Status",
                        "render":  function ( data, type, row, meta ) {
                            var status = 'checked';
                            if (data=='N'){
                                status='';
                            }
                            $row = '';
                            if(row["update_permission"] == true)
                                $row += '<label class="hope-status-switch"><input type="checkbox" class="active-status" id="active_status" data-key="' + row["encrypt_id"] + '" ' + status + '><span>' + (data == 'N' ? 'Inactive' : 'Active') + '</span></label>';

                            return $row;
                        }
                    },
                    {
                        "data": "id", "title": "Action", "orderable": false,
                        "render": function ( data, type, row, meta ) {
                            $row = '';
                            if(row["update_permission"] == true || row["delete_permission"] == true)
                                $row += '<div class="hope-row-actions">';
                            if(row["update_permission"] == true)
                                $row += '<button type="button" class="btn btn-default btn-sm editProgram" data-id="' + row["encrypt_id"] + '"><i class="fa fa-pencil"></i> Edit</button>';
                            if(row["delete_permission"] == true)
                                $row += '<button type="button" class="btn btn-danger btn-sm deleteProgram"  data-id="'+ row["encrypt_id"] + '"><i class="fa fa-trash"></i> Delete</button>';
                            if(row["update_permission"] == true || row["delete_permission"] == true)
                                $row += '</div>';
                            return $row;
                        }, "width": "100px",
                    }
                ]
            });

            $('.goSearch').click(function(){
                $('#searchBox').show();
                table.draw();
            });

            $('body').on('click','.editProgram',function (event) {
                var id = $(this).data("id");
                window.location.href = "/admin/program/edit/" + id;
            });

			$('body').on('click','.deleteProgram', function(event){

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
							url: '{{ route('program.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('program.view') }}';
							},
							error: function(jqXhr, json, errorThrown) {
								var errors = jqXhr.responseJSON;
								toastr.error((errors && errors.message) ? errors.message : 'Data not deleted.', 'Failure!');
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
                    filename: 'Program Information',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title : 'Program Information Report'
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
	                url : '{{ route('program.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('program.view') }}';
	                },
	                error: function(jqXhr, json, errorThrown)
	                {
	                    var errors = jqXhr.responseJSON;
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
