@extends('layouts.master')

@php
    $rolePermissionNames = $role->permissions->pluck('name')->all();
    $roleHasPermission = function ($permission) use ($rolePermissionNames) {
        return in_array($permission, $rolePermissionNames, true);
    };

    $grantablePermissions = \App\Support\RbacAccess::grantablePermissions();
    $coverage = \App\Support\RbacAccess::coverage($rolePermissionNames);
    $availableCount = $coverage['available'];
    $grantedCount = $coverage['granted'];
    $percentage = $coverage['percentage'];

    $modelStates = [];
    $componentGroups = [];
    $actionLabels = \App\Support\RbacAccess::ACTIONS;

    foreach ($models as $model) {
        $canExtras = !in_array($model->sub_components, \App\Support\RbacAccess::RESTRICTED_SUB_COMPONENTS, true);
        $state = [];
        $groupTotal = 0;
        $groupGranted = 0;

        foreach ($actionLabels as $action) {
            $state[$action] = ['available' => false, 'checked' => false];
            if ($action !== 'view' && !$canExtras) {
                continue;
            }
            $permissionName = $action . '-' . $model->sub_components;
            if (isset($grantablePermissions[$permissionName])) {
                $state[$action]['available'] = true;
                $state[$action]['checked'] = $roleHasPermission($permissionName);
                $groupTotal++;
                if ($state[$action]['checked']) {
                    $groupGranted++;
                }
            }
        }
        $modelStates[$model->id] = $state;

        $groupKey = $model->module . '||' . $model->components;
        if (!isset($componentGroups[$groupKey])) {
            $componentGroups[$groupKey] = [
                'module' => $model->module,
                'components' => $model->components,
                'icon' => $model->comp_icon ?: 'fa-cubes',
                'models' => [],
                'total' => 0,
                'granted' => 0,
            ];
        }
        $componentGroups[$groupKey]['models'][] = $model;
        $componentGroups[$groupKey]['total'] += $groupTotal;
        $componentGroups[$groupKey]['granted'] += $groupGranted;
    }

    $componentsCount = count($componentGroups);
    $subComponentsCount = $models->count();
    $roleIsActive = strtoupper((string) $role->isActive) === 'Y';
    $protectedRoleNames = \App\Support\RbacAccess::PROTECTED_ROLES;
    $isSystemRole = in_array($role->name, $protectedRoleNames, true);
@endphp

@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-key"></i> Access Rights</span></h1>
    <p class="hope-page-subtitle">Set what {{ $role->name }} can view, create, update and delete across every workspace module.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-user"></i>{{ $role->name }}</span>
        <span><i class="fa {{ $roleIsActive ? 'fa-check-circle' : 'fa-minus-circle' }}"></i>{{ $roleIsActive ? 'Active role' : 'Inactive role' }}</span>
        <span><i class="fa fa-shield"></i>{{ $isSystemRole ? 'System role' : 'Custom role' }}</span>
    </div>
</div>
@endsection

