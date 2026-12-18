<form id="sessionForm">
	<input type="hidden" name="subjectid" value="{{ encrypt($subjects->id) }}">
	<div class="form-group">
        <label for="">Academic Session</label>
        <select id="academicsession" name="academicsession" class="form-control">
            <option>Select Academic Session</option>
            @foreach ($academicsessions as $academicsession)
                <option value="{{ $academicsession->id }}">{{ $academicsession->academic_session_name }}</option>
            @endforeach
        </select>
    </div>
</form>