<!DOCTYPE html>
<html>
<head>
    <title>Academic Activity</title>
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
	<div class="container">
		<center>
            <h4>
                ACADEMIC SESSION<br>
                {{ strtoupper($academic->academicSession->academic_session_name) }}<br>
                (Updated: {{ $academic->updated_at->format('d M Y') }})<br>
            </h4>
        </center>
        @foreach($activitycalendarsKey as $key)
        @php $academicactivity = $activitycalendars[$key] @endphp
            <div style="border: 1px solid; border-top: 3px solid; border-bottom: 3px solid; width:100%">{{ $activitytype[$key]->activity_type_name }}</div>
            <table>
                <thead>
                    <tr>
                        <th align="left" width="50%">ACTIVITY</th>
                        <th align="center" width="30%">DATE</th>
                        <th align="center" width="20%">ACTION BY</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($academicactivity as $activitycalendar)
                    <tr style="color: {{ $activitycalendar->text_color }};">
                        <td>{{ $activitycalendar->academic_calendar_activity_name }}</td>
                        <td align="center">{{ $activitycalendar->start_date->format('d M Y').(($activitycalendar->end_date)?' - '.$activitycalendar->end_date->format('d M Y'):'') }}</td>
                        <td align="center">{{ optional($activitycalendar->eventOwner)->event_owner_name }}</td>
                     </tr>
                    @endforeach
                </tbody>
            </table>
            <br><br>
        @endforeach
	</div>
</body>
</html>
