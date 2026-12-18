<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/treeview/treeview.css') }}">
<div class="row">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($etc->examination_course_id) }}">
    	<div class="col-md-12">    		
			{!! $tree !!}    		
    	</div>
    </form>
</div>
<script src="{{ asset('adminLTE/plugins/treeview/treeview.js') }}"></script>
