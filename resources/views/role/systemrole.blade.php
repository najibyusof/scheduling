@extends('layouts.master')

@section('contentHeader')
@php
    $totalRoles = $roles->count();
    $activeRoles = $roles->filter(function ($role) {
        return strtoupper((string) $role->isActive) === 'Y';
    })->count();
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-shield"></i> System Roles</span></h1>
    <p class="hope-page-subtitle">Manage roles, review their status and see how much of the RBAC permission set each role holds.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-tags"></i>{{ $totalRoles }} {{ $totalRoles === 1 ? 'role' : 'roles' }}</span>
        <span><i class="fa fa-check-circle"></i>{{ $activeRoles }} active</span>
        <span><i class="fa fa-ban"></i>{{ $totalRoles - $activeRoles }} inactive</span>
    </div>
</div>
@endsection

@section('content')
@php
    $currentRole = auth()->user()->rolesession;
    $can = function ($permission) use ($currentRole) {
        if (!$currentRole) {
            return false;
        }
        try {
            return $currentRole->hasPermissionTo($permission);
        } catch (\Throwable $e) {
            return false;
        }
    };
    $canView = $can('view-' . $model->sub_components);
    $canCreate = $can('create-' . $model->sub_components);
    $canUpdate = $can('update-' . $model->sub_components);
    $canDelete = $can('delete-' . $model->sub_components);
    $canAccessRights = $can('view-accessrights');
    $canViewUsers = $can('view-users');
    $canClone = $canCreate && $canUpdate;
    $protectedRoleNames = \App\Support\RbacAccess::PROTECTED_ROLES;
    $restrictedRoleNames = ['Admin', 'HEA Administrator'];

    $rbacPermissionMeta = \App\Support\RbacAccess::grantablePermissions();
    $totalGrantable = count($rbacPermissionMeta);
    $totalRbacComponents = \App\Support\RbacAccess::totalComponents();
@endphp

