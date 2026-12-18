<div class="row">
    <form id="sessionForm">
        <div class="col-md-12 form-group">
            <label>Day</label>
            <span class="pull-right"><input type="checkbox" name="allday" id="allday" style="cursor: pointer;" onclick="chkAllDay(this)">&nbsp;&nbsp;<label>All Day</label></span>
            <select class="form-control input-sm" name="t_day" id="t_day">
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
                <option value="-">-</option>
                @for ($i=0;$i<24;$i++)
                <option value="{{ $i.':00' }}">{{ $i.':00'}}
                </option>
                @endfor
            </select>
        </div>
        <div class="col-md-6 form-group">
            <label>End Time</label>
            <input type="hidden" name="t_end_time" id="t_end_time" value="">
            <select class="form-control input-sm" name="t_end_time_display" id="t_end_time_display">
                <option value="-">-</option>
                @for ($i=0;$i<24;$i++)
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
$(document).ready(function(){
    var start_time = null;
    var end_time = null;
    $("#t_start_time_display").change(function(){
        start_time = $("#t_start_time_display").val();
        if(start_time!='-'){
            start_time = new Date (new Date().toDateString() + ' ' + start_time);
        }
        $("#t_start_time").val(start_time);
    });
    $("#t_end_time_display").change(function(){
        end_time = $("#t_end_time_display").val();
        if(end_time!='-'){
            end_time = new Date (new Date().toDateString() + ' ' + end_time);
            if(start_time>=end_time){
                alert("Your end time is earlier than your start time. Therefore, the end time is set as 1 hour later than start time");
                $("#t_end_time")[0].selectedIndex+=($("#t_start_time")[0].selectedIndex-$("#t_end_time")[0].selectedIndex)+1;
            }
        }
        $("#t_end_time").val(end_time);
    });

});
</script>
