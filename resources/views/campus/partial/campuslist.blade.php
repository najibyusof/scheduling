<div class="col-sm-6 form-group">
    <label>Campus Name</label><span class="text-red">*</span>
    <select class="form-control" id="campus" name="campus" required="required">
        @if(auth()->user()->rolesession->id == 1)
        <option selected>Select Campus</option>
        @endif
        @foreach ($campus as $campuses)
        <option value="{{ $campuses->id }}">{{ $campuses->code }} - {{ $campuses->name }}</option>
        @endforeach
    </select>
</div>
