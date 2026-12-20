<!DOCTYPE html>
<html>
<head>
    <title>Class Scheduling System</title>
    <link rel="icon" type="image/png" href="{{ asset('images/scheduling_logo.png') }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icon fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">

    <!-- Plugin styles -->
    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/datatables/dataTables.bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/datepicker/datepicker3.css') }}">
    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/timepicker/bootstrap-timepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.css') }}">
    @yield('customCssImport')

    <!-- Application styles and scripts (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery 2.2.3 -->
    <script src="{{ asset('/adminLTE/plugins/jQuery/jquery-2.2.3.min.js') }}"></script>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var sessionRedirectStarted = false;
        window.redirectToLogin = function () {
            if (sessionRedirectStarted) {
                return;
            }
            sessionRedirectStarted = true;
            window.location.replace(@json(route('login')));
        };
        $(document).ajaxError(function (event, jqXHR) {
            if (jqXHR.status === 401 || jqXHR.status === 419) {
                window.redirectToLogin();
            }
        });
    </script>
    <script src="{{ asset('adminLTE/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/datatables/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ asset('adminLTE/js/delModal.js') }}"></script>
    <script src="{{ asset('/adminLTE/bootstrap/js/bootstrap.min.js') }}"></script>
    @yield('additionalJs')
    <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>
    <script src="{{ asset('adminLTE/js/app.min.js') }}"></script>
    <script src="{{ asset('adminLTE/js/demo.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/sweetalert2/sweetalert2-7.26.23.all.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/datepicker/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/timepicker/bootstrap-timepicker.js') }}"></script>
    <script src="{{ asset('js/moment.min.js') }}"></script>

    @yield('additionalHeadComponent')
</head>

<body class="hold-transition skin-blue sidebar-mini premium-ui hope-ui">
    <div class="wrapper">
        @include('adminLTE.layouts.mainHeader')
        @include('adminLTE.layouts.dynamicSidebar')
        <div class="sidebar-overlay" aria-hidden="true"></div>

        <!-- Main content wrapper -->
        <div class="content-wrapper">
            <!-- Hope-style gradient page banner -->
            <section class="content-header hope-page-banner">
                <div class="hope-banner-inner">
                    <div class="hope-breadcrumb-wrap">
                        {!! Breadcrumbs::render() !!}
                    </div>
                    <div class="hope-banner-title">
                        @hasSection('contentHeader')
                            @yield('contentHeader')
                        @else
                            <h1><span>Dashboard</span></h1>
                        @endif
                    </div>
                    <div class="hope-banner-motif" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </section>

            <!-- Main content -->
            <section class="content">
                @yield('content')
            </section>
        </div>

        @include('adminLTE.layouts.mainFooter')

        @yield('sideControl')
    </div>

    <script>
        document.addEventListener('click', function (event) {
            if (event.target.classList && event.target.classList.contains('sidebar-overlay')) {
                document.body.classList.remove('sidebar-open');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
