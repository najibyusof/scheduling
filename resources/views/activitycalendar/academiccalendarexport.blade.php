<!DOCTYPE html>
<html>
<head>
    <title>Academic Calendar</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th {
            border-bottom: 3px solid black;
        }
        table, td {
            border-bottom: 1px solid black;
            border-top: 1px solid black;
            padding-bottom: 10px;
        }
        .container
        {
        width :90%;
        margin: 0 auto;
        }
    </style>
</head>
<body>
	<div>
		<center>
            <h4>
                ACADEMIC SESSION<br>
                {{ strtoupper($academic->academicSession->academic_session_name) }}<br>
                (Updated: {{ $academic->updated_at->format('d M Y') }})<br>
            </h4>
        </center>
		<table style="width: 100%; border-top: 1px solid; border-bottom: 1px solid" >
			<thead style="height: 50px; border-bottom: 3px solid;">
				<tr>
					<th align="center" width="50%">ACTIVITY</th>
					<th align="center" width="20%">DATE</th>
					<th align="center" width="30%">LENGTH OF TIME</th>
				</tr>
			</thead>
			<tbody style="height: 50px; border-bottom: 1px solid;">
				@foreach ($activitycalendars as $activitycalendar)
				<tr style="color: {{ $activitycalendar->text_color }};">
					<td>{{ $activitycalendar->academic_calendar_activity_name }}</td>
					<td align="center">{{ $activitycalendar->start_date->format('d M Y').(($activitycalendar->end_date)?' - '.$activitycalendar->end_date->format('d M Y'):'') }}</td>
                    <td align="center">{{ $diffs[$activitycalendar->academic_calendar_activity_id] }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</body>
</html>
