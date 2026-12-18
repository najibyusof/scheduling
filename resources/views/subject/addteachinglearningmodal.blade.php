<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($subjects->id) }}">
	<div class="form-group">
        <label for="">Teaching & Learning</label>
        <select id="teachinglearning" name="teachinglearning" class="form-control">
            <option>Select Teaching & Learning</option>
            @foreach ($teachings as $teaching)
                <option value="{{ $teaching->id }}">{{ $teaching->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="">Frequency</label>
        <select id="frequency" name="frequency" class="form-control">
            <option>Select Frequency</option>
            @for ($a=1;$a<11;$a++)
                <option value="{{ $a }}">{{ $a }}</option>
            @endfor
        </select>
    </div>
</form>