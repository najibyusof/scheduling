@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Users</span>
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
                    	<div class="fa fa-reorder"></div>&nbsp;List of Users
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="pull-right">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
	                    <a href="{{ route('createuser') }}" class="btn btn-primary pull-right btn-edt-add">
	                    	<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
						</a>
						<a href="#" onclick="syncData()" class="btn btn-primary pull-right btn-sync" style="margin-right:3px">
	                    	<span><i class="fa fa-download" style="margin-right: 5px;"></i>Synchronize Data</span>
                        </a>
                        @endif
<!--                         <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse"
                            data-target="#searchBox" style="height: 32px; padding: 5px 12px; font-size: 14px; border-radius: 1px"><span><i class="fa fa-search"></i> Search</span></button> -->
                	</div>
				</div>
				<div class="col-xs-12 text-center" style="margin-top:3px; margin-bottom:3px; display:none" id="divSync">
					<button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting" style= "font-size: 150%; color: white; background-color: green">
						<i class="fa fa-spin fa-refresh" style="margin-right: 5px"></i>&nbsp; Synchronization process in progress, please wait  ...
					</button>
				</div>
                        <form id="search-form" name="search-form" method="post" action="{{ route('viewuser') }}">
                            {{csrf_field()}}
                            <div class="box-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" id="fullname" name="fullname"
                                            placeholder="Enter Full Name">
                                    </div>
                                    <div class="col-md-3">
                                        <label>Staff ID</label>
                                        <input type="text" class="form-control" id="staffid" name="staffid"
                                            placeholder="Enter Staff ID">
                                    </div>
                                    <div class="col-md-3">
                                    	<label>Campus</label>
                                    	<select id="campus" class="form-control" id="campus" name="campus">
                                            @if(auth()->user()->rolesession->id == 1)
                                            <option value="">Select Campus</option>
                                            @endif
                                            @foreach($campuses as $campus)
                                                <option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name}}</option>
                                            @endforeach
                                    	</select>
                                	</div>
                                    <div class="col-md-3">
                                    	<label>Faculty</label>
                                    	<select id="department" class="form-control" name="department">
                                            @if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                            <option value="">Select Faculty</option>
                                            @endif
                                    		@foreach($departments as $department)
                                        		<option value="{{ $department->id }}">{{ $department->code }} - {{ $department->name}}</option>
                                    		@endforeach
                                    	</select>
                                	</div>
                                	<div class="col-md-3"><br>
                                    	<label>Role</label>
                                    	<select id="role" class="form-control" id="role" name="role">
                                    		<option value="">Select Role</option>
                                    		@foreach($role as $role)
                                        		<option value="{{ $role->id }}">{{ $role->name}}</option>
                                    		@endforeach
                                    	</select>
                                	</div>
                                	<div class="col-md-3"><br>
                                        <label>Grade</label>
                                        <input type="text" class="form-control" id="grade" name="grade"
                                            placeholder="Enter Grade">
                                    </div>
                                    <div class="col-md-3"><br>
                                        <label>Users Status</label>
                                        <select class="form-control" name="status" id="status">
                                            <option value="" selected>Select Status</option>
                                            <option value="Y">Active</option>
                                            <option value="N">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="pull-right">
                                            <button class="btn btn-primary goSearch" type="button"><span><i
                                                        class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                            <a href="{{ route('viewuser') }}" type="button"
                                                role="button" class="btn btn-default"><span><i
                                                        class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        @if(isset($formData))
                        <div id="searchBox" class="box-body collapse in">
                    	@else
                    	<div id="searchBox" class="box-body collapse">
                    		<table id="result" class="table table-striped" width="99%"></table>
                        @endif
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
						url: '{{ route('syncuser') }}',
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
				"serverMethod": "post",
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
				"ajax": {
					"url": "{{ route('user.listuser') }}",
					"data": function ( d ) {
						var fullname = $("#fullname").val();
						var staffid = $("#staffid").val();
						var campus = $("#campus").val();
						var grade = $("#grade").val();
						var status = $("#status").val();
						var role = $("#role").val();
						var faculty = $("#department").val();

						d.src = "datatable" ;
						d.searchbyfullname = fullname;
						d.searchbystaffid = staffid;
						d.searchbycampus = campus;
						d.searchbygrade = grade;
						d.searchbystatus = status;
						d.searchbyrole = role;
						d.searchbyfaculty = faculty;
					},
					"dataSrc": "data"
				},
				"columns": [
					{   "data": "name", "title":"Full Name" },
					{   "data": "username", "title":"Staff ID" , "width": "100%" },
					{   "data": "shortname", "title":"Short Name" , "width": "100%" },
					{   "data": "grade", "title":"Grade" , "width": "100%" },
                    @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
					{   "data": "isActive", "title":"User Status", "width": "100%",
						"render":  function ( data, type, row, meta ) {
                                var status = 'checked';
                                if (data=='N'){
                                    status='';
                                }
                                return '<input type="checkbox" id="active_status" data-key="' + row["users_id"] + '" name="active_status" style="cursor:pointer" ' + status + '> Active';
						}
					},
                    @endif
					{
						"data": "id", "title": "Action",
						"render": function ( data, type, row, meta ) {
							    return '<div class="row"><div class="col-md-12">@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components)) <button type="button" class="btn btn-default btn-sm editUser" data-id="' + row["encrypt_id"] + '">&nbsp; Edit</button> @endif' + "&nbsp" +
							    '@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components)) <button type="button" class="btn btn-danger btn-sm deleteUser"  data-id="'+ row["encrypt_id"] + '">&nbsp; Delete</button> @endif' + "&nbsp" +
                                '@if(auth()->user()->rolesession->hasPermissionTo('view-impersonate')) <button type="button" class="btn btn-primary btn-sm impersonateUser"  data-id="'+ row["encrypt_id"] + '">&nbsp; Impersonate</button> @endif' + "</div></div>";
                        }, "width": "200px",
					}
				]
			});

			$('.goSearch').click(function(){
				$('#searchBox').show();
				table.draw();
			});

			$('body').on('click','.editUser',function (event) {
				var id = $(this).data("id");
				window.location.href = "/admin/users/edit/" + id;
			});

            $('body').on('click','.impersonateUser',function (event) {
				var id = $(this).data("id");
				window.location.href = "/admin/impersonate/" + id;
			});

            $('body').on('click','.deleteUser',function (event) {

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
							url: '{{ route('deleteuser') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('viewuser') }}';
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
	            filename: 'User Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'User Information Report'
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
	                url : '{{ route('updatestatususer') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    toastr.success('Successfully update user status','Success');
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
