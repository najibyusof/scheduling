@php
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=classtimetablelist.xls");
@endphp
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
        			<div class="row" style="display:inline-block;">
                        <div class="col-md-6">
                        {{-- </span><img src="{{ public_path('images/UiTM_logo.png') }}" height="150" width="130" style="height: 50%; margin-left: 30px; align:center;"></span> --}}
                        </div>
        				<div class="col-md-6">
        					<center>
        						<h2>Universiti Teknologi MARA</h2>
                                <h3 id="objTitle">{{ $objTitle }}</h3>
                                <h4 id="viewResultObjTitle2">{{ $objTitle2 }}</h4>
                                <h5 id="viewResultObjTitle3">{{ $objTitle3 }}</h5>
        					</center>
        				</div>
        			</div>
        		</div>
                <div id="viewResult" class="row" style="margin-bottom: 20px;">
                    <table cellspacing="0" cellpadding="1px" border="1" style="width:100%; font-size: 20px;">
                        <thead>
                            <tr>
                                <th width="10%">DAY</th>
                                <th width="10%">TIME</th>
                                <th>COURSE</th>
                                <th width="10%">TYPE</th>
                                <th>ROOM</th>
                                <th width="10%">GROUP(S)</th>
                                <th>LECTURER(S)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datas as $data)
                                <tr>
                                    <td>{{ $data->calendarDay->name }}</td>
                                    <td>{{ date('H:i', strtotime($data->start_time)) }} - {{ date('H:i', strtotime($data->end_time)) }}</td>
                                    <td>{{ $data->subject->subject_code }} - {{ $data->subject->subject_name }}</td>
                                    <td>{{ $data->classactivity->name }}</td>
                                    <td>{{ $data->room->code .' - '.$data->room->name }}</td>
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
