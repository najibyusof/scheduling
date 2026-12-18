<link rel="stylesheet" href="{{ asset('/adminLTE/plugins/treeview/treeview.css') }}">

<form id="sessionForm">
	<div class="row">
		<div class="col-md-12">
			<div class="form-group">
		        <label for="">Role</label>
		        <select id="role" name="role" class="form-control">
		            <option>Select Role</option>
		            @foreach($roles as $role)
		                <option value="{{ $role->id }}">{{ $role->name }}</option>
		            @endforeach
		        </select>
		    </div>
		    <div class="form-group">
		    	<label for="">State - Campus - Department</label>
		    	<div class="col-md-12">         
                    {!! $tree !!}           
                </div>
		    </div>
		</div>
	</div>
</form>

<script src="{{ asset('adminLTE/plugins/treeview/treeview.js') }}"></script>