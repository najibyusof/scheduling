<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title>Lecturer Workload Report</title>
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
                        <th>LECTURER NAME</th>
                        <th>USERNAME / STAFF NO.</th>
                        <th>GRADE</th>
                        <th>FACULTY / DEPARTMENT</th>
                        <th>CAMPUS</th>
                        <th>TRACK / PLAN</th>
                        <th>DAILY LIMIT (H)</th>
                        <th>WEEKLY LIMIT (H)</th>
                        <th>ACTUAL TEACHING (H)</th>
                        <th>SESSION COUNT</th>
                        <th>CLASS COUNT</th>
                        <th>COURSE COUNT</th>
                        <th>REMAINING HOURS (H)</th>
                        <th>OVER-LIMIT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->username }}</td>
                            <td align="center">{{ $row->grade ?: '-' }}</td>
                            <td>{{ $row->faculty_name ?: '-' }}</td>
                            <td>{{ $row->campus_name ?: '-' }}</td>
                            <td>{{ $row->track_plan ?: '-' }}</td>
                            <td align="center">{{ $row->max_hour_day }}</td>
                            <td align="center">{{ $row->max_hour_week }}</td>
                            <td align="center">{{ number_format($row->actual_hours, 2) }}</td>
                            <td align="center">{{ $row->session_count }}</td>
                            <td align="center">{{ $row->class_count }}</td>
                            <td align="center">{{ $row->course_count }}</td>
                            <td align="center">{{ number_format($row->remaining_hours, 2) }}</td>
                            <td align="center">{{ $row->over_limit === 'Y' ? 'Yes' : 'No' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </body>
</html>
