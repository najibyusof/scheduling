
<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($subjects->id) }}">
	<div class="col-sm-12 form-group">
        <label for="">Lecturer</label>
        <!-- <select class="form-control selecttwo" id="lecturer" name="lecturer" required="required" style="width: 100%">
            <option selected value="">Select Lecturer</option>
            @foreach($lecturers as $lecturer)
        	   <option value="{{ $lecturer->users_id }}">{{ $lecturer->name }} - ({{$lecturer->username}})</option>
            @endforeach
        </select> -->
		<div class="box box-primary">
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <div class="row">
                            <div class="col-sm-6 form-group">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <input type="text" id="lecturerFrom" class="form-control" style="margin-bottom: 5px;" placeholder="Search Lecturer To Be Selected">
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="button" class="btn btn-primary btn-lg fa fa-angle-right col-sm-6 addtolecturer">
                                            <font style="font-family: arial"> &nbsp;</font>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-lg fa fa-angle-double-right col-sm-6 addalltolecturer">
                                            <font style="font-family: arial">&nbsp;</font>
                                        </button>
                                    </div>
                                    <div class="col-sm-12">
                                        <select id="cmbLecturer1" class="form-control" style="height:200px" multiple="multiple">
                                            @foreach ($lecturers as $lecturer)
                                                <option value="{{ $lecturer->users_id }}">
                                                    {{ $lecturer->name }} - ({{$lecturer->username}})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 form-group">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <input type="text" id="lecturerTo" class="form-control" style="margin-bottom: 5px;" placeholder="Search Lecturer To Be Removed">
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="button" class="btn btn-primary btn-lg fa fa-angle-double-left col-sm-6 removeallfromlecturer">
                                            <font style="font-family: arial"> &nbsp;</font>
                                        </button>
                                        <button type="button" class="btn btn-primary btn-lg fa fa-angle-left col-sm-6 removefromlecturer">
                                            <font style="font-family: arial">&nbsp;</font>
                                        </button>
                                    </div>
                                    <div class="col-sm-12">
                                        <select id="cmbLecturer2" class="form-control" style="height:200px" multiple="multiple" required>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-12 form-group">
		<label for="">Class Activity</label><br>
		<div class="box box-primary">
			<div class="col-sm-6 form-group">
				<ul>
					@php $i = 0; @endphp
					@foreach($activities as $activity)
					<li>
						<label class="checkbox-inline">
							<input type="checkbox" class="activitiy" name="activity[]" value="{{$activity->id}}"> {{$activity->name}}
						</label>
					</li>
					@php $i++; @endphp
					@php if ($i==4 || $i==8 || $i==12)
					echo '</ul></div><div class="col-sm-6 form-group"><ul>'
					@endphp
					@endforeach
				</ul>
			</div>
		</div>
        <!-- <select class="form-control" id="activity" name="activity">
            <option>Select Class Activity</option>
            @foreach($activities as $activity)
                <option value="{{ $activity->id }}">{{ $activity->name }}</option>
            @endforeach
        </select> -->

    </div>
</form>

<script type="text/javascript">
var lecturers = {!! json_encode($lecturers->toArray(), JSON_HEX_TAG) !!};

$(document).on('keyup','#lecturerFrom', function(){
	var ddLecturer='';
	$("#cmbLecturer1").html('');
	for (var i=0; i<lecturers.length; i++){
		if (lecturers[i].name.search($(this).val())!=-1 || lecturers[i].username.search($(this).val())!=-1){
			console.log(i+' '+lecturers[i].name);
			ddLecturer = "<option value='" + lecturers[i].users_id + "'>" + lecturers[i].name + " - " + lecturers[i].username + "</option>";
			console.log('DDPROGRAM '+ddLecturer);
			$("#cmbLecturer1").append(ddLecturer);
		}
	}
});

$(document).on('keyup','#lecturerTo', function(){
	var ddLecturer='';
	$("#cmbLecturer2").html('');
	for (var i=0; i<lecturers.length; i++){
		if (lecturers[i].name.search($(this).val())!=-1 || lecturers[i].username.search($(this).val())!=-1){
			console.log(i+' '+lecturers[i].name);
			ddLecturer = "<option value='" + lecturers[i].users_id + "'>" + lecturers[i].name + " - " + lecturers[i].username + "</option>";
			console.log('DDPROGRAM '+ddLecturer);
			$("#cmbLecturer2").append(ddLecturer);
		}
	}
});

$(document).on('click','.addtolecturer', function(){
	var objhtml = "";
	$("#cmbLecturer1").children("option:selected").each(function(){
		var $this = $(this);
		objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
		this.remove();
	});

	$("#cmbLecturer2").append(objhtml);

});

$(document).on('click','.addalltolecturer', function(){
	var objhtml = "";
	$("#cmbLecturer1").children("option").each(function(){
		var $this = $(this);
		objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
		this.remove();
	});

	$("#cmbLecturer2").append(objhtml);
});

$(document).on('click','.removefromlecturer', function(){
	var objhtml = "";
	$("#cmbLecturer2").children("option:selected").each(function(){
		var $this = $(this);
		objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
		this.remove();
	});

	$("#cmbLecturer1").append(objhtml);
});

$(document).on('click','.removeallfromlecturer', function(){
	var objhtml = "";
	$("#cmbLecturer2").children("option").each(function(){
		var $this = $(this);
		objhtml = objhtml + "<option value='" + $this.val() + "'>" + $this.text() + "</option>";
		this.remove();
	});

	$("#cmbLecturer1").append(objhtml);
});

</script>
