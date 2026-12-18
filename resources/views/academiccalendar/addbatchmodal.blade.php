<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/listmaster/sol.css') }}">
<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($academic->academic_calendar_id) }}">    	
    	<div class="col-md-12" id="divCBatch">
            <label>Batch</label>
    		<select id="cgroup" name="cgroup[]" multiple="multiple">
                @foreach($batches as $batch)
                    <option value="{{$batch->id}}"                        
                        @foreach ($academicbatches as $academicbatch)
                            {{$academicbatch->batch_id==$batch->id? 'selected':''}}
                        @endforeach
                        >{{$batch->name}}
                    </option>
                @endforeach      
            </select>
    	</div>
    </form>
</div>
<script src="{{ asset('adminLTE/plugins/listmaster/sol.js') }}"></script>
<script type="text/javascript">
    $('#cgroup').searchableOptionList();
</script>