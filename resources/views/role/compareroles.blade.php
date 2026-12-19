@extends('layouts.master')

@php
    $emptyCoverage = \App\Support\RbacAccess::coverage([]);
    $availableCount = $emptyCoverage['available'];
    $totalComponents = $emptyCoverage['total_components'];
    $selectedRoleCount = $selectedRoles->count();
    $totalRows = $comparison ? collect($comparison['groups'])->sum(function ($group) {
        return count($group['rows']);
    }) : 0;
@endphp

@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-exchange"></i> Compare Roles</span></h1>
    <p class="hope-page-subtitle">Pick two or three roles and compare their permissions by component.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-tags"></i>{{ $roleOptions->count() }} roles</span>
        @if($comparison)
            <span><i class="fa fa-check-square-o"></i>{{ $comparison['summary']['shared'] }} shared</span>
            <span><i class="fa fa-exchange"></i>{{ $comparison['summary']['partial'] }} mixed</span>
            <span><i class="fa fa-ban"></i>{{ $comparison['summary']['missing'] }} not granted</span>
        @else
            <span><i class="fa fa-th-large"></i>{{ $totalComponents }} components</span>
            <span><i class="fa fa-key"></i>{{ $availableCount }} permissions</span>
        @endif
    </div>
</div>
@endsection

