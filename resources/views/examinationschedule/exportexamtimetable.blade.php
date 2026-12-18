<style type="text/css">
    .thstyle {
        padding: 10px;
        text-align: center;
    }
</style>
<center>
    <h2>EXAM TIMETABLE</h2>
</center>
<center>
    <table cellspacing="0" cellpadding="5px" border="1" style="width:100%;">
        <thead>
            <tr>
                <th align="center">Day</th>
                <th align="center">Subject</th>
                <th align="center">Subject Code</th>
                <th align="center">Component Title</th>
                <th align="center">Time</th>
                <th align="center">Venue</th>
            </tr>
        </thead>
        <tbody>
            @php $span=0; @endphp            
            @foreach ($ecds as $ecd)
            <tr>                    
                <td align="center">{{$ecd->slot_date->format('d-m-Y')}}</td>
                <td align="center">{{$ecd->subject->subject_name}}</td>
                <td align="center">{{$ecd->subject->subject_code}}</td>
                <td align="center">{{$ecd->paper->paper_name}}</td>
                <td align="center">{{$ecd->slot->start_time}}</td>
                <td align="center">
                    @if ($ecd->course->prefer_room!=null)
                        @foreach ($rooms as $room)
                            @if ($room->id==intval($ecd->course->prefer_room))
                                {{$room->name}}
                            @endif
                        @endforeach
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</center>