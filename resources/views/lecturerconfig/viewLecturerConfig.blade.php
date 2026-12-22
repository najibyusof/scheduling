@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-sliders',
    'title' => 'Lecturer Configuration',
    'subtitle' => 'Manage lecturer teaching limits, rooms, subjects and block slots.',
    'chips' => ['Timetable Management' => 'fa fa-calendar-o'],
])
@endsection
@section('customCssImport')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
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
              <i class="fa fa-list"></i> Lecturer configuration directory
            </h3>
        </div>
        <div class="col-md-6">
          <div id="button" class="hope-preset-actions">
            @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
              <a href="{{ route('lecturerconfig.create') }}" class="btn btn-primary pull-right btn-edt-add">
                <span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
              </a>
            @endif
<!--             <button id="act" class="btn btn-default pull-right margin-r-5" data-toggle="collapse" data-target="#searchBox" style="height: 32px; padding: 5px 12px; font-size: 14px; border-radius: 1px"><span><i class="fa fa-search"></i>  Search</span></button> -->
          </div>
        </div>

                <form id="search-form" name="search-form" method="post" action="{{ route('lecturerconfig.view') }}">
                    {{csrf_field()}}
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Lecturer Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Lecturer Name">
                            </div>
                            <div class="col-md-3">
                                <label>Lecturer ID</label>
                                <input type="text" class="form-control" id="id" name="id" value="{{ isset($formData)?$formData['id']:null }}" placeholder="Enter Lecturer ID">
                            </div>
                            <div class="col-md-3">
                                <label>Campus</label>
                                <select class="form-control campus" id="campus" name="campus">
                                	@if(auth()->user()->rolesession->id == 1)
                                    <option value="">Select Campus</option>
                                    @endif
                                	@foreach($campus as $campus)
                                		<option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name }}</option>
                                	@endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Faculty</label>
                                <select class="form-control faculty" id="faculty" name="faculty">
                                	@if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                	<option value="">Select Faculty</option>
                                	@endif
                                	@foreach($faculty as $faculty)
                                		<option value="{{ $faculty->id }}">{{ $faculty->code }} - {{ $faculty->name }}</option>
                                	@endforeach
                                </select>
                            </div>
                            <div class="col-md-3"><br>
                                <label>Daily Teaching Hour</label>
                                <input type="text" class="form-control" id="dailyhour" name="dailyhour" value="{{ isset($formData)?$formData['dailyhour']:null }}" placeholder="Enter Daily Teaching Hour">
                            </div>
                            <div class="col-md-3"><br>
                                <label>Weekly Teaching Hour</label>
                                <input type="text" class="form-control" id="weeklyhour" name="weeklyhour" value="{{ isset($formData)?$formData['weeklyhour']:null }}" placeholder="Enter Weekly Teaching Hour">
                            </div>
                            <div class="col-md-3"><br>
                                <label>Back To Back</label>
                                <select class="form-control" name="status" id="status">
                                    <option value="" selected>Select Back To Back</option>
                                    @if(isset($formData))
                                    <option value="Y" {{ $formData['status']=="Y"?"selected":"" }}>YES</option>
                                    <option value="N" {{ $formData['status']=="N"?"selected":"" }}>NO</option>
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
                                    <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                    <a href="{{ route('lecturerconfig.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                @if(isset($formData))
                <div id="searchBox" class="box-body collapse in">
            	@else
            	<div id="searchBox" class="box-body hope-preset-body collapse">
            	  <div class="hope-preset-table-wrap">
            		<table id="result" class="table table-striped table-hover hope-preset-table hope-preset-table-compact" width="99%"></table>
            	  </div>
            	</div>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
    <!-- FastClick -->
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

	<script type="text/javascript">
		$(document).ready(function() {
			 if ($("#hidStatus").val()!="-"){
				toastr.success($("#hidStatus").val(), 'Success!');
				$("#hidStatus").val("-");
			}

			$('.goSearch').click(function(){
				$('#searchBox').show();
				table.draw();
			});

			$('.select2').select2();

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
					"url": "{{ route('lecturerconfig.listLecturerConfig') }}",
					"data": function ( d ) {
						var name = $("#name").val();
						var id = $("#id").val();
						var faculty = $("#faculty").val();
						var campus = $("#campus").val();
						var dailyhour = $("#dailyhour").val();
						var weeklyhour = $("#weeklyhour").val();
						var status = $("#status").val();

						d.name = name;
						d.id = id;
						d.faculty = faculty;
						d.campus = campus;
						d.dailyhour = dailyhour;
						d.weeklyhour = weeklyhour;
						d.status = status;
					},
					"dataSrc": "data",
					"complete": function(xhr, responseText){
						console.log(xhr);
					}
				},
				"columns": [
					{
						"data": "name", "title":"Lecturer Name",
						"render": function ( data, type, row, meta ) {
							return row["name"] + " (" + row["username"] + ")";
						}
					},
					{   "data": "max_hour_day", "title":"Daily Teaching Hour" },
					{   "data": "max_hour_week", "title":"Weekly Teaching Hour" },
					{
						"data": "backtoback", "title":"Back to Back",
						"render": function ( data, type, row, meta ) {
							if (data=="Y"){
								return "YES";
							} else {
								return "NO";
							}
						}
					},
					{
						"data": "lecturer_configs_id",
						"title": "Action",
						"render": function ( data, type, row, meta ) {
							return '@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components)) <button type="button" class="btn btn-default btn-sm editLecturerConfig" data-id="' + row["encrypt_id"] + '">&nbsp; Edit</button> @endif' + "&nbsp" +
							'@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))<button type="button" class="btn btn-danger btn-sm deleteLecturerConfig"  data-id="'+ row["encrypt_id"] + '">&nbsp; Delete</button> @endif' + "&nbsp" ;
						}, "width": "100px",
					}
				]
			});

			$('body').on('click','.editLecturerConfig',function (event) {
				var id = $(this).data("id");
				window.location.href = "/admin/lecturerconfig/edit/" + id;
			});

        	$('body').on('click', '.deleteLecturerConfig', function(event){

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
							url: '{{ route('lecturerconfig.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('lecturerconfig.view') }}';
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
	            filename: 'Lecturer Config Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'Lecturer Config Information Report'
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
	                url : '{{ route('lecturerconfig.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('lecturerconfig.view') }}';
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
