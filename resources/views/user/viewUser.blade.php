@extends('layouts.master')
@section('contentHeader')
@php
    $totalRoles = $role->count();
    $totalCampuses = $campuses->count();
    $directoryStats = $userStats ?? ['total' => 0, 'active' => 0, 'inactive' => 0, 'roles' => $totalRoles];
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-users"></i> Users</span></h1>
    <p class="hope-page-subtitle">Find people, review role access and manage account status from one clear directory.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-address-book-o"></i>User directory</span>
        <span id="bannerActiveCount"><i class="fa fa-check-circle"></i>{{ number_format($directoryStats['active']) }} active</span>
        <span><i class="fa fa-tags"></i>{{ $totalRoles }} {{ $totalRoles === 1 ? 'role' : 'roles' }}</span>
    </div>
</div>
@endsection
@section('content')
@php
    $currentStatus = (string) request('status', '');
    $advancedFilterCount = count(array_filter([
        request('campus'),
        request('department'),
        request('grade'),
    ], function ($value) {
        return $value !== null && $value !== '';
    }));
    $hasAdvancedFilters = $advancedFilterCount > 0;
    $canBulkStatus = auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components);
    $canBulkDelete = auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components);
    $canBulkSelect = $canBulkStatus || $canBulkDelete;
    $selectedRole = (string) request('role', '');
