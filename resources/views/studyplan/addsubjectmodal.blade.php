<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($studyplans->id) }}">
	<div class="form-group">
        <label for="">Semester</label>
        <select class="form-control" id="semester" name="semester">
            <option>Select Semester</option>
            @foreach($semesters as $semester)
        	<option value="{{ $semester->id }}">{{ $semester->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="">Subject</label>
        <select class="form-control" id="subject" name="subject">
            <option>Select Subject</option>
            @foreach($subjects as $subject)
            <option value="{{ $subject->id }}">{{ $subject->subject_code }} - {{ $subject->subject_name }}</option>
            @endforeach
        </select>
    </div>
</form>