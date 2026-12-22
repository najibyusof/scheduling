@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-door-open',
    'title' => 'Room',
    'subtitle' => 'Manage rooms, availability and suitability.',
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
                    	<i class="fa fa-list"></i> Room directory
                    </h3>
                </div>
                <div class="col-md-6">
                	<div id="button" class="hope-preset-actions">
                		@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
	                    	<a href="{{ route('room.create') }}" class="btn btn-primary pull-right btn-edt-add">
	                    		<span><i class="fa fa-plus" style="margin-right: 5px;"></i>Add</span>
	                    	</a>
	                    @endif
                	</div>
                </div>
            </div>
            <form id="search-form" name="search-form" method="post" action="{{ route('room.view') }}">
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
                            <label>Building</label>
                            @if(auth()->user()->rolesession->id == 1)
                            <select class="form-control changeBuilding" id="building" name="building">
                                <option value="">Select Building</option>
                            </select>
                            @else
                            <select class="form-control changeBuilding" id="building" name="building">
                                <option value="">Select Building</option>
                                @foreach($buildings as $building)
                                    <option value="{{ $building->id }}">{{ $building->code }} - {{ $building->name }}</option>
                                @endforeach
                            </select>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <label>Level</label>
                            <select class="form-control" id="level" name="level">
                                <option value="">Select Level</option>
                                <!-- @foreach($levels as $level)
                                    <option value="{{ $level->id }}">{{ $level->code }} - {{ $level->name }}</option>
                                @endforeach -->
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Room Code</label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ isset($formData)?$formData['code']:null }}" placeholder="Enter Room Code">
                        </div>
                        <div class="col-md-3">
                            <label>Room Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ isset($formData)?$formData['name']:null }}" placeholder="Enter Room Name">
                        </div>
                        <div class="col-md-3">
                            <label>Room Type</label>
                            <select class="form-control" id="room_type" name="room_type">
                                <option value="">Select Room Type</option>
                                @foreach($room_types as $room_type)
                                    <option value="{{ $room_type->id }}">{{ $room_type->room_type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Room Status</label>
                            <select class="form-control" name="status" id="status">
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
                                <button class="btn btn-primary goSearch" type="button"><span><i class="fa fa-search"></i>&nbsp;&nbsp;Search</span></button>
                                <a href="{{ route('room.view') }}" type="button" role="button" class="btn btn-default"><span><i class="fa fa-repeat"></i>&nbsp;&nbsp;Reset</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            @if(isset($formData))
            <div id="searchBox" class="box-body hope-preset-body collapse in">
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
@endif
@endsection
@section('scripts')

	<!-- SlimScroll -->
    <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
    <!-- FastClick -->
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

    <script type="text/javascript">
        var level = {!! json_encode($levels->toArray(), JSON_HEX_TAG) !!};
        var building = {!! json_encode($buildings->toArray(), JSON_HEX_TAG) !!};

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
					"url": "{{ route('room.listRoom') }}",
					"data": function ( d ) {
                        var campus = $("#campus").val();
                        var faculty = $("#faculty").val();
                        var building = $("#building").val();
                        var level = $("#level").val();
                        var name = $("#name").val();
						                        var code = $("#code").val();
                        var status = $("#status").val();
                        var room_type = $("#room_type").val();

                        d.campus = campus;
                        d.faculty = faculty;
                        d.building = building;
                        d.level = level;
                        d.name = name;
                        d.code = code;
						d.status = status;
                        d.room_type = room_type;

					},
					"dataSrc": "data",
					"complete": function(xhr, responseText){
						console.log(xhr);
					}
				},
				"columns": [

                    {
                        "data": "building_id",
                        "title":"Campus",
                        "render": function ( data, type, row, meta ){
                            if (row['building'] && row['building']['campus']) {
                                return row['building']['campus']['code'] + ' - ' + row['building']['campus']['name'];
                            }
                            return '-';
                        }
                    },
                    {
                        "data": "faculty_id",
                        "title":"Department",
                        "render": function ( data, type, row, meta ){
                            if(row['zone']){
                                return row['zone']['code'] + ' - ' + row['zone']['name'];
                            }else{
                                if(row['building']['zone']){
                                    return row['building']['zone']['code'] + ' - ' + row['building']['zone']['name'];
                                } else {
                                    return 'N/A';
                                }
                            }
                        }
                    },
                    {
                        "data": "building_id",
                        "title":"Building",
                        "render": function ( data, type, row, meta ){
                            return row['building']['name'];
                        },
                        "defaultContent":"-"
                    },
                    {
                        "data": "level_id",
                        "title":"Level",
                        "render": function ( data, type, row, meta ){
                            return row['level']['name'];
                        },
                        "defaultContent":"-"
                    },
                    {
                        "data": "room.id",
                        "title":"Room Code",
                        "render": function ( data, type, row, meta ){
                            return row['code'];
                        },
                        "defaultContent":"-"
                    },
                    {
                        "data": "room.id",
                        "title":"Room Name",
                        "render": function ( data, type, row, meta ){
                            return row['name'];
                        },
                        "defaultContent":"-"
                    },
                    {
                        "data": "room_type_id",
                        "title":"Room Type",
                        "render": function ( data, type, row, meta ){
                            return (row['room_type'] && row['room_type']['room_type_name']) ? row['room_type']['room_type_name'] : '-';
                        }
                    },
                    {
						"data": "isActive", "title":"Status",
						"render": function ( data, type, row, meta ) {
                            console.log(data);
                            if (data=='N'){
                                var status='';
                            }else{
                                var status = 'checked';
                            }
                            return '<label class="hope-status-switch"><input type="checkbox" class="active-status" id="availability" data-key="' + row["encrypt_id"] + '" name="availability" ' + status + '><span>' + (data == 'N' ? 'Inactive' : 'Active') + '</span></label>';
						}
					},
					{
						"data": "room.id",
						"title": "Action",
						"render": function ( data, type, row, meta ) {
                            return '@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model)) <button type="button" class="btn btn-default btn-sm editRoom" data-id="' + row["encrypt_id"] + '"> &nbsp; Edit</button> @endif' + "&nbsp"
							+ '<button type="button" class="btn btn-info btn-sm roomCalendarBtn" data-id="' + row["encrypt_id"] + '"><i class="fa fa-calendar"></i> Calendar</button>' + "&nbsp"
							+ '@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model))<button type="button" class="btn btn-danger btn-sm deleteRoom"  data-id="' + row["encrypt_id"] + '">&nbsp; Delete</button> @endif' + "&nbsp" ;
						}, "width": "240px",
					}
				]
			});

            $('body').on('click','.editRoom',function (event) {
                var id = $(this).data("id");
                window.location.href = "/admin/room/edit/" + id;
            });

            $('body').on('click','.roomCalendarBtn',function (event) {
                var id = $(this).data("id");
                window.location.href = "/admin/room/calendar/" + id;
            });

            $('body').on('change','.changeCampus',function (event) {
                var campus_id = $(this).val();
                console.log(campus_id);
                var buildinglist = "<option value=''>Select Building</option>";
                for (var i=0; i<building.length; i++){
                    if (eval(campus_id)===eval(building[i].campus_id)){
                        console.log(building[i].campus_id);
                        buildinglist += "<option value='" + building[i].id + "'>" + building[i].code + " - " + building[i].name + "</option>";
                    }
                }
                $("#building").html(buildinglist);
            });

            $('body').on('change','.changeBuilding',function (event) {
                var building_id = $(this).val();
                var levellist = "<option value=''>Select Level</option>";
                for (var i=0; i<level.length; i++){
                    if (eval(building_id)===eval(level[i].building_id)){
                        levellist += "<option value='" + level[i].id + "'>" + level[i].code + " - " + level[i].name + "</option>";
                    }
                }
                $("#level").html(levellist);
            });

			$('body').on('click','.deleteRoom',function(event){

				event.preventDefault();

				var id = $(this).data("id");
                console.log(id);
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
							url: '{{ route('room.delete') }}',
							data: {
								"id": id,
							},
							dataType:'JSON',
							type:'POST',
							success: function(response) {
								window.location.href = '{{ route('room.view') }}';
							},
							error: function(response) {
								toastr.error('Data not deleted. Room might be used for timetable.', 'Error!');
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

	        $('body').on('click','#availability',function () {
				var availability = "";
				if (this.checked) {
					availability = "Y";
				} else {
					availability = "N";
				}

				var token = '{{ csrf_token() }}';
				var id = $(this).data('key');
                $(this).attr('disabled','disabled');
				var dataFrm = new FormData();
				dataFrm.append('id',id);
				dataFrm.append('availability',availability);
				dataFrm.append('_token',token);

				$.ajax({
	                type : 'POST',
	                url : '{{ route('room.updatestatus') }}',
	                processData : false ,
	                contentType : false ,
	                data : dataFrm,
	                success : function(data){
	                    window.location.href = '{{ route('room.view') }}';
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
