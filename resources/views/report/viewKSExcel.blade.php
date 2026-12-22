@php
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=KS Report.xls");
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
                        <img src="{{ asset('images/scheduling_logo.png') }}" height="80" width="80" style="margin-left: 30px;">
                        </div>
        				<div class="col-md-6">
        					<center>
        						                        					<h2>Class Scheduling System</h2>
                                <h3 id="objTitle">{{ $objTitle }}</h3>
                                <h4 id="viewResultObjTitle2">{{ $objTitle2 }}</h4>
                                <h5 id="viewResultObjTitle3">{{ $objTitle3 }}</h5>
        					</center>
        				</div>
        			</div>
        		</div>
                <div id="viewResult" class="row" style="margin-bottom: 20px;">
                    <div class="row">
                        <div class="col-md-6" style="font-size: 12px;">
                            @if($objTitle4 != null)
                            <p><b>Lecturer</b>: <span id="viewResultObjTitle4">{{ $objTitle4 }}</span></p>
                            @endif
        				</div>
                    </div>
                    <table cellspacing="0" cellpadding="1px" border="1" style="width:100%; font-size: 20px;">
                        <thead>
                            <tr>
                                <th>LECTURER(S)</th>
                                <th>GRADE</th>
							    <th>PLAN LIMIT (H)</th>
                                <th>DAILY LIMIT (H)</th>
                                <th>WEEKLY LIMIT (H)</th>
                                <th>ACTUAL TEACHING (H)</th>
                                <th>TRACK</th>
                                <th>SESSION COUNT</th>
                                <th>REMAINING HOURS (H)</th>
                                <th>OVER-LIMIT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datas as $data)
                                <tr>
                                    <td>{{ $data->name }} - {{ $data->username }}</td>
                                    <td align="center">
                                        @if($data->grade != null)
                                            {{ $data->grade }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td align="center">
                                        @if($data->acthour != null)
                                            {{ $data->acthour }}
                                        @else
                                            -- (D: 4, W:18)
                                        @endif
                                    </td>
                                    <td align="center">{{ $data->max_hour_day }}</td>
                                    <td align="center">{{ $data->max_hour_week }}</td>
                                    <td align="center">
                                        @if($data->duration != null)
                                            {{ $data->duration / 60 }}
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td>{{ $data->track ?: '-' }}</td>
                                    <td align="center">{{ $data->session_count ?? 0 }}</td>
                                    <td align="center">{{ number_format($data->remaining_hours ?? 0, 2) }}</td>
                                    <td align="center">{{ ($data->over_limit ?? 'N') === 'Y' ? 'Yes' : 'No' }}</td>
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
