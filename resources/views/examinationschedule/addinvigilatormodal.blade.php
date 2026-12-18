<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($etc->examination_course_id) }}">
	<div class="col-sm-12 form-group">
		<ul class="col-sm-4">
			@foreach ($lecs as $lec)
				<li><input type="checkbox" id="lstLecturer" name="lstLecturer" value="{{$lec->lecturer_id}}" style="cursor: pointer;">&nbsp;&nbsp;{{$lec->lecturer->educator_name}}</li>
			@endforeach
		</ul>
	</div>
</form>