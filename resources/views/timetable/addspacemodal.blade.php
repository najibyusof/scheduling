<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/treeview/treeview.css') }}">
<div class="row" style="overflow:scroll; height:300px;">
    <form id="sessionForm">
        <meta name="_token" content="{{ csrf_token() }}"/>
    	<input type="hidden" name="id" value="{{ encrypt($ttc->id) }}">
    	<div class="col-md-12">
			{!! $tree !!}
    	</div>
    </form>
</div>

