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
					<div class="col-xs-12 text-center" id="divLoader">
						<button type="button" class="btn btn-default btn-lrg ajax" title="Ajax Request">
							<i class="fa fa-spin fa-refresh"></i>&nbsp; Processing...
						</button>
					</div>
					<div class="col-md-12">
						<div id='calendar'></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection
@section('scripts')
	<script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
	<script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>
	<script type="text/javascript">
		var arrEvent = {!! json_encode($datas) !!};	

		console.log(arrEvent);
		

		displayCalendar(arrEvent);

		function displayCalendar(arrEvent){
			$('#calendar').fullCalendar({
				defaultView: window.innerWidth <= 767 ? 'agendaDay' : 'agendaWeek',
				header: {
				left: 'month,agendaWeek,agendaDay custom1',
				center: 'title',
				right: 'custom2 prevYear,prev,next,nextYear'
				},
				events: arrEvent,

				eventRender: function(eventObj, $el) {
				$el.popover({
					html:true,
					title: eventObj.title,
					content: eventObj.description,
					trigger: 'hover',
					placement: 'top',
					container: 'body'
				});
				},
			});
			$("#divLoader").hide();
		}

	</script>
@endsection
