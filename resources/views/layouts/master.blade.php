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
    <style type="text/css">
        table.dataTable th.dt-actions-column,
        table.dataTable td.dt-actions-column,
        .dataTables_wrapper th.dt-actions-column,
        .dataTables_wrapper td.dt-actions-column {
            text-align: right !important;
            white-space: nowrap;
        }
        .dt-icon-action {
            padding-left: 8px;
            padding-right: 8px;
        }
        .dt-icon-action i {
            margin: 0;
            line-height: 1.4;
        }
        body.premium-ui.hope-ui .hope-user-actions .hope-user-action.dt-icon-action {
            padding-left: 9px;
            padding-right: 9px;
            width: auto;
            min-width: 0;
        }
    </style>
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

    <script type="text/javascript">
        (function ($) {
            'use strict';

            function normalizeText(value) {
                return $.trim((value || '').replace(/\u00a0/g, ' ').replace(/\s+/g, ' '));
            }

            function getActionKind(el) {
                if (!el || !el.tagName) {
                    return null;
                }
                var tag = el.tagName.toLowerCase();
                if (tag !== 'button' && tag !== 'a') {
                    return null;
                }
                var existing = el.getAttribute('data-dt-action');
                if (existing === 'edit' || existing === 'delete') {
                    return existing;
                }
                var lower = normalizeText(el.textContent || el.innerText || '').toLowerCase();
                if (lower === 'edit') {
                    return 'edit';
                }
                if (lower === 'delete') {
                    return 'delete';
                }
                return null;
            }

            function cellHasAction(cell) {
                var controls = cell.querySelectorAll('button, a');
                for (var i = 0; i < controls.length; i++) {
                    if (getActionKind(controls[i])) {
                        return true;
                    }
                }
                return false;
            }

            function findActionColumn(table) {
                var rows = [];
                var bodyRows = table.querySelectorAll('tbody > tr');
                for (var r = 0; r < bodyRows.length; r++) {
                    var tr = bodyRows[r];
                    if (tr.classList.contains('child') || tr.querySelector('.dataTables_empty')) {
                        continue;
                    }
                    rows.push(tr);
                }
                if (!rows.length) {
                    return -1;
                }

                var counts = {};
                for (var i = 0; i < rows.length; i++) {
                    var cells = rows[i].children;
                    for (var c = 0; c < cells.length; c++) {
                        if (cells[c].tagName !== 'TD') {
                            continue;
                        }
                        if (cellHasAction(cells[c])) {
                            counts[c] = (counts[c] || 0) + 1;
                        }
                    }
                }

                var bestIndex = -1;
                var bestCount = 0;
                for (var key in counts) {
                    if (!counts.hasOwnProperty(key)) {
                        continue;
                    }
                    var idx = parseInt(key, 10);
                    if (counts[key] > bestCount || (counts[key] === bestCount && idx > bestIndex)) {
                        bestCount = counts[key];
                        bestIndex = idx;
                    }
                }
                if (bestIndex >= 0) {
                    return bestIndex;
                }

                // When no edit/delete buttons are visible, use the Action header only
                // if the body cells contain no unrelated text.
                var headerCells = table.querySelectorAll('thead tr:last-child th');
                for (var h = 0; h < headerCells.length; h++) {
                    if (!/^actions?$/i.test(normalizeText(headerCells[h].textContent))) {
                        continue;
                    }
                    var hasTextContent = false;
                    for (var r2 = 0; r2 < rows.length; r2++) {
                        var cell = rows[r2].children[h];
                        if (cell && normalizeText(cell.textContent) !== '' && !cellHasAction(cell)) {
                            hasTextContent = true;
                            break;
                        }
                    }
                    if (!hasTextContent) {
                        return h;
                    }
                }
                return -1;
            }

            function applyIconAction(el, kind) {
                if (el.getAttribute('data-dt-action') === kind && el.classList.contains('dt-icon-action')) {
                    return;
                }
                var text = normalizeText(el.textContent || el.innerText || '');
                var label = /^(edit|delete)$/i.test(text) ? text : (kind === 'edit' ? 'Edit' : 'Delete');
                label = label.charAt(0).toUpperCase() + label.slice(1).toLowerCase();
                if (!el.getAttribute('title')) {
                    el.setAttribute('title', label);
                }
                el.setAttribute('aria-label', el.getAttribute('title') || label);
                el.setAttribute('data-dt-action', kind);
                el.classList.add('dt-icon-action');
                var icon = kind === 'edit' ? 'fa-pencil' : 'fa-trash';
                el.innerHTML = '<i class="fa ' + icon + '" aria-hidden="true"></i>';
            }

            function enhanceTable(table) {
                if (!table || !table.tagName) {
                    return;
                }
                var actionIndex = findActionColumn(table);
                if (actionIndex < 0) {
                    return;
                }

                var headerCells = table.querySelectorAll('thead tr:last-child th');
                for (var h = 0; h < headerCells.length; h++) {
                    headerCells[h].classList.toggle('dt-actions-column', h === actionIndex);
                }
                var rows = table.querySelectorAll('tbody > tr');
                for (var r = 0; r < rows.length; r++) {
                    var tr = rows[r];
                    if (tr.classList.contains('child')) {
                        continue;
                    }
                    var cells = tr.children;
                    for (var c = 0; c < cells.length; c++) {
                        var cell = cells[c];
                        if (cell.tagName !== 'TD') {
                            continue;
                        }
                        var isAction = c === actionIndex;
                        cell.classList.toggle('dt-actions-column', isAction);
                        if (!isAction) {
                            continue;
                        }
                        var controls = cell.querySelectorAll('button, a');
                        for (var i = 0; i < controls.length; i++) {
                            if (controls[i].closest('.dropdown-menu')) {
                                continue;
                            }
                            var kind = getActionKind(controls[i]);
                            if (kind) {
                                applyIconAction(controls[i], kind);
                            }
                        }
                    }
                }
            }

            function enhanceAll() {
                var tables = document.querySelectorAll('table.dataTable, .dataTables_wrapper table');
                for (var i = 0; i < tables.length; i++) {
                    enhanceTable(tables[i]);
                }
            }

            $(document).ready(function () {
                enhanceAll();
                setTimeout(enhanceAll, 0);
            });

            $(document).on('init.dt draw.dt', 'table.dataTable', function () {
                enhanceTable(this);
            });
        })(jQuery);
    </script>
</body>
</html>
