@php
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=classtimetablelist.xls");
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>
    <center>
        <table id="table">
            <thead>
                <tr>
                    <th>Academic Session</th>
                    <th>Course</th>
                    <th>Day</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Class (Group(s))</th>
                    <th>Room</th>
                    <th>Lecturer</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datas as $data)
                    <tr>
                        <td>{{ $data->academic_session_name }}</td>
                        <td>{{ $data->subject_code }} - {{ $data->subject_name }}</td>
                        <td>{{ $data->day }}</td>
                        <td>{{ $data->start_time }}</td>
                        <td>{{ $data->end_time }}</td>
                        <td>{{ $data->classes_name }} ({{ $data->groups_name }})</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->lecturer }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </center>
</body>
</html>

<style type="text/css">
#table{
    border: 1px solid black;
    border-collapse: collapse;
}
th,td{
    border: 1px solid black;
    border-collapse: collapse;
    padding:10px;
}
</style>