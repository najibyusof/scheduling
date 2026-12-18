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
                <div id="viewResult" class="row" style="margin-bottom: 20px;">
                    <div class="row">
                        <div class="col-md-6" style="font-size: 12px;">
                            <!-- @if($objTitle2 != null) -->
                            <!-- <div id="viewResultObjTitle2">{{ $objTitle2 }}</div> -->
                            <!-- <p>Campus: <span id="viewResultObjTitle2">{{ $objTitle2 }}</span></p> -->
                            <!-- @endif -->
                            <!-- @if($objTitle3 != null) -->
                            <!-- <div id="viewResultObjTitle3">{{ $objTitle3 }}</div> -->
                            <!-- <p>Faculty: <span id="viewResultObjTitle3">{{ $objTitle3 }}</span></p> -->
                            <!-- @endif -->
                            @if($objTitle4 != null)
                            <!-- <div id="viewResultObjTitle3">{{ $objTitle3 }}</div> -->
                            <p><b>Lecturer</b>: <span id="viewResultObjTitle4">{{ $objTitle4 }}</span></p>
                            @endif
        				</div>
                    </div>
                    <table cellspacing="0" cellpadding="10px" border="1" style="width:100%; font-size: 12px;">
                        <thead>
                            <tr align="center">
                                <b>
                                <th>LECTURER(S)</th>
                                <th>GRADE</th>
							    <th>PLAN LIMIT (H)</th>
                                <th>DAILY LIMIT (H)</th>
                                <th>WEEKLY LIMIT (H)</th>
                                <th>ACTUAL TEACHING (H)</th>
                                </b>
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
                                    <td align="center">@if($data->duration != null)
                                            {{ $data->duration / 60 }}
                                        @else
                                            0
                                        @endif
                                    </td>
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