@endphp
@if(auth()->user()->rolesession->hasPermissionTo('view-'.$model->sub_components))
<div class="hope-role-page hope-user-directory">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif

    <div id="divSync" class="hope-user-sync-banner" style="display:none">
        <button type="button" class="btn btn-default btn-lrg ajax" title="Redirecting">
            <i class="fa fa-spin fa-refresh"></i>&nbsp; Synchronization process in progress, please wait...
        </button>
    </div>

    <section class="hope-user-stats" aria-label="User summary">
        <article class="hope-user-stat-card is-total">
            <span class="hope-user-stat-icon"><i class="fa fa-users"></i></span>
            <div class="hope-user-stat-body">
                <span class="hope-user-stat-label">Total users</span>
                <strong>{{ number_format($directoryStats['total']) }}</strong>
                <small>Accounts in your scope</small>
            </div>
        </article>
        <article class="hope-user-stat-card is-active">
            <span class="hope-user-stat-icon"><i class="fa fa-check-circle"></i></span>
            <div class="hope-user-stat-body">
                <span class="hope-user-stat-label">Active users</span>
                <strong>{{ number_format($directoryStats['active']) }}</strong>
                <small>Status is active</small>
            </div>
        </article>
        <article class="hope-user-stat-card is-inactive">
            <span class="hope-user-stat-icon"><i class="fa fa-minus-circle"></i></span>
            <div class="hope-user-stat-body">
                <span class="hope-user-stat-label">Inactive users</span>
                <strong>{{ number_format($directoryStats['inactive']) }}</strong>
                <small>Access is paused</small>
            </div>
        </article>
        <article class="hope-user-stat-card is-roles">
            <span class="hope-user-stat-icon"><i class="fa fa-shield"></i></span>
            <div class="hope-user-stat-body">
                <span class="hope-user-stat-label">System roles</span>
                <strong>{{ number_format($totalRoles) }}</strong>
                <small>{{ $totalCampuses }} {{ $totalCampuses === 1 ? 'campus' : 'campuses' }} in view</small>
            </div>
        </article>
    </section>

    <div class="box hope-role-card hope-user-card hope-user-directory-card">
        <div class="box-header hope-card-head hope-user-directory-head">
            <div>
                <h3 class="box-title"><i class="fa fa-list-ul"></i> User directory</h3>
                <p class="hope-card-subtitle">Search by name or Staff ID, filter by role and status, and keep accounts up to date.</p>
            </div>
            <div class="hope-head-actions">
                @if(auth()->user()->rolesession->hasPermissionTo('create-'.$model->sub_components))
                    <a href="{{ route('createuser') }}" class="btn btn-primary btn-edt-add">
                        <i class="fa fa-plus"></i> Add user
                    </a>
                    @if(integrationEnabled('integration_data_sync_enabled'))
                    <a href="#" onclick="syncData()" class="btn btn-default btn-edt-add btn-sync">
                        <i class="fa fa-refresh"></i> Synchronize data
                    </a>
                    @endif
                @endif
                <div id="button" class="hope-export-actions"></div>
            </div>
        </div>

        <div class="hope-user-toolbar">
            <form id="search-form" name="search-form" method="post" action="{{ route('viewuser') }}">
                {{ csrf_field() }}
                <div class="hope-user-toolbar-row">
                    <div class="hope-user-tool-field hope-user-tool-search">
                        <label for="fullname">Name</label>
                        <i class="fa fa-search"></i>
                        <input type="text" class="form-control" id="fullname" name="fullname"
                            value="{{ request('fullname') }}" placeholder="Search by full name" autocomplete="off">
                    </div>
                    <div class="hope-user-tool-field hope-user-tool-search">
                        <label for="staffid">Staff ID</label>
                        <i class="fa fa-barcode"></i>
                        <input type="text" class="form-control" id="staffid" name="staffid"
                            value="{{ request('staffid') }}" placeholder="Search Staff ID" autocomplete="off">
                    </div>
                    <div class="hope-user-tool-field hope-user-tool-select">
                        <label for="role">Role</label>
                        <select id="role" class="form-control" name="role">
                            <option value="">All roles</option>
                            @foreach($role as $roleOption)
                                <option value="{{ $roleOption->id }}" {{ (string) request('role') === (string) $roleOption->id ? 'selected' : '' }}>{{ $roleOption->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="hope-user-tool-field hope-user-tool-segment">
                        <span class="hope-user-tool-label">Status</span>
                        <div class="hope-user-status-filter" role="group" aria-label="Filter by account status">
                            <button type="button" data-status="" class="{{ $currentStatus === '' ? 'is-active' : '' }}">All</button>
                            <button type="button" data-status="Y" class="{{ $currentStatus === 'Y' ? 'is-active' : '' }}">Active</button>
                            <button type="button" data-status="N" class="{{ $currentStatus === 'N' ? 'is-active' : '' }}">Inactive</button>
                        </div>
                        <select id="status" name="status" class="hope-hidden-control" tabindex="-1" aria-hidden="true">
                            <option value="" {{ $currentStatus === '' ? 'selected' : '' }}>All statuses</option>
                            <option value="Y" {{ $currentStatus === 'Y' ? 'selected' : '' }}>Active</option>
                            <option value="N" {{ $currentStatus === 'N' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="hope-user-toolbar-buttons">
                        <button class="btn btn-default hope-user-more-filters" type="button" data-toggle="collapse"
                            data-target="#advancedFilters" aria-controls="advancedFilters"
                            aria-expanded="{{ $hasAdvancedFilters ? 'true' : 'false' }}">
                            <i class="fa fa-sliders"></i> Filters
                            @if($advancedFilterCount > 0)
                                <span class="hope-user-filter-count">{{ $advancedFilterCount }}</span>
                            @endif
                        </button>
                        <button class="btn btn-primary goSearch" type="button">
                            <i class="fa fa-search"></i> Search
                        </button>
                        <a href="{{ route('viewuser') }}" role="button" class="btn btn-default hope-user-reset" title="Reset filters">
                            <i class="fa fa-repeat"></i><span>Reset</span>
                        </a>
                    </div>
                </div>

                <div id="advancedFilters" class="collapse {{ $hasAdvancedFilters ? 'in' : '' }} hope-user-advanced">
                    <div class="hope-user-advanced-grid">
                        <div class="form-group">
                            <label for="campus">Campus</label>
                            <select id="campus" class="form-control" name="campus">
                                @if(auth()->user()->rolesession->id == 1)
                                    <option value="">All campuses</option>
                                @endif
                                @foreach($campuses as $campusOption)
                                    <option value="{{ $campusOption->id }}" {{ (string) request('campus') === (string) $campusOption->id ? 'selected' : '' }}>{{ $campusOption->code }} - {{ $campusOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="department">Faculty</label>
                            <select id="department" class="form-control" name="department">
                                @if(auth()->user()->rolesession->id == 1 || !$userrole->department_id)
                                    <option value="">All faculties</option>
                                @endif
                                @foreach($departments as $departmentOption)
                                    <option value="{{ $departmentOption->id }}" {{ (string) request('department') === (string) $departmentOption->id ? 'selected' : '' }}>{{ $departmentOption->code }} - {{ $departmentOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="grade">Grade</label>
                            <input type="text" class="form-control" id="grade" name="grade"
                                value="{{ request('grade') }}" placeholder="e.g. DM45" autocomplete="off">
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="box-body hope-user-directory-body">
            <div class="hope-user-role-strip" aria-label="Filter by role">
                <span class="hope-user-role-strip-label"><i class="fa fa-tags"></i> Roles</span>
                <div class="hope-user-role-chips" role="group" aria-label="Quick role filters">
                    <button type="button" class="hope-user-role-chip {{ $selectedRole === '' ? 'is-active' : '' }}" data-role="" aria-pressed="{{ $selectedRole === '' ? 'true' : 'false' }}">
                        <span class="hope-user-role-chip-name">All roles</span>
                        <span class="hope-user-role-chip-count">{{ number_format($roleCountTotal ?? $directoryStats['total']) }}</span>
                    </button>
                    @foreach($role as $roleOption)
                        <button type="button" class="hope-user-role-chip {{ $selectedRole === (string) $roleOption->id ? 'is-active' : '' }}" data-role="{{ $roleOption->id }}" aria-pressed="{{ $selectedRole === (string) $roleOption->id ? 'true' : 'false' }}">
                            <span class="hope-user-role-chip-name">{{ $roleOption->name }}</span>
                            <span class="hope-user-role-chip-count">{{ number_format($roleCounts[$roleOption->id] ?? 0) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
            @if($canBulkSelect)
            <div id="bulkActionBar" class="hope-user-bulk-bar" hidden aria-live="polite">
                <div class="hope-user-bulk-info">
                    <span class="hope-user-bulk-icon"><i class="fa fa-check-square-o"></i></span>
                    <span><strong id="bulkSelectedCount">0</strong> selected</span>
                    <button type="button" class="hope-user-bulk-match" id="bulkSelectMatchingBtn" hidden>
                        <i class="fa fa-users"></i> Select all matching
                    </button>
                    <span class="hope-user-bulk-all-note" id="bulkAllMatchingNote" hidden>
                        <i class="fa fa-check-circle"></i> All matching users selected
                    </span>
                </div>
                <div class="hope-user-bulk-actions">
                    @if($canBulkStatus)
                    <button type="button" class="hope-user-bulk-btn is-activate" id="bulkActivateBtn"><i class="fa fa-check-circle"></i> Activate</button>
                    <button type="button" class="hope-user-bulk-btn is-deactivate" id="bulkDeactivateBtn"><i class="fa fa-ban"></i> Deactivate</button>
                    @endif
                    @if($canBulkDelete)
                    <button type="button" class="hope-user-bulk-btn is-delete" id="bulkDeleteBtn"><i class="fa fa-trash"></i> Delete</button>
                    @endif
                    <button type="button" class="hope-user-bulk-clear" id="bulkClearBtn"><i class="fa fa-times"></i> Clear</button>
                </div>
            </div>
            @endif
            <div class="table-responsive">
                <table id="result" class="table table-hover hope-role-table hope-user-directory-table" width="100%"></table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')
    <style type="text/css">
        .dt-button-collection a.buttons-columnVisibility:before,
        .dt-button-collection a.buttons-columnVisibility.active span:before {
            display: block;
            position: absolute;
            top: 1.2em;
            left: 0;
            width: 12px;
            height: 12px;
            box-sizing: border-box;
        }

        .dt-button-collection a.buttons-columnVisibility:before {
            content: ' ';
            margin-top: -6px;
            margin-left: 10px;
            border: 1px solid black;
            border-radius: 3px;
        }

        .dt-button-collection a.buttons-columnVisibility.active span:before {
            color: red;
            content: '\2714';
            margin-top: -11px;
            margin-left: 12px;
            text-align: center;
            text-shadow: 1px 1px #DDD, -1px -1px #DDD, 1px -1px #DDD, -1px 1px #DDD;
        }

        .dt-button-collection a.buttons-columnVisibility span {
            margin-left: 20px;
        }

        .thcustom {
            text-align: center;
            vertical-align: top;
        }
    </style>

    <script type="text/javascript">
        function escapeHtml(value) {
            return $('<div>').text(value === null || value === undefined ? '' : value).html();
        }

        $("#divSync").hide();

        function syncData() {
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, synchronize it!'
            }).then((result) => {
                if (result.value == true) {
                    $("#divSync").show();
                    $.ajax({
                        url: '{{ route('syncuser') }}',
                        dataType: 'JSON',
                        type: 'POST',
                        success: function(response) {
                            if (response.success) {
                                if (response.datacount > 0) {
                                    toastr.success(response.message, "Success!");
                                } else {
                                    toastr.info(response.message, "Info!");
                                }
                            } else {
                                toastr.error(response.message, "Error!");
                            }
                            $("#divSync").hide();
                        },
                        error: function(response) {
                            console.log(response);
                            toastr.error('Error while synchronizing data!.', 'Error!');
                            $("#divSync").hide();
                        }
                    });
                }
            });
        }

        $(document).ready(function() {
            if ($("#hidStatus").val() != "-") {
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            var currentUserId = '{{ (string) Auth::user()->users_id }}';
            var selectedUsers = new Set();
            var bulkBusy = false;
            var matchingBusy = false;
            var allMatchingActive = false;
            var lastFilterSignature = '';

            function getDirectoryFilters() {
                return {
                    searchbyfullname: $("#fullname").val(),
                    searchbystaffid: $("#staffid").val(),
                    searchbycampus: $("#campus").val(),
                    searchbygrade: $("#grade").val(),
                    searchbystatus: $("#status").val(),
                    searchbyrole: $("#role").val(),
                    searchbyfaculty: $("#department").val()
                };
            }

            function syncSelectionUi() {
                var count = selectedUsers.size;
                $('#bulkSelectedCount').text(count.toLocaleString());
                $('#bulkActionBar').prop('hidden', count === 0);
                $('#bulkSelectMatchingBtn').prop('hidden', count === 0 || allMatchingActive);
                $('#bulkAllMatchingNote').prop('hidden', count === 0 || !allMatchingActive);
                $('#result tbody .hope-user-row-check:not(:disabled)').each(function() {
                    this.checked = selectedUsers.has(String($(this).attr('data-key')));
                });
                var $selectable = $('#result tbody .hope-user-row-check:not(:disabled)');
                var checkedCount = $selectable.filter(':checked').length;
                var $selectAll = $('#selectAllUsers');
                if ($selectAll.length) {
                    $selectAll.prop('disabled', $selectable.length === 0)
                        .prop('checked', $selectable.length > 0 && checkedCount === $selectable.length)
                        .prop('indeterminate', checkedCount > 0 && checkedCount < $selectable.length);
                }
            }

            function setSelectedUser(checkbox) {
                var key = String($(checkbox).attr('data-key'));
                if (checkbox.checked) {
                    selectedUsers.add(key);
                } else {
                    selectedUsers.delete(key);
                }
            }

            var table = $('#result').DataTable({
                "serverMethod": "post",
                "serverSide": true,
                "processing": true,
                "responsive": true,
                "ordering": true,
                "paging": true,
                "info": true,
                "searching": true,
                "pageLength": 10,
                "order": [[ {{ $canBulkSelect ? 1 : 0 }}, "asc" ]],
                "pagingType": "full_numbers",
                "lengthMenu": [10, 25, 50, 75, 100],
                "language": {
                    "emptyTable": "No users found",
                    "zeroRecords": "No users match these filters",
                    "paginate": {
                        "next": ">",
                        "previous": "<"
                    }
                },
                "ajax": {
                    "url": "{{ route('user.listuser') }}",
                    "data": function(d) {
                        d.src = "datatable";
                        $.extend(d, getDirectoryFilters());
                    },
                    "dataSrc": "data"
                },
                "columns": [
                    @if($canBulkSelect)
                    {
                        "data": null,
                        "title": '<input type="checkbox" id="selectAllUsers" class="hope-user-check" title="Select all users on this page" aria-label="Select all users on this page">',
                        "orderable": false,
                        "searchable": false,
                        "className": "not-export-col hope-user-select-cell",
                        "width": "44px",
                        "render": function(data, type, row) {
                            if (type !== 'display') {
                                return '';
                            }
                            var key = String(row.users_id);
                            var isSelf = key === currentUserId;
                            var checked = selectedUsers.has(key) ? ' checked' : '';
                            var label = isSelf ? 'You cannot select your own account' : 'Select ' + (row.name || 'user');
                            return '<input type="checkbox" class="hope-user-check hope-user-row-check" data-key="' + escapeHtml(key) + '"' + checked + (isSelf ? ' disabled' : '') + ' aria-label="' + escapeHtml(label) + '" title="' + escapeHtml(label) + '">';
                        }
                    },
                    @endif
                    {
                        "data": "name",
                        "title": "User",
                        "render": function(data, type, row) {
                            var name = data || '';
                            var staffId = row.username || '';
                            if (type !== 'display') {
                                return name + (staffId ? ' (' + staffId + ')' : '');
                            }
                            var escapedName = escapeHtml(name);
                            var initialSource = escapedName.replace(/^[^A-Za-z0-9]+/, '');
                            var initial = initialSource.charAt(0).toUpperCase() || '?';
                            var sum = 0;
                            for (var i = 0; i < escapedName.length; i++) {
                                sum += escapedName.charCodeAt(i);
                            }
                            var tones = ['tone-1', 'tone-2', 'tone-3', 'tone-4', 'tone-5'];
                            var tone = tones[sum % tones.length];
                            var shortName = (row.shortname && row.shortname !== '-') ?
                                '<span class="hope-user-meta-chip">Short: ' + escapeHtml(row.shortname) + '</span>' : '';

                            return '<div class="hope-user-identity">' +
                                '<span class="hope-user-avatar ' + tone + '">' + escapeHtml(initial) + '</span>' +
                                '<div class="hope-user-identity-copy">' +
                                '<strong>' + escapedName + '</strong>' +
                                '<div class="hope-user-meta">' +
                                '<span class="hope-user-code">' + escapeHtml(staffId || 'No Staff ID') + '</span>' +
                                shortName +
                                '</div>' +
                                '</div>' +
                                '</div>';
                        }
                    },
                    {
                        "data": "grade",
                        "title": "Grade",
                        "render": function(data, type, row) {
                            if (type !== 'display') {
                                return data === null || data === undefined ? '' : data;
                            }
                            var grade = data && data !== '-' ? data : '';
                            return grade ?
                                '<span class="hope-user-grade">' + escapeHtml(grade) + '</span>' :
                                '<span class="hope-user-dash">&mdash;</span>';
                        }
                    },
                    {
                        "data": "isActive",
                        "title": "Status",
                        "render": function(data, type, row) {
                            var isActive = data === 'Y';
                            if (type !== 'display') {
                                return isActive ? 'Active' : 'Inactive';
                            }
                            @if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))
                                if (String(row["users_id"]) !== currentUserId) {
                                    return '<label class="hope-status-switch hope-user-status-switch">' +
                                        '<input type="checkbox" class="active-status" id="active_status" data-key="' + escapeHtml(row["users_id"]) + '" name="active_status" ' + (isActive ? 'checked' : '') + '>' +
                                        '<span class="' + (isActive ? 'is-active' : 'is-inactive') + '">' + (isActive ? 'Active' : 'Inactive') + '</span>' +
                                        '</label>';
                                }
                            @endif
                            return '<span class="hope-status-pill ' + (isActive ? 'is-active' : 'is-inactive') + '">' +
                                '<i class="fa ' + (isActive ? 'fa-check-circle' : 'fa-minus-circle') + '"></i> ' +
                                (isActive ? 'Active' : 'Inactive') +
                                '</span>';
                        }
                    },
                    {
                        "data": "users_id",
                        "title": "Actions",
                        "className": "not-export-col",
                        "orderable": false,
                        "render": function(data, type, row) {
                            return '<div class="hope-user-actions">' +
                                '@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model->sub_components))<button type="button" class="hope-user-action hope-user-action-edit editUser" data-id="' + escapeHtml(row["encrypt_id"]) + '" title="Edit user"><i class="fa fa-pencil"></i><span>Edit</span></button>@endif' +
                                '@if(auth()->user()->rolesession->hasPermissionTo('view-impersonate'))<button type="button" class="hope-user-action hope-user-action-impersonate impersonateUser" data-id="' + escapeHtml(row["encrypt_id"]) + '" title="Impersonate user"><i class="fa fa-user-secret"></i><span>Impersonate</span></button>@endif' +
                                '@if(auth()->user()->rolesession->hasPermissionTo('delete-'.$model->sub_components))<button type="button" class="hope-user-action hope-user-action-delete deleteUser" data-id="' + escapeHtml(row["encrypt_id"]) + '" title="Delete user"><i class="fa fa-trash"></i><span>Delete</span></button>@endif' +
                                '</div>';
                        },
                        "width": "250px"
                    }
                ],
                "drawCallback": function(settings) {
                    var signature = JSON.stringify(getDirectoryFilters());
                    if (signature !== lastFilterSignature) {
                        allMatchingActive = false;
                        lastFilterSignature = signature;
                    }
                    syncSelectionUi();
                }
            });

            function setBulkBusy(busy) {
                bulkBusy = busy;
                $('#bulkActionBar button').prop('disabled', busy);
            }

            function updateDirectoryStats(stats) {
                if (!stats) {
                    return;
                }
                var total = Number(stats.total || 0).toLocaleString();
                var active = Number(stats.active || 0).toLocaleString();
                var inactive = Number(stats.inactive || 0).toLocaleString();
                $('.hope-user-stat-card.is-total strong').text(total);
                $('.hope-user-stat-card.is-active strong').text(active);
                $('.hope-user-stat-card.is-inactive strong').text(inactive);
                $('#bannerActiveCount').html('<i class="fa fa-check-circle"></i>' + active + ' active');
            }

            var roleCountRequestId = 0;

            function applyRoleCounts(data) {
                if (!data) return;
                $('.hope-user-role-chip').each(function() {
                    var roleId = String($(this).attr('data-role') || '');
                    var $count = $(this).find('.hope-user-role-chip-count');
                    if (roleId === '') {
                        if (data.total !== undefined) {
                            $count.text(Number(data.total || 0).toLocaleString());
                        }
                    } else if (data.counts && data.counts[roleId] !== undefined) {
                        $count.text(Number(data.counts[roleId] || 0).toLocaleString());
                    }
                });
            }

            function refreshRoleCounts() {
                var requestId = ++roleCountRequestId;
                var filters = getDirectoryFilters();
                filters._token = '{{ csrf_token() }}';
                $.ajax({
                    type: 'POST',
                    url: '{{ route('user.rolecounts') }}',
                    data: filters,
                    dataType: 'JSON',
                    success: function(response) {
                        if (requestId !== roleCountRequestId || !response.success) {
                            return;
                        }
                        applyRoleCounts({ counts: response.counts || {}, total: response.total });
                    }
                });
            }

            function finishBulkAction(response) {
                allMatchingActive = false;
                selectedUsers.clear();
                $('#result tbody .hope-user-row-check').prop('checked', false);
                syncSelectionUi();
                updateDirectoryStats(response.stats);
                refreshRoleCounts();
                toastr.success(response.message || 'Bulk action completed.', 'Success!');
                table.ajax.reload(null, false);
            }

            function handleBulkError(jqXhr) {
                var response = jqXhr.responseJSON || {};
                var message = response.message || 'Unable to complete this action.';
                if ((!response.message || message === 'The given data was invalid.') && response.errors && typeof response.errors === 'object') {
                    var keys = Object.keys(response.errors);
                    if (keys.length && response.errors[keys[0]] && response.errors[keys[0]].length) {
                        message = response.errors[keys[0]][0];
                    }
                }
                toastr.error(message, 'Error!');
            }

            function sendBulkRequest(url, data) {
                data._token = '{{ csrf_token() }}';
                setBulkBusy(true);
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: JSON.stringify(data),
                    contentType: 'application/json; charset=utf-8',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    dataType: 'JSON',
                    success: function(response) {
                        if (response.success) {
                            finishBulkAction(response);
                        } else {
                            toastr.error(response.message || 'Unable to complete this action.', 'Error!');
                        }
                    },
                    error: function(jqXhr) {
                        handleBulkError(jqXhr);
                    },
                    complete: function() {
                        setBulkBusy(false);
                    }
                });
            }

            function confirmBulkStatus(status) {
                if (bulkBusy || selectedUsers.size === 0) {
                    return;
                }
                var count = selectedUsers.size;
                var isActivate = status === 'Y';
                var noun = count === 1 ? 'user' : 'users';
                swal({
                    title: isActivate ? 'Activate selected users?' : 'Deactivate selected users?',
                    text: count.toLocaleString() + ' selected ' + noun + (isActivate ?
                        ' will be able to sign in again.' :
                        ' will lose access until you activate them again.'),
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: isActivate ? '#148543' : '#c25a0a',
                    cancelButtonColor: '#6c7a96',
                    confirmButtonText: isActivate ? 'Yes, activate' : 'Yes, deactivate'
                }).then(function(result) {
                    if (result.value != true) {
                        return;
                    }
                    sendBulkRequest('{{ route('user.bulkstatus') }}', {
                        ids: Array.from(selectedUsers),
                        status: status
                    });
                });
            }

            function confirmBulkDelete() {
                if (bulkBusy || selectedUsers.size === 0) {
                    return;
                }
                var count = selectedUsers.size;
                var noun = count === 1 ? 'user' : 'users';
                swal({
                    title: 'Delete selected users?',
                    text: count.toLocaleString() + ' selected ' + noun + ' will be permanently deleted with their role assignments. You cannot undo this.',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c7a96',
                    confirmButtonText: 'Yes, delete'
                }).then(function(result) {
                    if (result.value != true) {
                        return;
                    }
                    sendBulkRequest('{{ route('user.bulkdelete') }}', {
                        ids: Array.from(selectedUsers)
                    });
                });
            }

            $('body').on('change', '.hope-user-row-check', function() {
                if (this.disabled) {
                    return;
                }
                setSelectedUser(this);
                allMatchingActive = false;
                syncSelectionUi();
            });

            $('body').on('change', '#selectAllUsers', function() {
                var checked = this.checked;
                $('#result tbody .hope-user-row-check:not(:disabled)').each(function() {
                    this.checked = checked;
                    setSelectedUser(this);
                });
                allMatchingActive = false;
                syncSelectionUi();
            });

            $('body').on('click', '#bulkClearBtn', function() {
                allMatchingActive = false;
                selectedUsers.clear();
                $('#result tbody .hope-user-row-check').prop('checked', false);
                syncSelectionUi();
            });

            $('body').on('click', '#bulkSelectMatchingBtn', function() {
                if (bulkBusy || matchingBusy || selectedUsers.size === 0) {
                    return;
                }
                matchingBusy = true;
                var $button = $(this);
                $button.prop('disabled', true);
                var filters = getDirectoryFilters();
                filters._token = '{{ csrf_token() }}';
                $.ajax({
                    type: 'POST',
                    url: '{{ route('user.matchingids') }}',
                    data: filters,
                    dataType: 'JSON',
                    success: function(response) {
                        if (!response.success) {
                            toastr.error(response.message || 'Unable to load matching users.', 'Error!');
                            return;
                        }
                        var ids = response.ids || [];
                        if (!ids.length) {
                            allMatchingActive = false;
                            toastr.info('No users match the current filters.', 'Info!');
                            return;
                        }
                        selectedUsers.clear();
                        ids.forEach(function(id) {
                            selectedUsers.add(String(id));
                        });
                        allMatchingActive = true;
                        toastr.success(ids.length.toLocaleString() + ' matching ' + (ids.length === 1 ? 'user' : 'users') + ' selected.', 'Success!');
                    },
                    error: function(jqXhr) {
                        handleBulkError(jqXhr);
                    },
                    complete: function() {
                        matchingBusy = false;
                        $button.prop('disabled', false);
                        syncSelectionUi();
                    }
                });
            });

            $('body').on('click', '#bulkActivateBtn', function() {
                confirmBulkStatus('Y');
            });

            $('body').on('click', '#bulkDeactivateBtn', function() {
                confirmBulkStatus('N');
            });

            $('body').on('click', '#bulkDeleteBtn', function() {
                confirmBulkDelete();
            });

            var searchTimer = null;

            function applyTextFilters() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function() {
                    refreshRoleCounts();
                    table.draw();
                }, 400);
            }

            $('.goSearch').on('click', function() {
                clearTimeout(searchTimer);
                refreshRoleCounts();
                table.draw();
            });

            $('#search-form').on('submit', function(event) {
                event.preventDefault();
                clearTimeout(searchTimer);
                refreshRoleCounts();
                table.draw();
            });

            function syncRoleChips(roleValue) {
                $('.hope-user-role-chip').each(function() {
                    var isActive = String($(this).attr('data-role') || '') === String(roleValue || '');
                    $(this).toggleClass('is-active', isActive).attr('aria-pressed', isActive ? 'true' : 'false');
                });
            }

            $('#role, #campus, #department').on('change', function() {
                if (this.id === 'role') {
                    syncRoleChips(this.value);
                } else {
                    refreshRoleCounts();
                }
                table.draw();
            });

            $('body').on('click', '.hope-user-role-chip', function() {
                var roleValue = String($(this).attr('data-role') || '');
                $('#role').val(roleValue);
                syncRoleChips(roleValue);
                clearTimeout(searchTimer);
                table.draw();
            });

            $('#fullname, #staffid, #grade').on('input', applyTextFilters);

            $('.hope-user-status-filter button').on('click', function() {
                var button = $(this);
                $('.hope-user-status-filter button').removeClass('is-active');
                button.addClass('is-active');
                $('#status').val(button.attr('data-status') || '');
                clearTimeout(searchTimer);
                refreshRoleCounts();
                table.draw();
            });

            $('body').on('click', '.editUser', function(event) {
                var id = $(this).data("id");
                window.location.href = "/admin/users/edit/" + id;
            });

            $('body').on('click', '.impersonateUser', function(event) {
                var id = $(this).data("id");
                window.location.href = "/admin/impersonate/" + id;
            });

            $('body').on('click', '.deleteUser', function(event) {
                event.preventDefault();
                var id = $(this).data("id");

                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.value == true) {
                        $.ajax({
                            url: '{{ route('deleteuser') }}',
                            data: {
                                "id": id,
                            },
                            dataType: 'JSON',
                            type: 'POST',
                            success: function(response) {
                                window.location.href = '{{ route('viewuser') }}';
                            },
                            error: function(response) {
                                toastr.error('Data not deleted. Please contact administrator for further assistance.', 'Error!');
                            }
                        });
                    }
                }).catch(function() {
                    toastr.error('Data not deleted.', 'Canceled!');
                });
            });

            var buttons = new $.fn.dataTable.Buttons(table, {
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Excel <i class="fa fa-file-excel-o"></i>',
                        exportOptions: {
                            columns: ':visible:not(.not-export-col)'
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: 'PDF <i class="fa fa-file-pdf-o"></i>',
                        exportOptions: {
                            columns: ':visible:not(.not-export-col)',
                        },
                        filename: 'User Information',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        title: 'User Information Report'
                    },
                    'colvis'
                ]
            }).container().appendTo($('#button'));

            refreshRoleCounts();

            $('body').on('click', '#active_status', function() {
                var checkbox = this;
                var status = "";
                if (this.checked) {
                    status = "Y";
                } else {
                    status = "N";
                }

                var token = '{{ csrf_token() }}';
                var id = $(this).data('key');
                var dataFrm = new FormData();
                dataFrm.append('id', id);
                dataFrm.append('status', status);
                dataFrm.append('_token', token);

                $.ajax({
                    type: 'POST',
                    url: '{{ route('updatestatususer') }}',
                    processData: false,
                    contentType: false,
                    data: dataFrm,
                    success: function(data) {
                        var label = $(checkbox).closest('.hope-status-switch');
                        var text = status === 'Y' ? 'Active' : 'Inactive';
                        label.find('span').text(text).removeClass('is-active is-inactive').addClass(status === 'Y' ? 'is-active' : 'is-inactive');
                        updateDirectoryStats(data.stats);
                        refreshRoleCounts();
                        table.ajax.reload(null, false);
                        toastr.success('Successfully update user status', 'Success');
                    },
                    error: function(jqXhr, json, errorThrown) {
                        var errors = jqXhr.responseJSON;
                        toastr.error(errors.message, 'Failure!');
                        $.each(errors['errors'], function(index, value) {
                            setTimeout(function() {
                                toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    showMethod: 'slideDown',
                                    positionClass: 'toast-bottom-right',
                                    timeOut: 4000
                                };
                                toastr.error(value);
                            }, 100);
                        });
                    }
                });
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
    <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
@endsection
