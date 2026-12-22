<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title>Room Utilisation Report</title>
        <style type="text/css">
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; font-size: 7px; }
            th, td { border: 1px solid #000; padding: 2px; }
            th { text-align: center; }
            .text-center { text-align: center; }
        </style>
    </head>
    <body>
        <div id="dvResult">
            <div>
                <div style="float:left;">
                    <img src="{{ str_replace('\\', '/', public_path('images/scheduling_logo.png')) }}" height="60" width="60" style="margin-left: 20px;">
                </div>
                <center>
                    <b>
                        <div style="font-size: 16px;">CLASS SCHEDULING SYSTEM</div>
                        <div>{{ $title }}</div>
                        @if($subtitle != '')
                            <div>{{ $subtitle }}</div>
                        @endif
                    </b>
                </center>
            </div>
            <br><br>
            <table cellspacing="0" cellpadding="3" border="1">
                <thead>
                    <tr>
                        <th>CODE</th>
                        <th>ROOM NAME</th>
                        <th>ROOM TYPE</th>
                        <th>BUILDING</th>
                        <th>LEVEL</th>
                        <th>CAMPUS</th>
                        <th>FACULTY</th>
                        <th>CAP.</th>
                        <th>SCHED. SLOTS</th>
                        <th>SCHED. HRS</th>
                        <th>AVAIL. SLOTS</th>
                        <th>AVAIL. HRS</th>
                        <th>UTIL. (%)</th>
                        <th>SESSIONS / CLASSES</th>
                        <th>COURSES</th>
                        <th>LECTURERS</th>
                        <th>OVER CAPACITY</th>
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
                            <td class="text-center">{{ $row->capacity > 0 ? $row->capacity : '-' }}</td>
                            <td class="text-center">{{ $row->scheduled_slots }}</td>
                            <td class="text-center">{{ $row->scheduled_hours }}</td>
                            <td class="text-center">{{ $row->available_slots }}</td>
                            <td class="text-center">{{ $row->available_hours }}</td>
                            <td class="text-center">{{ $row->utilisation_percent }}%</td>
                            <td class="text-center">{{ $row->sessions }}</td>
                            <td class="text-center">{{ $row->courses }}</td>
                            <td class="text-center">{{ $row->lecturers }}</td>
                            <td class="text-center">{{ $row->capacity > 0 ? $row->overflow_sessions : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </body>
</html>
