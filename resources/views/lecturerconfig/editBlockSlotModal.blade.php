<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($lbs->lecturer_block_slots_id) }}">
        <div class="col-md-12 form-group">
            <label>Day</label>
            <span class="pull-right"><input type="checkbox" name="allday" style="cursor: pointer;" onclick="chkAllDay(this)" {{$lbs->allday=='Y'? 'checked':''}}>&nbsp;&nbsp;<label>All Day</label></span>
            <select class="form-control input-sm" name="t_day">
                @foreach ($cdays as $cday)  
                    <option value="{{$cday->id}}" {{$lbs->day_id==$cday->id? 'checked':''}}>{{$cday->name}}</option>
                @endforeach
            </select>
            <input type="hidden" name="alldayhidden" id="alldayhidden" value="{{$lbs->day_id==$cday->id? 'Y':'N'}}">
        </div>
    	<div class="col-md-6 form-group">
    		<label>Start Time</label>
    		<select class="form-control input-sm" name="t_start_time" id="t_start_time" {{$lbs->allday=='Y'? 'disabled':''}}>
                <option></option>
                @for ($i=1;$i<24;$i++)
                    <option value="{{ $i.':00:00' }}" {{$lbs->start_time==(substr(('0'.$i), -2).':00:00')? 'selected':''}}>{{ $i.':00:00'}}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label>End Time</label>
            <select class="form-control input-sm" name="t_end_time" id="t_end_time"  {{$lbs->allday=='Y'? 'disabled':''}}>
                <option></option>
                @for ($i=1;$i<24;$i++)
                    <option value="{{ $i.':00:00' }}" {{$lbs->end_time==(substr(('0'.$i), -2).':00:00')? 'selected':''}}>{{ $i.':00:00'}}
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
            $('#t_start_time').prop('disabled', 'disabled');
            $('#t_end_time').prop('disabled', 'disabled');
        } else {
            $("#alldayhidden").val('N');
            $('#t_start_time').prop('disabled', false);
            $('#t_end_time').prop('disabled', false);
        }
    }
</script>