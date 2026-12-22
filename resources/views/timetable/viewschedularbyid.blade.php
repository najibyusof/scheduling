@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; View Schedular</span>
    </h1>
@endsection
@section('content')
<style type="text/css">
    .schedule-scroll {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #e5eaf2;
        border-radius: 10px;
        background: #fff;
    }

    .schedule-scroll:focus {
        outline: 2px solid #3a57e8;
        outline-offset: 2px;
    }

    #divSchedular .schedule-scroll .table {
        min-width: 820px;
        margin: 0;
    }

    #divSchedular .schedule-scroll .table > thead > tr > th:first-child,
    #divSchedular .schedule-scroll .table > tbody > tr > td:first-child {
        position: sticky;
        left: 0;
        z-index: 2;
        background: #f8f9fc;
        box-shadow: 2px 0 4px rgba(32, 45, 80, 0.06);
    }

    #divSchedular .schedule-scroll .table > tbody > tr > td:first-child {
        background: #fff;
        vertical-align: top;
        white-space: nowrap;
    }

    .schedule-scroll-hint {
        display: none;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin: 0 0 10px;
        color: #7a8699;
        font-size: 11px;
        font-weight: 600;
    }

    .schedule-scroll-hint.is-visible {
        display: flex;
    }
</style>
<div class="row">
	<div class="col-md-12">
		<div class="box box-primary">
			<div class="box-body hope-scheduler-body">
				<div class="row" id="divSchedular">
					<div class="col-md-12">
						<p class="schedule-scroll-hint" id="scheduleScrollHint"><i class="fa fa-arrows-h"></i> Scroll sideways to see all days.</p>
<div class="schedule-scroll" id="scheduleScroll" tabindex="0" role="region" aria-label="Timetable schedule. Scroll sideways to see all days.">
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
</div>
@endsection
@section('scripts')
<script type="text/javascript">
    function updateScheduleScrollHint(){
        var scroller = document.getElementById('scheduleScroll');
        var hint = document.getElementById('scheduleScrollHint');
        if (!scroller || !hint) return;
        hint.classList.toggle('is-visible', scroller.scrollWidth > scroller.clientWidth + 1);
    }

    updateScheduleScrollHint();
    window.addEventListener('resize', updateScheduleScrollHint);
</script>
@endsection