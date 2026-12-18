<form id="sessionForm">
	<input type="hidden" name="id" value="{{ encrypt($subjects->id) }}">
	<div class="form-group">
        <label for="">Paper Code</label>
        <input type="text" name="code" id="code" class="form-control">
    </div>
    <div class="form-group">
        <label for="">Paper Name</label>
        <input type="text" name="name" id="name" class="form-control">
    </div>
    <div class="form-group">
        <label for="">Duration</label>
        <input type="text" name="duration" id="duration" class="form-control">
    </div>
</form>