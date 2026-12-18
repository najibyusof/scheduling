<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($lecturerconfigs->lecturer_id) }}">
        <div class="col-sm-6 form-group">
            <label for="">Subject</label><span class="text-red">*</span><br>
            <select class="form-control selecttwo" id="subject" name="subject" style="width:100%">                
                <option>Select Subject</option>
                @foreach($subjects as $subject)
                <option value="{{$subject->id}}">{{$subject->subject_code}} - {{$subject->subject_name}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 form-group">
            <label for="">Class Activity</label><span class="text-red">*</span>
            <select class="form-control" id="classactivity" name="classactivity">
                <option>Select Class Activity</option>
                @foreach ($activities as $activity)
                <option value="{{$activity->id}}">{{$activity->name}}</option>
                @endforeach
            </select>
        </div>
    </form>
</div>