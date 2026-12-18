<style type="text/css">
    .thstyle {
        padding: 10px;
        text-align: center;
    }
</style>
<center>
    <h2>TIMETABLE {{$ssg->subject->subject_code}}-{{$ssg->subject->subject_name}} ({{$ssg->group->group_name}})</h2>
</center>
<center>
    <table cellspacing="0" cellpadding="5px" border="1" style="width:100%;">
        <thead>
            <tr>
                <th align="center">Day / Time</th>
                @foreach ($slots as $slot)                  
                    <th align="center">{{date('H:i', strtotime($slot->start_time))}}<br/>{{date('H:i', strtotime($slot->end_time))}}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $span=0; @endphp            
            @foreach ($tdays as $tday)
            <tr>                    
                <th class="thstyle">{{$tday->name}}</th>
                @php $lecturer=''; @endphp
                @php $room=''; @endphp
                @php $span=0; @endphp
                @foreach ($slots as $slot)
                    @php $found='N'; @endphp                    
                    @foreach ($ttds as $ttd)
                        @if ($ttd->day_id==$tday->id && $ttd->slot_id==$slot->id)
                            @if ($lecturer!=$ttd->lecturer->educator_name && $lecturer!= '')
                                <td class="thstyle" colspan="{{$span}}">{{$lecturer}}<br/>{{$room}}</td>
                                @php $span=0; @endphp
                            @endif
                            @php $lecturer=$ttd->lecturer->educator_name; @endphp
                            @php $room=$ttd->room->name; @endphp
                            @php $span += 1; @endphp
                            @php $found='Y'; @endphp
                        @endif
                    @endforeach
                    @if ($lecturer=='')
                        <td class="thstyle">&nbsp;</td>
                    @else
                        @if ($found=='N')
                            <td class="thstyle" colspan="{{$span}}">{{$lecturer}}<br/>{{$room}}</td>
                            <td class="thstyle">&nbsp;</td>
                            @php $span=0; @endphp
                            @php $lecturer=''; @endphp
                            @php $room=''; @endphp
                        @endif
                    @endif                    
                @endforeach
                @if ($lecturer!='')
                    <td class="thstyle" colspan="{{$span}}">{{$lecturer}}<br/>{{$room}}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</center>