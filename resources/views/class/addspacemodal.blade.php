<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/treeview/treeview.css') }}">
<div class="row hope-modal-tree-box">
    <form id="sessionForm">
    	<input type="hidden" name="id" value="{{ encrypt($cc->id) }}">
    	<div class="col-md-12">
			{!! $tree !!}
    	</div>
    </form>
</div>
<script src="{{ asset('adminLTE/plugins/treeview/treeview.js') }}"></script>
