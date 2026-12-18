<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/treeview/treeview.css') }}">
<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($ttc->id) }}">
    	<div class="col-md-6 form-group">
    		<label>Start Time</label>
    		<select class="form-control input-sm" name="t_start_time">
                <option>-</option>
                @foreach ($slots as $slot)
                <option value="{{$slot->start_time}}">
                    {{$slot->start_time}}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label>End Time</label>
            <select class="form-control input-sm" name="t_end_time">
                <option>-</option>
                @foreach ($slots as $slot)
                <option value="{{$slot->start_time}}">
                    {{$slot->start_time}}
                </option>
                @endforeach
            </select>
    	</div>
    	<div class="col-md-6 form-group">
    		<label>Day</label><br/>
    		<select class="form-control input-sm" name="t_day">
	            @foreach ($cdays as $cday)  
	                <option value="{{$cday->id}}">{{$cday->name}}</option>
	            @endforeach
        	</select>
    	</div>
    	<div class="col-md-12">
    		<div style="border-style: solid; border-width: 1px; padding: 10px; border-color: #333;">
    		<label>Classroom</label><br/>
			{!! $tree !!}
			</div>
    	</div>
    </form>
</div>
<script src="{{ asset('adminLTE/plugins/treeview/treeview.js') }}"></script>