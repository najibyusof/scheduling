<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title>Lecturer Workload Report</title>
        <style type="text/css">
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; font-size: 8px; }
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
                        <th>LECTURER NAME</th>
                        <th>USERNAME</th>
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
                            <td class="text-center">{{ $row->grade ?: '-' }}</td>
                            <td>{{ $row->faculty_name ?: '-' }}</td>
                            <td>{{ $row->campus_name ?: '-' }}</td>
                            <td>{{ $row->track_plan ?: '-' }}</td>
                            <td class="text-center">{{ $row->max_hour_day }}</td>
                            <td class="text-center">{{ $row->max_hour_week }}</td>
                            <td class="text-center">{{ number_format($row->actual_hours, 2) }}</td>
                            <td class="text-center">{{ $row->session_count }}</td>
                            <td class="text-center">{{ $row->class_count }}</td>
                            <td class="text-center">{{ $row->course_count }}</td>
                            <td class="text-center">{{ number_format($row->remaining_hours, 2) }}</td>
                            <td class="text-center">{{ $row->over_limit === 'Y' ? 'Yes' : 'No' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </body>
</html>
