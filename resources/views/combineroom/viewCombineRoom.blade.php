@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-object-group',
    'title' => 'Combine Room',
    'subtitle' => 'Manage combined rooms and their date range.',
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
                        <i class="fa fa-list"></i> Combine room directory
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="hope-preset-actions">
                        @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
                        	<a href="{{ route('combineroom.create') }}" class="btn btn-primary pull-right btn-edt-add">
                            	<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
                        	</a>
                        @endif
                    </div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="post" action="{{ route('combineroom.view') }}">
                {{csrf_field()}}
                <div class="box-body">
                    <div class="row">
						<div class="col-md-3">
                            <label>Campus</label>
                            @if(auth()->user()->rolesession->id == 1 || auth()->user()->rolesession->id == 2)
                            <select class="form-control changeCampus" id="campus" name="campus">
                                <option value="">Select Campus</option>
                            @else
                            <select class="form-control" id="campus" name="campus">
                            @endif
                            @foreach($campuses as $campus)
                                <option value="{{ $campus->id }}">{{ $campus->code }} - {{ $campus->name }}</option>
                            @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Department</label>
                            <select class="form-control" id="faculty" name="faculty">
                                @if(!$userrole->department_id)
                                    <option value="">Select Department</option>
                                @endif
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->id }}">{{ $faculty->code }} - {{ $faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Combine Room Code</label>
                            <input id="code" type="text" class="form-control" name="code" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Combine Room Code">
                        </div>
                        <div class="col-md-3">
                            <label>Combine Room Name</label>
                            <input id="name" type="text" class="form-control" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Combine Room Name">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-right">
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('combineroom.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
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

            <!-- <div class="box-body">
            	<table id="result" class="table table-striped">
        			<thead>
        			  <tr>
        			  	<th>Combine Room Code</th>
        				<th>Combine Room Name</th>
        				<th>Start Date</th>
        				<th>End Date</th>
        				<th>Combined Room</th>
        				<th>Action</th>
        			  </tr>
        			</thead>
        			<tbody>
        			@foreach($combine as $combine)
        				<tr>
        					<td>{{ $combine->combine_room_code }}</td>
	    					<td>{{ $combine->combine_room_name }}</td>
	    					<td>{{ $combine->start_date }}</td>
	    					<td>{{ $combine->end_date }}</td>
	    					<td style="word-break:break-word;">{{ $combine->combine_room_name }}</td>
        					<td>
        						@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
        							<a href="{{ route('combineroom.edit',encrypt($combine->id)) }}" class="btn btn-default btn-fill">
        								<span class="btn-label">
        									<i class="ti-pencil"></i>
        									Edit
        								</span>
        							</a>
        						@endif
        						@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model))
        							<button class="btn btn-danger btn-fill deleteCombine" data-id="{{ encrypt($combine->id) }}" type="button">
        								<span class="btn-label">
        									<i class="ti-trash"></i>
        									Delete
        								</span>
        							</button>
        						@endif
        					</td>

        				</tr>
        			@endforeach
        			</tbody>
        		</table>
            </div> -->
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
        var arrRoom = {!! json_encode($room, JSON_HEX_TAG) !!};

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
					"url": "{{ route('combineroom.listCombineRoom') }}",
					"data": function ( d ) {
						var campus = $("#campus").val();
                        var faculty = $("#faculty").val();
                        var name = $("#name").val();
						var code = $("#code").val();

						d.campus = campus;
						d.faculty = faculty;
                        d.name = name;
                        d.code = code;

					},
					"dataSrc": "data",
					"complete": function(xhr, responseText){
						console.log(xhr);
					}
				},
				"columns": [

                    {   "data": "combine_room_code", "title":"Combine Room Code" },
                    {   "data": "combine_room_name", "title":"Combine Room Name" },
                    {   "data": "start_date", "title":"Start Date" },
                    {   "data": "end_date", "title":"End Date" },
					{
                        "data": "combined_room",
                        "title":"Combined Room",
                        "render": function (data, type, row, meta){
                            op = '';
                            if (data==null){
                                return op;
                            }
                            var arr = data.split(",");

                            op = '<ul style="padding:0px">';
                            for (var x=0;x<arr.length;x++){
                                for (var y=0;y<arrRoom.length;y++){
                                    if (parseInt(arrRoom[y].id)==parseInt(arr[x])){
                                        op += '<li style="white-space: nowrap;">' + arrRoom[y].name + '</li>';
                                    }
                                }
                            }
                            op += '</ul>';
                            return op;
                        }
                    },
					{
						"data": "id",
						"title": "Action",
						"render": function ( data, type, row, meta ) {
                            return '@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model)) <button type="button" class="btn btn-default btn-sm editRoom" data-id="' + row["encrypt_id"] + '"> &nbsp; Edit</button> @endif' + "&nbsp"
							+ '@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model))<button type="button" class="btn btn-danger btn-sm deleteCombine"  data-id="' + row["encrypt_id"] + '">&nbsp; Delete</button> @endif' + "&nbsp" ;
						}, "width": "100px",
					}
				]
			});

            $('body').on('click','.editRoom',function (event) {
                var id = $(this).data("id");
                window.location.href = "/admin/combineroom/edit/" + id;
            });


            $('body').on('click','.deleteCombine',function (event) {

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
							url: '{{ route('combineroom.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('combineroom.view') }}';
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
	            filename: 'Combine Room Information',
	            orientation: 'landscape',
	            pageSize: 'A4',
	            title : 'Combine Room Information Report'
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
	                url : '{{ route('campus.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('combineroom.view') }}';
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
