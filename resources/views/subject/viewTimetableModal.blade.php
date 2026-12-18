<div class="row">
	<div class="col-sm-12 table-responsive">
	    <table id="result1" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Day / Time</th>
                	@foreach ($tdays as $tday)
                		<th class="text-center">{{$tday->name}}</th>
                	@endforeach
                </tr>
            </thead>
            <tbody>
            	@foreach ($slots as $slot)
                <tr>                	
                    <th>{{$slot->start_time}}<br/>{{$slot->end_time}}</th>
                    @foreach ($tdays as $tday)
                    	@php $lecturer=''; @endphp
                    	@php $room=''; @endphp
                    	@foreach ($ttds as $ttd)
                    		@if ($ttd->day_id==$tday->id && $ttd->slot_id==$slot->id)
                    			@php $lecturer=$ttd->lecturer->educator_name; @endphp
                    			@php $room=$ttd->room->name; @endphp
                    		@endif
                    	@endforeach
                    	<td>{{$lecturer}}<br/>{{$room}}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
	</div>
</div>