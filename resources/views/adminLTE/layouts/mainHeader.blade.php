<header class="main-header">
    <!-- Logo -->
    <a href="/" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><img src="{{ asset('images/UiTM_logo.png') }}" height="32" width="30"></span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-md"><img src="{{ asset('images/uitm_logo_v2.png') }}" height="45" width="120"></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
        <div style="float: left; padding-top: 5px; color: white">ROLE : {{ strtoupper(optional(Auth::user()->rolesession)->name) }}<br>CAMPUS : {{ optional(Auth::user()->campussession)->name }}</div>
        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li></li>
                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img @if(File::exists("storage/". Auth::user()->id .".png")) src="/storage/{{ Auth::user()->id }}.png" @else src="/images/default.jpg" @endif  class="user-image">
                        <span class="hidden-xs">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img @if(File::exists("storage/". Auth::user()->id .".png")) src="/storage/{{ Auth::user()->id }}.png" @else src="/images/default.jpg" @endif  class="img-circle">
                            <p>
                                {{ Auth::user()->name }}
                            </p>
                        </li>
                        <!-- Menu Footer-->
                        <li style="background-color: lightblue">
                            <ul style="list-style-type:none">
                                @foreach (Auth::user()->userrole as $ur)
                                    <li style="padding-top: 5px; padding-bottom: 5px">
                                        @if ($ur->roles->id==Auth::user()->rolesession->id && $ur->campus->id==Auth::user()->campussession->id)
                                            <b>{{strtoupper($ur->roles->name)}} - {{strtoupper(optional($ur->campus)->name)}}</b>
                                            <span class="fa fa-check" style="margin-left: 5px; color: green"></span>
                                        @else
                                            <a href="#" data-role="{{$ur->roles->id}}" data-campus="{{$ur->campus->id}}" data-id="{{Auth::user()->users_id}}" class="changerole">{{strtoupper($ur->roles->name)}} - {{strtoupper($ur->campus->name)}}</a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                        <li class="user-footer" style="background-color: lightgrey">
                            <div class="pull-left">
                                <a href="{{ route('edituserprofile',encrypt(Auth::user()->users_id)) }}" class="btn btn-default btn-flat">Profile</a>
                            </div>
                            <div class="pull-right">
                                <a href="/logout" class="btn btn-default btn-flat">Sign out</a>
                            </div>
                        </li>
                    </ul>
                </li>
                <!-- Control Sidebar Toggle Button -->
                <li class="hidden">
                    <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                </li>
            </ul>
        </div>
    </nav>
</header>
<script type="text/javascript">

    $('body').on('click','.changerole',function(event){
        var role = $(this).data("role");
        var campus = $(this).data("campus");
        var id = $(this).data("id");

        swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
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
                        dataType:'JSON',
                        type:'POST',
                        success: function(response) {
                            window.location.href = '{{ route('home') }}';
                        },
                        error: function(response) {
                            toastr.error('Role not change. Please contact administrator for further assistance.', 'Error!');
                        }
                    });
                }
            }).catch(function(){
                toastr.error('Role not change.', 'Canceled!');
            })
    });
</script>
