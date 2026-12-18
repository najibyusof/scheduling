
<!-- Left side column. contains the sidebar -->
<aside class="main-sidebar">
	<!-- sidebar: style can be found in sidebar.less -->
	<section class="sidebar">
		<!-- Sidebar user panel -->
		<div class="hidden user-panel">
			<div class="pull-left image">
				<img src="/adminLTE/img/user2-160x160.jpg" class="img-circle" alt="User Image">
			</div>
			<div class="pull-left info">
				<p>Alexander Pierce</p>
				<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
			</div>
        </div>
		<!-- sidebar menu: : style can be found in sidebar.less -->
		<ul class="sidebar-menu">
			<li class="header">Welcome, {{ Auth::user()->name }}</li>
			<li class="{{ (Request::segment(1) == 'home') ? 'active' : '' }}">
				<a href="{{ url('/home') }}">
					<i class="fa fa-circle"></i> <span>Dashboard</span>
				</a>
            </li>
            @foreach($componentsKey as $key)
                @php $models = $components[$key]; $can = false; @endphp
                @foreach($models as $model)
                    @if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
                        @php $can = true; @endphp
                    @endif
                @endforeach
                @if($can == true)
                <li class="treeview
                    @foreach($models as $model)
                        {{ (Request::segment(2) == $model->sub_components) ? 'active' : '' }}
                    @endforeach
                    ">
                    <a href="#">
                        <i class="fa {{ $models[0]->comp_icon }}"></i> <span>{{ $key }}</span>
                        <span class="pull-right-container">
                            <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                    @foreach($models as $model)
                        @if($model->route != '')
                            @if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
                            <li class="{{ (Request::segment(2) == $model->sub_components) ? 'active' : '' }}">
                                <a href="{{ route($model->route) }}">
                                    <i class="fa {{ $model->icon }}"></i>{{ $model->sub_components_name }}
                                </a>
                            </li>
                            @endif
                        @endif
                    @endforeach
                    </ul>
                </li>
                @endif
            @endforeach
	</section>
	<!-- /.sidebar -->
</aside>
