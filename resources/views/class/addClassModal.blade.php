<form id="sessionForm">
    <input type="hidden" name="subject" id="subject" value="{{ $subjects->id }}">
    <div class="form-group col-md-6">
        <label>Subject</label><span class="text-red">*</span>
        <input type="text" id="subjectName" class="form-control" value="{{$subjects->subject_name}}" readonly/>
    </div>
    <div class="form-group col-md-6">
        <label for="">Academic Session</label>
        <select id="academicsession" name="academicsession" class="form-control">
            <option>Select Academic Session</option>
            @foreach ($academicsessions as $academicsession)
                <option value="{{ $academicsession->id }}">{{ $academicsession->academic_session_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="">Group Capacity</label>
        <input type="text" name="capacity" id="capacity" class="form-control">
    </div>
    <div class="form-group col-md-6">
        <label for="">Class Code</label>
        <input type="text" name="code" id="code" class="form-control">
    </div>
    <div class="form-group col-md-6">
        <label for="">Class Name</label>
        <input type="text" name="name" id="name" class="form-control">
    </div>
    <div class="form-group col-md-6">
        <label for="">Lecturer</label>
        <select class="form-control" id="lecturer" name="lecturer">
            <option>Select Lecturer</option>
            @foreach($lecturers as $lecturer)
               <option value="{{ $lecturer->lecturer_id }}">{{ $lecturer->lecturer->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="">Teaching & Learning</label>
        <select id="teachinglearning" name="teachinglearning" class="form-control">
            <option>Select Teaching & Learning</option>
            @foreach ($teachings as $teaching)
                <option value="{{ $teaching->id }}">{{ $teaching->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-6">
        <label for="">Frequency</label>
        <select id="frequency" name="frequency" class="form-control">
            <option>Select Frequency</option>
            @for ($a=1;$a<11;$a++)
                <option value="{{ $a }}">{{ $a }}</option>
            @endfor
        </select>
    </div>
    <div class="form-group col-md-12">
        <label for="">Class Description</label>
        <textarea id="description" name="description" class="form-control"></textarea>
    </div>
</form>