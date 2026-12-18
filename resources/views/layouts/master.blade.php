<!DOCTYPE html>
<html>
<head>
    <title>UiTM Scheduling</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ asset('/adminLTE/bootstrap/css/bootstrap.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css') }}">

    <style>
        .swal2-popup {
            font-size: 1.6rem !important;
        }

        .btn-edt-add {
            height: 32px;
            padding: 5px 12px;
            font-size: 14px;
            border-radius: 1px !important;
        }

    </style>
    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/toastr/toastr.min.css') }}">
    @yield('customCssImport')
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('/adminLTE/css/AdminLTE.min.css') }}">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ asset('/adminLTE/css/skins/_all-skins.min.css') }}">

    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/datatables/dataTables.bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/toastr/toastr.min.css') }}">

    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/datepicker/datepicker3.css') }}">

    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/timepicker/bootstrap-timepicker.min.css') }}">

    <link rel="stylesheet" href="{{ asset('adminLTE/plugins/fullcalendar/fullcalendar.css') }}">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- jQuery 2.2.3 -->
    <script src="{{ asset('/adminLTE/plugins/jQuery/jquery-2.2.3.min.js') }}"></script>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    <script src="{{ asset('adminLTE/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('adminLTE/plugins/datatables/dataTables.bootstrap.min.js') }}"></script>
    <!-- Delete Modal Js-->
    <script src="{{ asset('adminLTE/js/delModal.js') }}"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="{{ asset('/adminLTE/bootstrap/js/bootstrap.min.js') }}"></script>
    @yield('additionalJs')
    <!-- Slimscroll -->
    <script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
    <!-- FastClick -->
    <script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('adminLTE/js/app.min.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('adminLTE/js/demo.js') }}"></script>

    <!-- Sweetalert2 -->
    <script src="{{ asset('adminLTE/plugins/sweetalert2/sweetalert2-7.26.23.all.min.js') }}"></script>

    <!-- toastr -->
    <script src="{{ asset('adminLTE/plugins/toastr/toastr.min.js') }}"></script>

    <script src="{{ asset('adminLTE/plugins/datepicker/bootstrap-datepicker.js') }}"></script>

    <script src="{{ asset('adminLTE/plugins/timepicker/bootstrap-timepicker.js') }}"></script>

    <script src="{{ asset('js/moment.min.js') }}"></script>

    <!-- Optional: include a polyfill for ES6 Promises for IE11 and Android browser -->
<!--<script src="https://cdn.jsdelivr.net/npm/promise-polyfill"></script>-->

@yield('additionalHeadComponent')
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
@include('adminLTE.layouts.mainHeader')

@include('adminLTE.layouts.dynamicSidebar')

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
            	{{ Breadcrumbs::render() }}
                @yield('contentHeader')
            </section>

            <!-- Main content -->
            <section class="content">
                @yield('content')
            </section>

        </div>

@include('adminLTE.layouts.mainFooter')

@yield('sideControl')


    </div>
@yield('scripts')
</body>
</html>

