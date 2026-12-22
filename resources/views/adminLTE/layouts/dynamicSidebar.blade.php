<!-- Left side column. contains the sidebar -->
<aside class="main-sidebar">
    <section class="sidebar">
        <!-- Sidebar brand -->
        <a href="{{ url('/home') }}" class="sidebar-brand">
            <span class="sidebar-brand-logo">
                <img src="{{ asset('images/scheduling_logo.png') }}" alt="Class Scheduling">
            </span>
            <span class="sidebar-brand-text">
                <strong>Class Scheduling</strong>
                <span>Smart timetable workspace</span>
            </span>
        </a>

        <!-- Sidebar profile -->
        <div class="sidebar-profile">
            <div class="sidebar-profile-avatar">
                @if(File::exists("storage/". Auth::user()->id .".png"))
                    <img src="/storage/{{ Auth::user()->id }}.png" alt="User avatar">
                @else
                    <span>{{ strtoupper(mb_substr(trim(Auth::user()->name), 0, 1)) }}</span>
                @endif
            </div>
            <div class="sidebar-profile-info">
                <p title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</p>
                <span><i class="fa fa-circle"></i> Online · {{ strtoupper(optional(Auth::user()->rolesession)->name) }}</span>
            </div>
        </div>

        <!-- Sidebar menu -->
        <ul class="sidebar-menu">
            <li class="header">Main menu</li>
            <li class="dashboard-link {{ (Request::is('/') || Request::is('home')) ? 'active' : '' }}">
                <a href="{{ url('/home') }}" title="Dashboard">
                    <i class="fa fa-th-large"></i> <span>Dashboard</span>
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
                    @php
                        $exactActive = [];
                        $partialActive = [];
                        foreach($models as $index => $menuModel) {
                            $route = $menuModel->route;
                            $exactActive[$index] = $route ? Request::routeIs($route) : false;
                            $partialActive[$index] = $route && ($exactActive[$index] || (strpos($route, '.') !== false
                                ? Request::routeIs(explode('.', $route)[0].'.*')
                                : Request::segment(2) == $menuModel->sub_components));
                        }
                        $componentActive = in_array(true, $partialActive, true);
                        $hasExactActive = in_array(true, $exactActive, true);
                    @endphp
                    <li class="treeview {{ $componentActive ? 'active' : '' }}">
                        <a href="#" title="{{ $key }}">
                            <i class="fa {{ $models[0]->comp_icon }}"></i> <span>{{ $key }}</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            @foreach($models as $index => $model)
                                @if($model->route != '')
                                    @if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
                                        @php
                                            $modelActive = ($exactActive[$index] ?? false) || (!$hasExactActive && ($partialActive[$index] ?? false));
                                        @endphp
                                        <li class="{{ $modelActive ? 'active' : '' }}">
                                            <a href="{{ route($model->route) }}">
                                                <i class="fa {{ $model->icon }}"></i><span>{{ $model->sub_components_name }}</span>
                                            </a>
                                        </li>
                                    @endif
                                @endif
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
            @if(Auth::user()->rolesession && (int) Auth::user()->rolesession->id === 1)
                <li class="header">Administration</li>
                <li class="{{ Request::routeIs('configuration.*') ? 'active' : '' }}">
                    <a href="{{ route('configuration.view') }}" title="Configuration">
                        <i class="fa fa-cog"></i> <span>Configuration</span>
                    </a>
                </li>
            @endif
        </ul>

        <div class="sidebar-workspace-card">
            <i class="fa fa-calendar-check-o"></i>
            <div>
                <strong>Class Scheduling System</strong>
                <span>Plan. Organise. Publish.</span>
            </div>
        </div>
    </section>
</aside>
