<div class="row">
	<div class="col-sm-12">
	    <div id='calendar1'></div>
	</div>
</div>
<script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
<script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>
<script type="text/javascript">
	var arrEvent = {!! json_encode($datas) !!};

	$(document).ready(function() {
	    $('#calendar1').fullCalendar({
	        defaultView: 'month',
	        header: {
	          left: 'month,agendaWeek,agendaDay',
	          center: 'title',
	          right: 'prev,next'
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
	        }
	    });  
    }); 

</script>