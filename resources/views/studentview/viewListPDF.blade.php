<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="content">
        <div class="header">
            <span><img src="{{ str_replace('\\', '/', public_path('images/scheduling_logo.png')) }}" height="70" width="70" style="margin-left: 30px; float:left;"></span>
            <center>
                <h1>CLASS SCHEDULING SYSTEM</h1>
                @if($campus_name!='' && $campus_code=='')
                    <h2>{{ $campus_name }}</h2>
                @elseif($campus_name=='' && $campus_code!='')
                    <h2>{{ $campus_code }}</h2>
                @elseif($campus_name!='' && $campus_code!='')
                    <h2> {{ $campus_code }} - {{ $campus_name }} </h2>
                @endif

                @if($faculty_name!='' && $faculty_code=='')
                    <h3>{{ $faculty_name }}</h3>
                @elseif($faculty_name=='' && $faculty_code!='')
                    <h3>{{ $faculty_code }}</h3>
                @elseif($faculty_name!='' && $faculty_code!='')
                    <h3> {{ $faculty_code }} - {{ $faculty_name }} </h3>
                @endif
            </center>
        </div>
        <div class="body">
            <center>
                <table id="table">
                    <thead>
                        <tr>
                            <th>Academic Session</th>
                            <th>Course</th>
                            <th>Day</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Group</th>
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
        </div>
    </div>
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