@if($canView)
<div class="hope-role-page">
    @if(session('successStatus'))
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif

    <div class="box hope-role-card">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-list"></i> RBAC roles</h3>
                <p class="hope-card-subtitle">Search roles and compare their access coverage across {{ $totalGrantable }} permissions.</p>
            </div>
            <div class="hope-head-actions">
                @if($canCreate)
                    <a href="{{ route('role.create') }}" class="btn btn-primary btn-edt-add">
                        <i class="fa fa-plus"></i> Add role
                    </a>
                @endif
                <a href="{{ route('role.compare') }}" class="btn btn-default btn-edt-add">
                    <i class="fa fa-exchange"></i> Compare roles
                </a>
                <button id="act" type="button" class="btn btn-default btn-edt-add" data-toggle="collapse"
                    data-target="#searchBox" aria-controls="searchBox"
                    aria-expanded="{{ isset($formData) ? 'true' : 'false' }}">
                    <i class="fa fa-sliders"></i> Filters
                </button>
                <div id="button" class="hope-export-actions"></div>
            </div>
        </div>

        <div id="searchBox" class="hope-filter-panel collapse {{ isset($formData) ? 'in' : '' }}">
            <form id="search-form" name="search-form" method="post" action="{{ route('role.list') }}">
                @csrf
                <div class="hope-filter-form">
                    <div class="form-group">
                        <label for="roleFilterName">Role name</label>
                        <input type="text" id="roleFilterName" class="form-control" name="rolename"
                            value="{{ isset($formData) ? $formData['rolename'] : null }}"
                            placeholder="Enter role name">
                    </div>
                    <div class="form-group">
                        <label for="roleFilterDescription">Role description</label>
                        <input type="text" id="roleFilterDescription" class="form-control" name="roledescription"
                            value="{{ isset($formData) ? $formData['roledescription'] : null }}"
                            placeholder="Enter role description">
                    </div>
                    <div class="form-group">
                        <label for="roleFilterStatus">Status</label>
                        <select id="roleFilterStatus" class="form-control" name="status">
                            <option value="">All statuses</option>
                            <option value="Y" {{ isset($formData) && $formData['status'] == 'Y' ? 'selected' : '' }}>Active</option>
                            <option value="N" {{ isset($formData) && $formData['status'] == 'N' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="hope-filter-actions">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                        <a href="{{ route('role.list') }}" class="btn btn-default"><i class="fa fa-repeat"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="box-body">
            <div class="table-responsive">
                <table id="result" class="table table-striped table-hover hope-role-table">
                    <thead>
                        <tr>
                            <th>System role</th>
                            <th>Description</th>
                            <th>Access coverage</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            @php
                                $isActive = strtoupper((string) $role->isActive) === 'Y';
                                $isRestrictedRole = in_array($role->name, $restrictedRoleNames, true);
                                $isProtectedRole = in_array($role->name, $protectedRoleNames, true);
                                $showEdit = $canUpdate && !$isProtectedRole;
                                $showDelete = $canDelete && !$isProtectedRole && !$isRestrictedRole;
                                $showSwitch = $canUpdate && !$isProtectedRole;
                                $showClone = $canClone;
                                $hasRowAction = $showClone || (!$isRestrictedRole && $showEdit) || (!$isRestrictedRole && $canAccessRights) || (!$isRestrictedRole && $showDelete);

                                $roleCoverageStats = \App\Support\RbacAccess::coverage($role->permissions->pluck('name')->all());
                                $roleGrantedCount = $roleCoverageStats['granted'];
                                $roleCoverage = $roleCoverageStats['percentage'];
                                $roleComponentCount = $roleCoverageStats['covered_components'];
                                $roleUserCounts = $userCounts[$role->id] ?? ['active' => 0, 'inactive' => 0];
                            @endphp
                            <tr>
                                <td>
                                    <div class="hope-role-name">
                                        <span class="hope-role-avatar{{ $isProtectedRole ? ' is-system' : '' }}">{{ strtoupper(substr($role->name, 0, 1)) }}</span>
                                        <div class="hope-role-name-text">
                                            <strong>{{ $role->name }}</strong>
                                            <small>{{ $isProtectedRole ? 'System role' : 'Custom role' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="hope-role-desc">{{ $role->description ?: 'No description' }}</span>
                                </td>
                                <td>
                                    <div class="hope-role-coverage">
                                        <div class="hope-role-coverage-top">
                                            <strong>{{ $roleGrantedCount }}</strong>
                                            <span>/ {{ $totalGrantable }} permissions</span>
                                        </div>
                                        <div class="hope-role-progress" role="presentation">
                                            <span style="width: {{ $roleCoverage }}%"></span>
                                        </div>
                                        <small>{{ $roleComponentCount }} of {{ $totalRbacComponents }} components &middot; {{ $roleCoverage }}%</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="hope-role-users">
                                        <div class="hope-role-user-stats">
                                            @if($canViewUsers)
                                                <a href="{{ route('viewuser', ['role' => $role->id, 'status' => 'Y']) }}" class="hope-role-user-stat is-active" title="View active users for {{ $role->name }}">
                                                    <strong>{{ $roleUserCounts['active'] }}</strong> Active
                                                </a>
                                                <a href="{{ route('viewuser', ['role' => $role->id, 'status' => 'N']) }}" class="hope-role-user-stat is-inactive" title="View inactive users for {{ $role->name }}">
                                                    <strong>{{ $roleUserCounts['inactive'] }}</strong> Inactive
                                                </a>
                                            @else
                                                <span class="hope-role-user-stat is-active"><strong>{{ $roleUserCounts['active'] }}</strong> Active</span>
                                                <span class="hope-role-user-stat is-inactive"><strong>{{ $roleUserCounts['inactive'] }}</strong> Inactive</span>
                                            @endif
                                        </div>
                                        @if($canViewUsers)
                                            <a href="{{ route('viewuser', ['role' => $role->id]) }}" class="hope-role-users-link" title="View all users for {{ $role->name }}">
                                                View all users <i class="fa fa-arrow-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($showSwitch)
                                        <label class="hope-status-switch">
                                            <input type="checkbox" class="active-status" data-key="{{ encrypt($role->id) }}"
                                                aria-label="Toggle active status for {{ $role->name }}"
                                                {{ $isActive ? 'checked' : '' }}>
                                            <span>{{ $isActive ? 'Active' : 'Inactive' }}</span>
                                        </label>
                                    @else
                                        <span class="hope-status-pill {{ $isActive ? 'is-active' : 'is-inactive' }}">
                                            <i class="fa {{ $isActive ? 'fa-check-circle' : 'fa-minus-circle' }}"></i>
                                            {{ $isActive ? 'Active' : 'Inactive' }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($hasRowAction)
                                        <div class="hope-row-actions">
                                            @if($showClone)
                                                <form class="hope-clone-form" method="POST" action="{{ route('role.clone') }}">
                                                    @csrf
                                                    <input type="hidden" name="role_id" value="{{ encrypt($role->id) }}">
                                                    <button type="submit" class="btn btn-default" title="Copy this role and its permissions into a new role">
                                                        <i class="fa fa-files-o"></i> Clone
                                                    </button>
                                                </form>
                                            @endif
                                            @if(!$isRestrictedRole && $showEdit)
                                                <a href="{{ route('role.edit', encrypt($role->id)) }}" class="btn btn-default">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </a>
                                            @endif
                                            @if(!$isRestrictedRole && $canAccessRights)
                                                <a href="{{ route('role.viewaccessright', encrypt($role->id)) }}" class="btn btn-info">
                                                    <i class="fa fa-key"></i> Access Rights
                                                </a>
                                            @endif
                                            @if(!$isRestrictedRole && $showDelete)
                                                <button class="btn btn-danger deleteSystemRole" data-id="{{ encrypt($role->id) }}"
                                                    type="button">
                                                    <i class="fa fa-trash"></i> Delete
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span class="hope-role-protected"><i class="fa fa-lock"></i> Protected</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('customCssImport')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.4/css/buttons.dataTables.min.css">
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
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.4/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.4/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.24/build/pdfmake.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        if ($("#hidStatus").val() != "-") {
            toastr.success($("#hidStatus").val(), 'Success!');
            $("#hidStatus").val("-");
        }

        var table = $('#result').DataTable({
            "paging": true,
            "ordering": false,
            "info": true,
            "searching": true,
            "pagingType": "simple_numbers",
            "lengthMenu": [10, 25, 50, 75, 100],
            "lengthChange": true,
            "pageLength": 10,
            "language": {
                "paginate": {
                    "next": ">",
                    "previous": "<"
                }
            }
        });

        $('body').on('click', '.deleteSystemRole', function(event) {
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
                        url: '{{ route('role.delete') }}',
                        data: {
                            "id": id,
                        },
                        dataType: 'JSON',
                        type: 'POST',
                        success: function(response) {
                            window.location.href = '{{ route('role.list') }}';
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
                    filename: 'Role Information',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    title: 'Role Information Report'
                },
                'colvis'
            ]
        }).container().appendTo($('#button'));

        $('body').on('click', '.active-status', function() {
            var status = this.checked ? "Y" : "N";
            var token = '{{ csrf_token() }}';
            var id = $(this).data('key');
            var dataFrm = new FormData();
            dataFrm.append('id', id);
            dataFrm.append('status', status);
            dataFrm.append('_token', token);

            $.ajax({
                type: 'POST',
                url: '{{ route('role.updatestatus') }}',
                processData: false,
                contentType: false,
                data: dataFrm,
                success: function(data) {
                    window.location.href = '{{ route('role.list') }}';
                },
                error: function(jqXhr) {
                    var errors = jqXhr.responseJSON && jqXhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(index, value) {
                            toastr.error(value);
                        });
                    } else {
                        toastr.error('Status not updated. Please try again.', 'Error!');
                    }
                }
            });
        });
    });
</script>
@endsection
