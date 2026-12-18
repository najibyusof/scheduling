<!DOCTYPE html>
<html>
<head>
	<title>Calendar Holiday</title>
</head>
<body>
	<div>
		<h1>Calendar Holiday</h1>
		<table border="1" cellpadding="5" cellspacing="0" style="width: 100%">
			<thead>
				<tr>
					<th>Event</th>
					<th>Date</th>
					<th>State</th>
				</tr>
			</thead>
			<tbody>
				@foreach ($datas as $data)
				getCalendarHolidayState($data->calendar_holiday_id)
				<tr>
					<td>{{$data->holiday_name}}</td>
					<td>{{$data->holiday_start_date}}
						@if ($data->holiday_start_date!=$data->holiday_end_date)
							<br> {{$data->holiday_end_date}}
						@endif					 
					</td>
					<td>
						@foreach(getCalendarHolidayState($data->calendar_holiday_id) as $state)
							{{ $state->state_name }} <br> 
						@endforeach
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</body>
</html>