<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title>Room Utilisation Report</title>
    </head>
    <body>
        <div id="dvResult">
            <div>
                <center>
                    <h2>Class Scheduling System</h2>
                    <h3>{{ $title }}</h3>
                    @if($subtitle != '')
                        <h4>{{ $subtitle }}</h4>
                    @endif
                </center>
            </div>
            <table cellspacing="0" cellpadding="4" border="1" style="width:100%; font-size:12px;">
                <thead>
                    <tr>
                        <th>ROOM CODE</th>
                        <th>ROOM NAME</th>
                        <th>ROOM TYPE</th>
                        <th>BUILDING</th>
                        <th>LEVEL</th>
                        <th>CAMPUS</th>
                        <th>FACULTY</th>
                        <th>CAPACITY</th>
                        <th>SCHEDULED SLOTS</th>
                        <th>SCHEDULED HOURS</th>
                        <th>AVAILABLE SLOTS</th>
                        <th>AVAILABLE HOURS</th>
                        <th>UTILISATION (%)</th>
                        <th>SESSIONS / CLASSES</th>
                        <th>COURSES</th>
                        <th>LECTURERS</th>
                        <th>OVER CAPACITY SESSIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $row->room_code }}</td>
                            <td>{{ $row->room_name }}</td>
                            <td>{{ $row->room_type_name ?: '-' }}</td>
                            <td>{{ $row->building_code ? trim($row->building_code . ' - ' . $row->building_name) : '-' }}</td>
                            <td>{{ $row->level_name ?: '-' }}</td>
                            <td>{{ $row->campus_code ? trim($row->campus_code . ' - ' . $row->campus_name) : '-' }}</td>
                            <td>{{ $row->faculty_code ? trim($row->faculty_code . ' - ' . $row->faculty_name) : '-' }}</td>
                            <td align="center">{{ $row->capacity > 0 ? $row->capacity : '-' }}</td>
                            <td align="center">{{ $row->scheduled_slots }}</td>
                            <td align="center">{{ $row->scheduled_hours }}</td>
                            <td align="center">{{ $row->available_slots }}</td>
                            <td align="center">{{ $row->available_hours }}</td>
                            <td align="center">{{ $row->utilisation_percent }}%</td>
                            <td align="center">{{ $row->sessions }}</td>
                            <td align="center">{{ $row->courses }}</td>
                            <td align="center">{{ $row->lecturers }}</td>
                            <td align="center">{{ $row->capacity > 0 ? $row->overflow_sessions : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </body>
</html>