@section('content')
<div class="hope-perm-page hope-rbac-page">
    @if(session('successStatus'))
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif

    <section class="hope-rbac-overview" aria-label="Role access profile">
        <article class="hope-rbac-role-card">
            <span class="hope-rbac-role-avatar{{ $isSystemRole ? ' is-system' : '' }}">{{ strtoupper(substr($role->name, 0, 1)) }}</span>
            <div class="hope-rbac-role-copy">
                <span class="hope-rbac-eyebrow">RBAC role profile</span>
                <h2>{{ $role->name }}</h2>
                <p>{{ $role->description ?: 'No description provided for this role.' }}</p>
                <div class="hope-rbac-role-tags">
                    <span class="hope-status-pill {{ $roleIsActive ? 'is-active' : 'is-inactive' }}">
                        <i class="fa {{ $roleIsActive ? 'fa-check-circle' : 'fa-minus-circle' }}"></i>
                        {{ $roleIsActive ? 'Active' : 'Inactive' }}
                    </span>
                    <span class="hope-rbac-tag"><i class="fa fa-shield"></i>{{ $isSystemRole ? 'System role' : 'Custom role' }}</span>
                    <span class="hope-rbac-tag"><i class="fa fa-cubes"></i>{{ $componentsCount }} components</span>
                </div>
            </div>
        </article>

        <div class="hope-rbac-metrics">
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-blue"><i class="fa fa-th-large"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $componentsCount }}</strong>
                    <span>Components</span>
                    <small>{{ $subComponentsCount }} sub-components</small>
                </div>
            </article>
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-teal"><i class="fa fa-check-square-o"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong><span id="permGrantedNumber">{{ $grantedCount }}</span><small>/<span id="permAvailableNumber">{{ $availableCount }}</span></small></strong>
                    <span>Permissions</span>
                    <div class="hope-rbac-tile-progress"><span id="permTileProgress" style="width: {{ $percentage }}%"></span></div>
                </div>
            </article>
            <article class="hope-rbac-metric hope-rbac-metric-ring">
                <div class="hope-rbac-ring" id="roleAccessRing" style="--ring-value: {{ $percentage }}%;">
                    <span id="roleAccessPercent">{{ $percentage }}%</span>
                </div>
                <div class="hope-rbac-metric-body">
                    <strong>Coverage</strong>
                    <span>Role access</span>
                    <small>Selected permissions</small>
                </div>
            </article>
        </div>
    </section>

    <div class="box hope-perm-card hope-rbac-card">
        <div class="box-header hope-card-head hope-rbac-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-sliders"></i> Permission matrix</h3>
                <p class="hope-card-subtitle">Each component lists its sub-components and allowed actions. Changes apply when you save.</p>
            </div>
            <div class="hope-rbac-toolbar">
                <div class="hope-perm-search-wrap">
                    <i class="fa fa-search"></i>
                    <input type="search" id="permSearch" class="form-control" placeholder="Search component or sub-component"
                        aria-label="Search access rights">
                </div>
                <div class="hope-rbac-presets" role="group" aria-label="Permission presets">
                    <button type="button" class="btn btn-default preset-grant-all" title="Tick every available permission">
                        <i class="fa fa-check-square-o"></i> Grant all
                    </button>
                    <button type="button" class="btn btn-default preset-view-only" title="Allow view access only">
                        <i class="fa fa-eye"></i> View only
                    </button>
                    <button type="button" class="btn btn-default preset-clear-all" title="Untick every permission">
                        <i class="fa fa-square-o"></i> Clear all
                    </button>
                </div>
            </div>
        </div>

        <div class="box-body hope-perm-body">
            <form id="editAccessRightForm" name="editAccessRightForm">
                <input type="hidden" id="role_id" name="role_id" value="{{ encrypt($role->id) }}">

                <div class="hope-rbac-components">
                    @foreach($componentGroups as $groupKey => $group)
                        @php
                            $groupPercent = $group['total'] > 0 ? (int) round(($group['granted'] / $group['total']) * 100) : 0;
                        @endphp
                        <section class="hope-rbac-component" data-component="{{ $groupKey }}"
                            data-search="{{ strtolower($group['module'] . ' ' . $group['components']) }}"
                            aria-label="{{ $group['components'] }} permissions">
                            <div class="hope-rbac-component-head">
                                <div class="hope-rbac-component-title">
                                    <span class="hope-rbac-component-icon"><i class="fa {{ $group['icon'] }}"></i></span>
                                    <div>
                                        <span class="hope-rbac-component-module">{{ $group['module'] }}</span>
                                        <h4>{{ $group['components'] }}</h4>
                                    </div>
                                </div>
                                <div class="hope-rbac-component-meta">
                                    <span class="hope-rbac-component-count">
                                        <strong class="group-granted">{{ $group['granted'] }}</strong> / {{ $group['total'] }} granted
                                    </span>
                                    <div class="hope-rbac-mini-progress">
                                        <span class="group-progress" style="width: {{ $groupPercent }}%"></span>
                                    </div>
                                    <div class="hope-rbac-component-actions">
                                        <button type="button" class="btn btn-default btn-xs component-grant-all"
                                            title="Grant all permissions in {{ $group['components'] }}">
                                            <i class="fa fa-check"></i> Grant all
                                        </button>
                                        <button type="button" class="btn btn-default btn-xs component-clear-all"
                                            title="Clear all permissions in {{ $group['components'] }}">
                                            <i class="fa fa-eraser"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table hope-perm-table hope-rbac-table">
                                    <thead>
                                        <tr>
                                            <th class="hope-rbac-col-name">Sub component</th>
                                            <th class="hope-col-no">Sub No.</th>
                                            <th class="hope-col-perm hope-col-view"><span class="hope-action-head"><i class="fa fa-eye"></i> View</span></th>
                                            <th class="hope-col-perm hope-col-create"><span class="hope-action-head"><i class="fa fa-plus"></i> Create</span></th>
                                            <th class="hope-col-perm hope-col-update"><span class="hope-action-head"><i class="fa fa-pencil"></i> Update</span></th>
                                            <th class="hope-col-perm hope-col-delete"><span class="hope-action-head"><i class="fa fa-trash"></i> Delete</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group['models'] as $model)
                                            @php
                                                $state = $modelStates[$model->id];
                                                $subIcon = ($model->icon && $model->icon !== 'fa-cog') ? $model->icon : 'fa-cube';
                                                $permissionLabel = $model->sub_components_name ?: $model->sub_components;
                                            @endphp
                                            <tr class="hope-perm-row"
                                                data-search="{{ strtolower($group['module'] . ' ' . $group['components'] . ' ' . $permissionLabel . ' ' . $model->sub_components) }}">
                                                <td>
                                                    <div class="hope-rbac-sub">
                                                        <span class="hope-rbac-sub-icon"><i class="fa {{ $subIcon }}"></i></span>
                                                        <div class="hope-rbac-sub-text">
                                                            <strong class="hope-perm-sub">{{ $model->sub_components_name }}</strong>
                                                            <small>{{ $model->sub_components }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="hope-col-no"><span class="hope-rbac-seq">{{ $model->sub_components_no }}</span></td>
                                                @foreach($actionLabels as $action)
                                                    <td class="hope-perm-cell">
                                                        @if($state[$action]['available'])
                                                            <label class="hope-rbac-check hope-rbac-check-{{ $action }}"
                                                                title="{{ ucfirst($action) }} {{ $permissionLabel }}">
                                                                <input type="checkbox" class="perm-check perm-{{ $action }}" name="permissions[]"
                                                                    value="{{ $action }}-{{ $model->sub_components }}"
                                                                    aria-label="{{ ucfirst($action) }} {{ $permissionLabel }}"
                                                                    {{ $state[$action]['checked'] ? 'checked' : '' }}>
                                                                <span class="hope-rbac-check-box"><i class="fa fa-check"></i></span>
                                                            </label>
                                                        @else
                                                            <span class="hope-perm-na" title="{{ ucfirst($action) }} is not available for {{ $permissionLabel }}">
                                                                <i class="fa fa-ban"></i>
                                                            </span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    @endforeach
                </div>
            </form>

            <div class="hope-rbac-empty" id="permEmptyState" hidden>
                <span class="hope-empty-icon"><i class="fa fa-search"></i></span>
                <strong>No matching permissions</strong>
                <p>Try another module, component or sub-component name.</p>
            </div>
        </div>

        <div class="box-footer hope-perm-footer hope-rbac-footer">
            <div class="hope-perm-footer-left">
                <a href="{{ route('role.list') }}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Back to roles
                </a>
                <a href="{{ route('role.viewaccessright', encrypt($role->id)) }}" class="btn btn-warning">
                    <i class="fa fa-refresh"></i> Reset changes
                </a>
                <span class="hope-perm-count" id="permVisibleCount">{{ $subComponentsCount }} sub-components</span>
            </div>
            <div class="hope-perm-footer-right">
                <span class="hope-rbac-unsaved" id="permDirtyBadge" hidden><i class="fa fa-circle"></i> Unsaved changes</span>
                <span class="hope-rbac-save-count" id="permSelectedCount">{{ $grantedCount }} of {{ $availableCount }} selected</span>
                <button type="button" class="btn btn-primary loading save">
                    <i class="loadicon fa fa-spinner fa-spin"></i>
                    <i class="fa fa-save"></i> Save permissions
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        var $checks = $('.perm-check');
        var totalAvailable = $checks.length;

        function updateSummary() {
            var checked = $checks.filter(':checked').length;
            var percent = totalAvailable > 0 ? Math.round((checked / totalAvailable) * 100) : 0;

            $('#permSelectedCount').text(checked + ' of ' + totalAvailable + ' selected');
            $('#permGrantedNumber').text(checked);
            $('#roleAccessPercent').text(percent + '%');
            $('#permTileProgress').css('width', percent + '%');
            var ring = document.getElementById('roleAccessRing');
            if (ring) {
                ring.style.setProperty('--ring-value', percent + '%');
            }

            $('.hope-rbac-component').each(function() {
                var $card = $(this);
                var $cardChecks = $card.find('.perm-check');
                var cardTotal = $cardChecks.length;
                var cardChecked = $cardChecks.filter(':checked').length;
                var cardPercent = cardTotal > 0 ? Math.round((cardChecked / cardTotal) * 100) : 0;
                $card.find('.group-granted').text(cardChecked);
                $card.find('.group-progress').css('width', cardPercent + '%');
            });
        }

        function markDirty() {
            $('#permDirtyBadge').prop('hidden', false);
        }

        function filterPermissions() {
            var query = $.trim($('#permSearch').val()).toLowerCase();
            var totalRows = $('.hope-perm-row').length;
            var visibleRows = 0;

            $('.hope-rbac-component').each(function() {
                var $card = $(this);
                var cardSearch = ($card.data('search') || '').toString().toLowerCase();
                var cardMatches = query !== '' && cardSearch.indexOf(query) !== -1;
                var cardVisible = 0;

                $card.find('.hope-perm-row').each(function() {
                    var rowSearch = ($(this).data('search') || '').toString().toLowerCase();
                    var match = query === '' || cardMatches || rowSearch.indexOf(query) !== -1;
                    $(this).css('display', match ? '' : 'none');
                    if (match) {
                        cardVisible++;
                        visibleRows++;
                    }
                });

                $card.css('display', cardVisible > 0 ? '' : 'none');
            });

            $('#permEmptyState').prop('hidden', visibleRows > 0);
            $('#permVisibleCount').text(query === '' ? totalRows + ' sub-components' : visibleRows + ' of ' + totalRows + ' sub-components');
        }

        updateSummary();

        $('#permSearch').on('input', filterPermissions);

        $('#editAccessRightForm').on('change', '.perm-check', function() {
            markDirty();
            updateSummary();
        });

        $('.preset-grant-all').on('click', function() {
            $checks.prop('checked', true);
            markDirty();
            updateSummary();
        });

        $('.preset-view-only').on('click', function() {
            $checks.prop('checked', false);
            $('.perm-view').prop('checked', true);
            markDirty();
            updateSummary();
        });

        $('.preset-clear-all').on('click', function() {
            $checks.prop('checked', false);
            markDirty();
            updateSummary();
        });

        $('.component-grant-all').on('click', function() {
            $(this).closest('.hope-rbac-component').find('.perm-check').prop('checked', true);
            markDirty();
            updateSummary();
        });

        $('.component-clear-all').on('click', function() {
            $(this).closest('.hope-rbac-component').find('.perm-check').prop('checked', false);
            markDirty();
            updateSummary();
        });

        $(".loadicon").hide();

        function loading() {
            $(".loadicon").show();
            $(".loading").prop('disabled', true);
        }

        $('.save').click(function(event) {
            event.preventDefault();

            var fd = new FormData($("#editAccessRightForm")[0]);
            loading();

            swal({
                title: 'Are you sure?',
                text: "This will replace the access rights for this role.",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, save it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: '{{ route("role.updateaccessright") }}',
                        data: fd,
                        dataType: 'JSON',
                        type: 'POST',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $(".loadicon").hide();
                            $(".loading").prop('disabled', false);
                            localStorage.setItem("accessRightSuccess", response.OperationStatus);
                            window.location.href = '{{ route("role.list") }}';
                        },
                        error: function(jqXhr) {
                            $(".loadicon").hide();
                            $(".loading").prop('disabled', false);
                            var errors = jqXhr.responseJSON && jqXhr.responseJSON.errors;
                            if (errors) {
                                $.each(errors, function(index, value) {
                                    toastr.error(value);
                                });
                            } else {
                                toastr.error('Access rights not saved. Please try again.', 'Error!');
                            }
                        }
                    });
                } else {
                    $(".loadicon").hide();
                    $(".loading").prop('disabled', false);
                }
            }).catch(function() {
                $(".loadicon").hide();
                $(".loading").prop('disabled', false);
                toastr.error('Data not saved.', 'Canceled!');
            });
        });
    });
</script>
@endsection
