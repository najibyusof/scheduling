<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($ssg->id) }}">
    <div class="form-group">
        <label for="">Academic Session</label>
        <select id="academicsession" name="academicsession" class="form-control">
            <option>Select Academic Session</option>
            @foreach ($academicsessions as $academicsession)
                <option value="{{ $academicsession->id }}" {{$ssg->academic_session_id==$academicsession->id? 'selected':''}}>{{ $academicsession->academic_session_name }}</option>
            @endforeach
        </select>
    </div>
	<div class="form-group">
        <label for="">Group Name</label>
        <select id="group" name="group" class="form-control">
            <option>Select Group</option>
            @foreach ($groups as $group)
                <option value="{{ $group->id }}" {{$ssg->group_id==$group->id? 'selected':''}}>{{ $group->group_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="">Group Capacity</label>
        <input type="text" name="capacity" id="capacity" value="{{$ssg->group_capacity}}" class="form-control">
    </div>
    <div class="form-group">
        <label for="">Lecturer</label>
        <select class="form-control" id="lecturer" name="lecturer">
            <option>Select Lecturer</option>
            @foreach($lecturers as $lecturer)
               <option value="{{ $lecturer->id }}" {{$ssg->lecturer_id==$lecturer->id? 'selected':''}}>{{ $lecturer->educator_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="">Teaching & Learning</label>
        <select id="teachinglearning" name="teachinglearning" class="form-control">
            <option>Select Teaching & Learning</option>
            @foreach ($teachings as $teaching)
                <option value="{{ $teaching->id }}" {{$ssg->teaching_learning_id==$teaching->id? 'selected':''}}>{{ $teaching->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="">Frequency</label>
        <select id="frequency" name="frequency" class="form-control">
            <option>Select Frequency</option>
            @for ($a=1;$a<11;$a++)
                <option value="{{ $a }}" {{$ssg->frequency==$a? 'selected':''}}>{{ $a }}</option>
            @endfor
        </select>
    </div>
</form>