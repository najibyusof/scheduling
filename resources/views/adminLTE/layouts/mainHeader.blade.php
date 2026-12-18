<header class="main-header">
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button -->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button" title="Toggle navigation">
            <span class="sr-only">Toggle navigation</span>
        </a>

        <!-- Compact brand for mobile -->
        <a href="{{ url('/home') }}" class="mobile-brand">
            <img src="{{ asset('images/scheduling_logo.png') }}" width="32" height="32" alt="Class Scheduling">
            <span>Class Scheduling</span>
        </a>

        <!-- Menu search -->
        <div class="hope-top-search">
            <i class="fa fa-search" aria-hidden="true"></i>
            <input type="search" id="sidebarMenuSearch" placeholder="Search menu..." autocomplete="off" aria-label="Search menu">
        </div>

        <div class="header-context">
            <div class="header-context-item">
                <span class="header-context-icon"><i class="fa fa-shield"></i></span>
                <span class="header-context-text">
                    <span class="header-context-label">Role</span>
                    <strong>{{ strtoupper(optional(Auth::user()->rolesession)->name) }}</strong>
                </span>
            </div>
            <div class="header-context-item">
                <span class="header-context-icon"><i class="fa fa-map-marker"></i></span>
                <span class="header-context-text">
                    <span class="header-context-label">Campus</span>
                    <strong>{{ optional(Auth::user()->campussession)->name }}</strong>
                </span>
            </div>
        </div>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="header-date hidden-xs">
                    <span><i class="fa fa-calendar-o"></i>{{ now()->format('D, d M Y') }}</span>
                </li>
                <!-- User Account -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <img @if(File::exists("storage/". Auth::user()->id .".png")) src="/storage/{{ Auth::user()->id }}.png" @else src="/images/default.jpg" @endif class="user-image" alt="User avatar">
                        <span class="user-menu-name hidden-xs">{{ Auth::user()->name }}</span>
                        <i class="fa fa-angle-down user-menu-caret hidden-xs"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img @if(File::exists("storage/". Auth::user()->id .".png")) src="/storage/{{ Auth::user()->id }}.png" @else src="/images/default.jpg" @endif class="img-circle" alt="User avatar">
                            <div class="user-header-info">
                                <p>{{ Auth::user()->name }}</p>
                                <span>{{ strtoupper(optional(Auth::user()->rolesession)->name) }} · {{ optional(Auth::user()->campussession)->name }}</span>
                            </div>
                        </li>
                        <li class="user-role-switcher">
                            <div class="user-role-title">Switch workspace</div>
                            <ul class="user-role-list">
                                @foreach (Auth::user()->userrole as $ur)
                                    @if ($ur->roles->id==Auth::user()->rolesession->id && $ur->campus->id==Auth::user()->campussession->id)
                                        <li class="user-role-item active">
                                            <span>{{ strtoupper($ur->roles->name) }} - {{ strtoupper(optional($ur->campus)->name) }}</span>
                                            <span class="fa fa-check"></span>
                                        </li>
                                    @else
                                        <li class="user-role-item">
                                            <a href="#" data-role="{{$ur->roles->id}}" data-campus="{{$ur->campus->id}}" data-id="{{Auth::user()->users_id}}" class="changerole">{{ strtoupper($ur->roles->name) }} - {{ strtoupper($ur->campus->name) }}</a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </li>
                        <!-- Menu Footer -->
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="{{ route('edituserprofile',encrypt(Auth::user()->users_id)) }}" class="btn btn-default btn-flat"><i class="fa fa-user-o"></i> Profile</a>
                            </div>
                            <div class="pull-right">
                                <a href="/logout" class="btn btn-default btn-flat"><i class="fa fa-sign-out"></i> Sign out</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
<script type="text/javascript">
    // Filter sidebar menu from the top search box
    (function () {
        var input = document.getElementById('sidebarMenuSearch');
        if (!input) return;

        input.addEventListener('input', function () {
            var query = input.value.trim().toLowerCase();
            var menu = document.querySelector('.sidebar-menu');
            if (!menu) return;

            var items = menu.querySelectorAll(':scope > li');
            items.forEach(function (li) {
                if (li.classList.contains('header')) {
                    li.style.display = query ? 'none' : '';
                    return;
                }

                if (li.classList.contains('treeview')) {
                    var childLinks = li.querySelectorAll('.treeview-menu li');
                    var anyChild = false;
                    childLinks.forEach(function (child) {
                        var match = !query || child.textContent.toLowerCase().indexOf(query) !== -1;
                        child.style.display = match ? '' : 'none';
                        if (match) anyChild = true;
                    });
                    var parentLink = li.querySelector(':scope > a');
                    var parentMatch = !query || (parentLink && parentLink.textContent.toLowerCase().indexOf(query) !== -1);
                    li.style.display = (anyChild || parentMatch) ? '' : 'none';
                    li.classList.toggle('search-open', !!query && (anyChild || parentMatch));
                } else {
                    li.style.display = (!query || li.textContent.toLowerCase().indexOf(query) !== -1) ? '' : 'none';
                }
            });
        });
    })();

    $('body').on('click', '.changerole', function (event) {
        var role = $(this).data("role");
        var campus = $(this).data("campus");
        var id = $(this).data("id");

        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3a57e8',
            cancelButtonColor: '#c03221',
            confirmButtonText: 'Yes, change it!'
        }).then((result) => {
            if (result.value == true) {
                $.ajax({
                    url: '{{ route('user.changeRole') }}',
                    data: {
                        "id": id,
                        "role": role,
                        "campus": campus
                    },
                    dataType: 'JSON',
                    type: 'POST',
                    success: function (response) {
                        window.location.href = '{{ route('home') }}';
                    },
                    error: function (response) {
                        toastr.error('Role not change. Please contact administrator for further assistance.', 'Error!');
                    }
                });
            }
        }).catch(function () {
            toastr.error('Role not change.', 'Canceled!');
        });
    });
</script>
