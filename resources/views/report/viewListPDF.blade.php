<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title></title>
    </head>
    <body>
        <div class="box" id="dvResult">
        	<div class="box-body">
        		<div id="listResult">
        			<div class="row">
        				<div class="col-md-12">

        					<span><img src="{{ str_replace('\\', '/', public_path('images/scheduling_logo.png')) }}" height="70" width="70" style="margin-left: 30px; float:left;"></span>

        					<center><b>
        						<div style="font-size: 20px;">CLASS SCHEDULING SYSTEM</div>
        						<div id="objTitle">{{ $objTitle }}</div>
                                <div id="viewResultObjTitle2">{{ $objTitle2 }}</div>
                                <div id="viewResultObjTitle3">{{ $objTitle3 }}</div>
                            </b></center>
        				</div>
        			</div>
                </div><br><br>
                @if($program)
                        <div>Program : {{ $program->program_code .' - '. $program->program_name }}</div>
                    @endif
                    @if($lecturer)
                        <div>Lecturer : {{ $lecturer->name .' - '. $lecturer->username }}</div>
                    @endif
                    @if($studentgroup)
                        <div>Group : {{ $studentgroup->group_name }}</div>
                    @endif
                    @if($course)
                        <div>Course : {{ $course->subject_code .' - '. $course->subject_name }}</div>
                    @endif
                    @if($room)
                        <div>Room :{{ $room->code .' - '. $room->name }}</div>
                @endif
                <br><br>
                <div id="viewResult" class="row" style="margin-bottom: 20px;">
                    <table cellspacing="0" cellpadding="10px" border="1" style="width:100%; font-size: 12px;">
                        <thead>
                            <tr align="center">
                                <b>
                                <th width="10%">DAY</th>
                                <th width="10%">TIME</th>
                                <th>COURSE</th>
                                <th width="10%">TYPE</th>
                                <th>ROOM</th>
                                <th>GROUP(S)</th>
                                <th>LECTURER(S)</th>
                                </b>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datas as $data)
                                <tr>
                                    <td>{{ $data->calendarDay->name }}</td>
                                    <td>{{ date('H:i', strtotime($data->start_time)) }} - {{ date('H:i', strtotime($data->end_time)) }}</td>
                                    <td>{{ $data->subject->subject_code }} - {{ $data->subject->subject_name }}</td>
                                    <td>{{ $data->classactivity->name }}</td>
                                    <td>{{ $data->room->code .' - '. $data->room->name }}</td>
                                    <td>
                                        @php $group = $data->group->classes_code .' (' @endphp
                                        @php $i=0 @endphp
                                        @foreach($data->group->studentgroup as $sg)
                                            @php $group = $group . $sg->groups->group_name @endphp
                                            @if(($i+1)==count($data->group->studentgroup))
                                                @php $group = $group . ')' @endphp
                                            @else
                                                @php $group = $group . ',' @endphp
                                            @endif
                                            @php $i++ @endphp
                                        @endforeach
                                        {{ $group }}
                                    </td>
                                    <td>{{ $data->lecturer->name ?? null }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>

<style type="text/css">

</style>
