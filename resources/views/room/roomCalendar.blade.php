@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-calendar',
    'title' => 'Room Calendar',
    'subtitle' => 'View timetable and examination sessions scheduled for this room.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Room Calendar' => 'fa fa-calendar',
    ],
])
@endsection
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-body hope-scheduler-body">
                <div class="clearfix" style="margin-bottom: 16px;">
                    <div class="pull-left">
                        <h4 style="margin: 0;"><i class="fa fa-door-open"></i> {{ $room->code }} - {{ $room->name }}</h4>
                        <small class="text-muted">
                            {{ optional(optional($room->building)->campus)->code }} - {{ optional(optional($room->building)->campus)->name }} |
                            {{ optional($room->building)->name }} |
                            {{ optional($room->level)->name }} |
                            {{ optional($room->roomType)->room_type_name }}
                        </small>
                    </div>
                    <div class="pull-right">
                        <span class="label" style="background-color:#2E86C1; padding:6px 10px; display:inline-block; margin-bottom:4px;">
                            <i class="fa fa-book"></i> Timetable ({{ $timetableCount }})
                        </span>
                        <span class="label" style="background-color:#C0392B; padding:6px 10px; display:inline-block; margin-bottom:4px;">
                            <i class="fa fa-pencil-square-o"></i> Examination ({{ $examCount }})
                        </span>
                        <a href="{{ route('room.view') }}" class="btn btn-default btn-sm">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                @if(count($events) === 0)
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> No timetable or examination has been scheduled for this room.
                    </div>
                @endif

                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script src="{{ asset('adminLTE/plugins/fullcalendar/lib/moment.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.js') }}"></script>
    <script type="text/javascript">
        var arrEvent = {!! json_encode($events) !!};

        $('#calendar').fullCalendar({
            defaultView: window.innerWidth <= 767 ? 'agendaDay' : 'agendaWeek',
            defaultDate: '{{ $defaultDate }}',
            header: {
                left: 'month,agendaWeek,agendaDay custom1',
                center: 'title',
                right: 'custom2 prevYear,prev,next,nextYear'
            },
            events: arrEvent,
            eventRender: function(eventObj, $el) {
                $el.popover({
                    html: true,
                    title: eventObj.title,
                    content: eventObj.description,
                    trigger: 'hover',
                    placement: 'top',
                    container: 'body'
                });
            }
        });
    </script>
@endsection
