<form id="sessionForm">
    <input type="hidden" name="class_id" value="{{ encrypt($class->id) }}">
    @if(isset($lecturerclass))
        <input type="hidden" name="type" value="edit">
        <input type="hidden" name="id" value="{{ encrypt($lecturerclass->id) }}">
    @endif
    <div class="form-group">
        <label for="">Lecturer</label>
        <select class="form-control selecttwo" id="lecturer" name="lecturer" required="required" style="width: 100%">
            <option value="">Select Lecturer</option>
            @if(isset($lecturerclass))
                @foreach ($lecturers as $lecturer)
                    <option value="{{ $lecturer->users_id }}" {{ $lecturerclass->users_id==$lecturer->users_id?'selected':'' }}>{{ $lecturer->name }} ({{ $lecturer->username }})</option>
                @endforeach
            @else
                @foreach ($lecturers as $lecturer)
                    <option value="{{ $lecturer->users_id }}">{{ $lecturer->name }} ({{ $lecturer->username }})</option>
                @endforeach
            @endif
        </select>
    </div>
    <div class="form-group">
        <label for="">Start Week</label>
        <select id="startweek" name="startweek" class="form-control" required>
            <option value="">Select Start Week</option>
            @if(isset($lecturerclass))
                @foreach ($weeks as $week)
                    <option value="{{ $week->id }}" {{ $lecturerclass->start_week==$week->id?'selected':'' }}>{{ $week->lecturer_week_name }}</option>
                @endforeach
            @else
                @foreach ($weeks as $week)
                    <option value="{{ $week->id }}">{{ $week->lecturer_week_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
    <div class="form-group">
        <label for="">End Week</label>
        <select id="endweek" name="endweek" class="form-control" required>
            <option value="">Select End Week</option>
            @if(isset($lecturerclass))
                @foreach ($weeks as $week)
                    <option value="{{ $week->id }}" {{ $lecturerclass->end_week==$week->id?'selected':'' }}>{{ $week->lecturer_week_name }}</option>
                @endforeach
            @else
                @foreach ($weeks as $week)
                    <option value="{{ $week->id }}">{{ $week->lecturer_week_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
    <div class="form-group">
        <label for="">Weightage</label>
        <input type="number" step="0.1" id="weightage" name="weightage" class="form-control" value="{{ isset($lecturerclass)?$lecturerclass->weightage:'' }}" required/>
    </div>
</form>
