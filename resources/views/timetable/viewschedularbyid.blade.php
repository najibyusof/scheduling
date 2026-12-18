@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; View Schedular</span>
    </h1>
@endsection
@section('content')
<div class="row">
	<div class="col-md-12">
		<div class="box box-primary">
			<div class="box-body hope-scheduler-body">
				<div class="row" id="divSchedular">
					<div class="col-md-12">
						<table class="table table-striped table-bordered">
							<thead>
								<tr>
									<th class="text-center">Time / Day</th>
									<th class="text-center">Monday</th>
									<th class="text-center">Tuesday</th>
									<th class="text-center">Wednesday</th>
									<th class="text-center">Thursday</th>
									<th class="text-center">Friday</th>
								</tr>
							</thead>
							<tbody>
								@php $color = 'bg-red,bg-yellow,bg-aqua,bg-blue,bg-light-blue,bg-green,bg-navy,bg-teal,bg-olive,bg-lime,bg-orange,bg-fuchsia,bg-purple,bg-maroon,bg-black'; @endphp
								@php $arr = explode(",",$color); @endphp
								@php $a=0; @endphp
								@foreach ($slots as $slot)
								<tr>
									<td>
										{{$slot->start_time}} - {{$slot->end_time}}
									</td>
									<td>										
										@foreach($details as $detail)
											@if ($detail->slot_id==$slot->id && $detail->day_id==1)
												<div class="box">
													<div class="box-body {{$arr[$a]}}">
														<div class="row">
															<div class="col-md-12">
																{{$detail->subject->subject_code}}<br/>
																{{$detail->classactivity->name}}
																{{$detail->classes->classes_code}} ({{$detail->group->group_name}})<br/>
																{{$detail->lecturer->educator_name}}<br/>
																{{$detail->room->name}} ({{$detail->building->name}})
															</div>
														</div>
													</div>
												</div>												
											@endif
											@php $a += 1; @endphp
											@php if ($a > sizeof($arr)-1) $a=0; @endphp
										@endforeach
									</td>
									<td>
										@foreach($details as $detail)
											@if ($detail->slot_id==$slot->id && $detail->day_id==2)
												<div class="box">
													<div class="box-body {{$arr[$a]}}">
														<div class="row">
															<div class="col-md-12">
																{{$detail->subject->subject_code}}<br/>
																{{$detail->classactivity->name}}
																{{$detail->classes->classes_code}} ({{$detail->group->group_name}})<br/>
																{{$detail->lecturer->educator_name}}<br/>
																{{$detail->room->name}} ({{$detail->building->name}})
															</div>
														</div>
													</div>
												</div>
											@endif
											@php $a += 1; @endphp
											@php if ($a > sizeof($arr)-1) $a=0; @endphp
										@endforeach
									</td>
									<td>
										@foreach($details as $detail)
											@if ($detail->slot_id==$slot->id && $detail->day_id==3)
												<div class="box">
													<div class="box-body {{$arr[$a]}}">
														<div class="row">
															<div class="col-md-12">
																{{$detail->subject->subject_code}}<br/>
																{{$detail->classactivity->name}}
																{{$detail->classes->classes_code}} ({{$detail->group->group_name}})<br/>
																{{$detail->lecturer->educator_name}}<br/>
																{{$detail->room->name}} ({{$detail->building->name}})
															</div>
														</div>
													</div>
												</div>
											@endif
											@php $a += 1; @endphp
											@php if ($a > sizeof($arr)-1) $a=0; @endphp
										@endforeach
									</td>
									<td>
										@foreach($details as $detail)
											@if ($detail->slot_id==$slot->id && $detail->day_id==4)
												<div class="box">
													<div class="box-body {{$arr[$a]}}">
														<div class="row">
															<div class="col-md-12">
																{{$detail->subject->subject_code}}<br/>
																{{$detail->classactivity->name}}
																{{$detail->classes->classes_code}} ({{$detail->group->group_name}})<br/>
																{{$detail->lecturer->educator_name}}<br/>
																{{$detail->room->name}} ({{$detail->building->name}})
															</div>
														</div>
													</div>
												</div>
											@endif
											@php $a += 1; @endphp
											@php if ($a > sizeof($arr)-1) $a=0; @endphp
										@endforeach
									</td>
									<td>
										@foreach($details as $detail)
											@if ($detail->slot_id==$slot->id && $detail->day_id==5)
												<div class="box">
													<div class="box-body {{$arr[$a]}}">
														<div class="col-md-12">
																{{$detail->subject->subject_code}}<br/>
																{{$detail->classactivity->name}}
																{{$detail->classes->classes_code}} ({{$detail->group->group_name}})<br/>
																{{$detail->lecturer->educator_name}}<br/>
																{{$detail->room->name}} ({{$detail->building->name}})
														</div>
													</div>
												</div>
											@endif
											@php $a += 1; @endphp
											@php if ($a > sizeof($arr)-1) $a=0; @endphp
										@endforeach
									</td>
								</tr>								
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection