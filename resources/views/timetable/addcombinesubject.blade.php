<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/listmaster/sol.css') }}">
<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($ttc->id) }}">    	
    	<div class="col-md-12" id="divCSubject">
            <label>Subject & Group</label>
    		<select id="cgroup" name="cgroup[]" multiple="multiple">
                @if ($ttc->combine_subject!=null)
                    @php $arr=explode(',',$ttc->combine_subject) @endphp
                @endif
                @foreach($subjects as $subject)
                    <option value="{{$subject->id}}"
                        @if ($ttc->combine_subject!=null)
                            @for ($a=0;$a<sizeof($arr);$a++)
                                {{$subject->id==$arr[$a]? 'selected':''}}
                            @endfor
                        @endif
                        >{{$subject->subject_code}} - {{$subject->subject_name}} - {{$subject->group_name}}
                    </option>
                @endforeach      
            </select>
    	</div>
    </form>
</div>
<script src="{{ asset('adminLTE/plugins/listmaster/sol.js') }}"></script>
<script type="text/javascript">
    $('#cgroup').searchableOptionList();
</script>