@section('content')
<div class="hope-role-page hope-compare-page">
    <div class="box hope-role-card hope-compare-picker">
        <div class="box-header hope-card-head">
            <div>
                <h3 class="box-title"><i class="fa fa-check-square-o"></i> Choose roles</h3>
                <p class="hope-card-subtitle">Select two or three roles. Each role card shows its current access coverage.</p>
            </div>
            <span class="hope-role-form-badge">
                <i class="fa fa-tags"></i>
                <span id="compareSelectedCount">{{ $selectedRoleCount }}</span> of 3 selected
            </span>
        </div>
        <form method="GET" action="{{ route('role.compare') }}" id="compareForm">
            <input type="hidden" name="compare" value="1">
            <div class="box-body hope-compare-picker-body">
                @if(!empty($errors))
                    <div class="hope-compare-alert" role="alert">
                        <i class="fa fa-exclamation-triangle"></i>
                        <div>
                            @foreach($errors as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="hope-compare-role-grid">
                    @foreach($roleOptions as $option)
                        @php
                            $optionRole = $option['role'];
                            $optionCoverage = $option['coverage'];
                            $isSelected = in_array($optionRole->id, $selectedIds, true);
                            $isSystem = in_array($optionRole->name, \App\Support\RbacAccess::PROTECTED_ROLES, true);
                        @endphp
                        <label class="hope-compare-role-option{{ $isSelected ? ' is-selected' : '' }}">
                            <input type="checkbox" name="roles[]" value="{{ encrypt($optionRole->id) }}"
                                class="compare-role-check" {{ $isSelected ? 'checked' : '' }}>
                            <span class="hope-compare-role-body">
                                <span class="hope-role-avatar{{ $isSystem ? ' is-system' : '' }}">{{ strtoupper(substr($optionRole->name, 0, 1)) }}</span>
                                <span class="hope-compare-role-text">
                                    <strong>{{ $optionRole->name }}</strong>
                                    <small>{{ $optionRole->description ?: 'No description' }}</small>
                                    <span class="hope-compare-role-meta">{{ $optionCoverage['granted'] }} / {{ $optionCoverage['available'] }} permissions &middot; {{ $optionCoverage['percentage'] }}%</span>
                                </span>
                                <span class="hope-compare-check"><i class="fa fa-check"></i></span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <div class="hope-compare-picker-actions">
                    <div class="hope-compare-picker-left">
                        <a href="{{ route('role.list') }}" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Back to roles
                        </a>
                        <span class="hope-compare-hint" id="comparePickerHint">{{ $selectedRoleCount < 2 ? 'Select at least 2 roles to compare.' : ($selectedRoleCount > 3 ? 'Choose no more than 3 roles.' : $selectedRoleCount . ' roles selected. Ready to compare.') }}</span>
                    </div>
                    <div class="hope-compare-picker-buttons">
                        <a href="{{ route('role.compare') }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Reset selection
                        </a>
                        <button type="submit" class="btn btn-primary" id="compareSubmit">
                            <i class="fa fa-exchange"></i> Compare roles
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @if($comparison)
        <section class="hope-compare-roles" aria-label="Selected roles">
            @foreach($selectedRoles as $role)
                @php
                    $coverage = $coverageByRole[$role->id];
                    $isSystem = in_array($role->name, \App\Support\RbacAccess::PROTECTED_ROLES, true);
                    $stats = $comparison['role_stats'][$role->id];
                @endphp
                <article class="hope-compare-role-card">
                    <div class="hope-compare-role-top">
                        <span class="hope-rbac-role-avatar{{ $isSystem ? ' is-system' : '' }}">{{ strtoupper(substr($role->name, 0, 1)) }}</span>
                        <div class="hope-compare-role-title">
                            <h4>{{ $role->name }}</h4>
                            <p>{{ $role->description ?: 'No description provided for this role.' }}</p>
                            <small><i class="fa fa-key"></i> {{ $coverage['granted'] }} / {{ $coverage['available'] }} permissions &middot; {{ $coverage['percentage'] }}%</small>
                        </div>
                    </div>
                    <div class="hope-compare-role-stats">
                        <div class="hope-compare-role-stat is-shared">
                            <strong>{{ $stats['shared'] }}</strong>
                            <span>Shared</span>
                        </div>
                        <div class="hope-compare-role-stat is-extra">
                            <strong>{{ $stats['extra'] }}</strong>
                            <span>Extra</span>
                        </div>
                        <div class="hope-compare-role-stat is-missing">
                            <strong>{{ $stats['missing_here'] }}</strong>
                            <span>Missing here</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="hope-rbac-metrics hope-compare-metrics" aria-label="Comparison totals">
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-teal"><i class="fa fa-check-square-o"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $comparison['summary']['shared'] }}</strong>
                    <span>Shared with all</span>
                    <small>Granted to every selected role</small>
                </div>
            </article>
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-amber"><i class="fa fa-exchange"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $comparison['summary']['partial'] }}</strong>
                    <span>Some roles</span>
                    <small>Granted to some, missing from others</small>
                </div>
            </article>
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-slate"><i class="fa fa-ban"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $comparison['summary']['missing'] }}</strong>
                    <span>Not granted</span>
                    <small>Missing from every selected role</small>
                </div>
            </article>
        </section>

        <div class="box hope-perm-card hope-rbac-card hope-compare-card">
            <div class="box-header hope-card-head hope-rbac-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-columns"></i> Permission comparison</h3>
                    <p class="hope-card-subtitle">Shared means every role has it. Some roles means it is missing from at least one role.</p>
                </div>
                <div class="hope-rbac-toolbar">
                    <div class="hope-perm-search-wrap">
                        <i class="fa fa-search"></i>
                        <input type="search" id="compareSearch" class="form-control"
                            placeholder="Search component or permission" aria-label="Search permissions">
                    </div>
                    <label class="hope-compare-diff-toggle">
                        <input type="checkbox" id="compareDiffOnly"> Differences only
                    </label>
                </div>
            </div>
            <div class="box-body hope-perm-body">
                <div class="hope-compare-legend">
                    <span class="hope-compare-legend-label">Legend</span>
                    <span class="hope-compare-status is-shared">Shared</span>
                    <span class="hope-compare-status is-extra">Only one role</span>
                    <span class="hope-compare-status is-partial">Missing from some</span>
                    <span class="hope-compare-status is-missing">Not granted</span>
                    <span class="hope-compare-legend-count" id="compareVisibleCount">{{ $totalRows }} permissions</span>
                </div>

                <div class="hope-rbac-components hope-compare-components">
                    @foreach($comparison['groups'] as $group)
                        <section class="hope-rbac-component hope-compare-component"
                            data-component="{{ $group['module'] . '||' . $group['components'] }}"
                            data-search="{{ strtolower($group['module'] . ' ' . $group['components']) }}"
                            aria-label="{{ $group['components'] }} comparison">
                            <div class="hope-rbac-component-head">
                                <div class="hope-rbac-component-title">
                                    <span class="hope-rbac-component-icon"><i class="fa {{ $group['icon'] }}"></i></span>
                                    <div>
                                        <span class="hope-rbac-component-module">{{ $group['module'] }}</span>
                                        <h4>{{ $group['components'] }}</h4>
                                    </div>
                                </div>
                                <div class="hope-compare-counts">
                                    <span class="hope-compare-count is-shared"><i class="fa fa-check"></i> {{ $group['shared'] }} shared</span>
                                    <span class="hope-compare-count is-partial"><i class="fa fa-exchange"></i> {{ $group['partial'] }} mixed</span>
                                    <span class="hope-compare-count is-missing"><i class="fa fa-ban"></i> {{ $group['missing'] }} not granted</span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table hope-perm-table hope-rbac-table hope-compare-table">
                                    <thead>
                                        <tr>
                                            <th class="hope-rbac-col-name">Permission</th>
                                            @foreach($selectedRoles as $role)
                                                <th class="hope-compare-col-role">
                                                    <span class="hope-compare-role-head">
                                                        <span class="hope-compare-role-dot">{{ strtoupper(substr($role->name, 0, 1)) }}</span>
                                                        {{ $role->name }}
                                                    </span>
                                                </th>
                                            @endforeach
                                            <th class="hope-compare-col-status">Result</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group['rows'] as $row)
                                            @php
                                                $isDiff = in_array($row['status'], ['extra', 'partial'], true);
                                            @endphp
                                            <tr class="hope-compare-row{{ $isDiff ? ' is-diff' : '' }}"
                                                data-status="{{ $row['status'] }}"
                                                data-search="{{ strtolower($group['module'] . ' ' . $group['components'] . ' ' . $row['name'] . ' ' . $row['sub_component'] . ' ' . $row['action'] . ' ' . $row['permission']) }}">
                                                <td>
                                                    <div class="hope-rbac-sub">
                                                        <span class="hope-rbac-sub-icon"><i class="fa {{ $row['icon'] }}"></i></span>
                                                        <div class="hope-rbac-sub-text">
                                                            <strong class="hope-perm-sub">{{ $row['name'] }}</strong>
                                                            <small>{{ ucfirst($row['action']) }} &middot; {{ $row['permission'] }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                @foreach($selectedRoles as $role)
                                                    <td class="hope-compare-cell">
                                                        @if($row['present'][$role->id])
                                                            <span class="hope-compare-yes" title="{{ $role->name }} has {{ $row['name'] }}"
                                                                aria-label="{{ $role->name }} has {{ $row['name'] }}">
                                                                <i class="fa fa-check" aria-hidden="true"></i>
                                                            </span>
                                                        @else
                                                            <span class="hope-compare-no" title="{{ $role->name }} does not have {{ $row['name'] }}"
                                                                aria-label="{{ $role->name }} does not have {{ $row['name'] }}">
                                                                <i class="fa fa-minus" aria-hidden="true"></i>
                                                            </span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                                <td class="hope-compare-status-cell">
                                                    <span class="hope-compare-status is-{{ $row['status'] }}">{{ $row['label'] }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    @endforeach
                </div>

                <div class="hope-rbac-empty" id="compareEmptyState" hidden>
                    <span class="hope-empty-icon"><i class="fa fa-search"></i></span>
                    <strong>No matching permissions</strong>
                    <p>Try another search or turn off "Differences only".</p>
                </div>
            </div>
        </div>
    @else
        <div class="box hope-role-card">
            <div class="hope-rbac-empty hope-compare-idle">
                <span class="hope-empty-icon"><i class="fa fa-exchange"></i></span>
                <strong>Choose two or three roles to compare</strong>
                <p>Select roles above, then select Compare roles to see shared, extra and missing permissions for each component.</p>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        var $roleChecks = $('.compare-role-check');

        function syncComparePicker() {
            var selected = $roleChecks.filter(':checked').length;
            $('#compareSelectedCount').text(selected);
            $('.hope-compare-role-option').each(function() {
                $(this).toggleClass('is-selected', $(this).find('.compare-role-check').is(':checked'));
            });
            $('#compareSubmit').prop('disabled', selected < 2 || selected > 3);
            var hint = selected < 2
                ? 'Select at least 2 roles to compare.'
                : (selected > 3 ? 'Choose no more than 3 roles.' : selected + ' roles selected. Ready to compare.');
            $('#comparePickerHint').text(hint);
        }

        $roleChecks.on('change', function() {
            if ($(this).is(':checked') && $roleChecks.filter(':checked').length > 3) {
                $(this).prop('checked', false);
                toastr.error('You can compare up to 3 roles at a time.', 'Limit reached');
            }
            syncComparePicker();
        });
        syncComparePicker();

        var $rows = $('.hope-compare-row');

        function filterComparison() {
            var query = $.trim($('#compareSearch').val()).toLowerCase();
            var diffOnly = $('#compareDiffOnly').is(':checked');
            var totalRows = $rows.length;
            var visibleRows = 0;

            $('.hope-compare-component').each(function() {
                var $card = $(this);
                var cardSearch = ($card.data('search') || '').toString().toLowerCase();
                var cardMatches = query !== '' && cardSearch.indexOf(query) !== -1;
                var cardVisible = 0;

                $card.find('.hope-compare-row').each(function() {
                    var $row = $(this);
                    var rowSearch = ($row.data('search') || '').toString().toLowerCase();
                    var matchQuery = query === '' || cardMatches || rowSearch.indexOf(query) !== -1;
                    var matchDiff = !diffOnly || $row.hasClass('is-diff');
                    var show = matchQuery && matchDiff;
                    $row.css('display', show ? '' : 'none');
                    if (show) {
                        cardVisible++;
                        visibleRows++;
                    }
                });

                $card.css('display', cardVisible > 0 ? '' : 'none');
            });

            $('#compareEmptyState').prop('hidden', visibleRows > 0);
            $('#compareVisibleCount').text((query === '' && !diffOnly) ? totalRows + ' permissions' : visibleRows + ' of ' + totalRows + ' permissions');
        }

        if ($rows.length) {
            $('#compareSearch').on('input', filterComparison);
            $('#compareDiffOnly').on('change', filterComparison);
            filterComparison();
        }
    });
</script>
@endsection
