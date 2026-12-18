<div class="row">
    <form id="sessionForm1">
    	<input type="hidden" name="id" value="{{ encrypt($lc->lecturer_configs_id) }}">
        <div class="col-md-12 form-group">
            <label>Day</label>
            <span class="pull-right"><input type="checkbox" name="allday" style="cursor: pointer;" onclick="chkAllDay(this)">&nbsp;&nbsp;<label>All Day</label></span>
            <select class="form-control input-sm" name="t_day">
                @foreach ($cdays as $cday)
                    <option value="{{$cday->id}}">{{$cday->name}}</option>
                @endforeach
            </select>
            <input type="hidden" name="alldayhidden" id="alldayhidden" value="N">
        </div>
    	<div class="col-md-6 form-group">
    		<label>Start Time</label>
            <input type="hidden" name="t_start_time" id="t_start_time" value="">
    		<select class="form-control input-sm" name="t_start_time_display" id="t_start_time_display">
                <option></option>
                @for ($i=1;$i<24;$i++)
                    <option value="{{ $i.':00' }}">{{ $i.':00'}}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label>End Time</label>
            <input type="hidden" name="t_end_time" id="t_end_time" value="">
            <select class="form-control input-sm" name="t_end_time_display" id="t_end_time_display">
                <option></option>
                @for ($i=1;$i<24;$i++)
                    <option value="{{ $i.':00' }}">{{ $i.':00'}}
                    </option>
                @endfor
            </select>
    	</div>
    </form>
</div>
<script type="text/javascript">
    function chkAllDay(obj){
        if (obj.checked){
            $("#alldayhidden").val('Y');
            $("#t_start_time").val('-');
            $("#t_end_time").val('-');
            $("#t_start_time_display").val('-');
            $("#t_end_time_display").val('-');
            $('#t_start_time_display').prop('disabled', true);
            $('#t_end_time_display').prop('disabled', true);
        } else {
            $("#alldayhidden").val('N');
            $('#t_start_time_display').prop('disabled', false);
            $('#t_end_time_display').prop('disabled', false);
        }
    }
    $('#t_start_time_display').change(function(){
        var t_start = $(this).val();
        console.log(t_start);
        $("#t_start_time").val(t_start);
    });
    $('#t_end_time_display').change(function(){
        var t_end = $(this).val();
        console.log(t_end);
        $("#t_end_time").val(t_end);
    });
</script>
