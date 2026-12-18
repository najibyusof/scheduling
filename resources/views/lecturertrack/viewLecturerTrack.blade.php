
@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Lecturer Track</span>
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
                    	<div class="fa fa-reorder"></div>&nbsp;List of Lecturer Track
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="pull-right">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
	                    <a href="{{ route('lecturertrack.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    	<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        </a>
                        @endif
                	</div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="post" action="{{ route('lecturertrack.view') }}">
                {{csrf_field()}}
                <div class="box-body">
                    <div class="row">
                        <!-- <div class="col-md-3">
                            <label>Faculty</label>
                            <select id="faculty" class="form-control" name="faculty">
                            	@if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                            	<option value="">Select Faculty</option>
                            	@endif
                            	@foreach($faculties as $faculty)
                            	<option value="{{ $faculty->id }}">{{ $faculty->code.' - '.$faculty->name }}</option>
                            	@endforeach
                            </select>
                        </div> -->
                        <div class="col-md-3">
                            <label>Lecturer Track Code</label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ isset($formData)?$formData['code']:null }}" placeholder="Enter Lecturer Track Code">
                        </div>
                        <div class="col-md-3">
                            <label>Lecturer Track Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Lecturer Track Name">
                        </div>
                        <div class="col-md-3">
                            <label>Lecturer Track Grade</label>
                            <select class="form-control" id="grade" name="grade">
                                <option value="">Select Grade</option>
                                @foreach($grades as $grade)
                                @if($grade)
                                    <option value="{{ $grade }}">{{ $grade }}</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-3 form-group">
                            <label>Hour/Day</label><span class="text-red">*</span>
                            <select id="hourperday" name="hourperday" class="form-control">
                                <option value="">Select Hour per Day</option>
                                @for ($i=0;$i<=24;$i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-sm-3 form-group">
                            <label>Hour/Week</label><span class="text-red">*</span>
                            <select id="hourperweek" name="hourperweek" class="form-control">
                                <option value="">Select Hour per Week</option>
                                @for ($i=0;$i<=100;$i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('lecturertrack.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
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
            </div>
            @endif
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

            $('.goSearch').click(function(){
				$('#searchBox').show();
				table.draw();
			});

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
					"url": "{{ route('lecturertrack.listLecturerTrack') }}",
					"data": function ( d ) {
                        // var faculty = $("#faculty").val();
                        var name = $("#name").val();
						var code = $("#code").val();
						var grade = $("#grade").val();
						var hourperday = $("#hourperday").val();
						var hourperweek = $("#hourperweek").val();

                        // d.faculty = faculty;
                        d.name = name;
						d.code = code;
						d.grade = grade;
						d.hourperday = hourperday;
						d.hourperweek = hourperweek;
					},
					"dataSrc": "data",
					"complete": function(xhr, responseText){
						console.log(xhr);
					}
				},
				"columns": [

                    // {
                    //     "data": "lecturer_track_faculty_id",
                    //     "title":"Faculty",
                    //     "render": function ( data, type, row, meta ) {
                    //         if(row["faculty"]) {
                    //             return row["faculty"]["code"] + ' - ' + row["faculty"]["name"];
                    //         } else {
                    //             return 'N/A';
                    //         }
                    //     }
                    // },
                    {   "data": "lecturer_track_code", "title":"Lecturer Track Code" },
                    {   "data": "lecturer_track_name", "title":"Lecturer Track Name" },
                    {   "data": "lecturer_track_grade", "title":"Lecturer Track Grade" },
					{   "data": "hour_per_day", "title":"Daily Teaching Hour" },
					{   "data": "hour_per_week", "title":"Weekly Teaching Hour" },
					{
						"data": "id",
						"title": "Action",
						"render": function ( data, type, row, meta ) {
							return '@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components)) <button type="button" class="btn btn-default btn-sm editLecturerTrack" data-id="' + row["encrypt_id"] + '"> &nbsp; Edit</button> @endif' + "&nbsp"
							+ '@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))<button type="button" class="btn btn-danger btn-sm deleteLecturerTrack"  data-id="'+ row["encrypt_id"] + '">&nbsp; Delete</button> @endif' + "&nbsp" ;
						}, "width": "100px",
					}
				]
			});

            $('body').on('click','.editLecturerTrack',function (event) {
                var id = $(this).data("id");
                window.location.href = "/admin/lecturertrack/edit/" + id;
            });

			$('body').on('click','.deleteLecturerTrack', function(event){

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
							url: '{{ route('lecturertrack.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('lecturertrack.view') }}';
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
	                url : '{{ route('lecturertrack.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('lecturertrack.view') }}';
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
