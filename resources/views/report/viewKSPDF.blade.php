<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title></title>
        <style type="text/css">
            table { width: 100%; border-collapse: collapse; font-size: 9px; }
            th, td { border: 1px solid #000; padding: 3px; }
        </style>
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
                <div id="viewResult" class="row" style="margin-bottom: 20px;">
                    <div class="row">
                        <div class="col-md-6" style="font-size: 12px;">
                            @if($objTitle4 != null)
                            <p><b>Lecturer</b>: <span id="viewResultObjTitle4">{{ $objTitle4 }}</span></p>
                            @endif
        				</div>
                    </div>
                    <table cellspacing="0" cellpadding="3" border="1">
                        <thead>
                            <tr align="center">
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
