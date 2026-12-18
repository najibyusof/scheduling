<div class="col-sm-6 form-group">
    <label>State</label><span class="text-red">*</span>
    <select class="form-control" id="state" name="state" required="required">
        <option selected>Select State</option>
        @foreach ($states as $state)
        <option value="{{ $state->id }}">{{ $state->state_name }}</option>
        @endforeach
    </select>
</div>
