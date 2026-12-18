<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($room->id) }}">
	<div class="form-group">
        <label for="">Suitability</label>
        <select id="suitability" name="suitability" class="form-control">
            <option>Select Suitability</option>
            @foreach ($suitabilities as $suitability)
                <option value="{{ $suitability->id }}">{{ $suitability->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label for="">Capacity</label>
        <input type="text" name="capacity" id="capacity" class="form-control">
    </div>
</form>