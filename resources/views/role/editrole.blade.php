@extends('layouts.master')

@php
    $coverage = \App\Support\RbacAccess::coverage($role->permissions->pluck('name')->all());
    $availableCount = $coverage['available'];
    $componentCount = $coverage['total_components'];
    $grantedCount = $coverage['granted'];
    $percentage = $coverage['percentage'];
    $coveredComponentCount = $coverage['covered_components'];
    $protectedRoleNames = \App\Support\RbacAccess::PROTECTED_ROLES;
    $isSystemRole = in_array($role->name, $protectedRoleNames, true);
    $roleIsActive = strtoupper((string) $role->isActive) === 'Y';
    $canAccessRights = false;
    try {
        $canAccessRights = auth()->user()->rolesession && auth()->user()->rolesession->hasPermissionTo('view-accessrights');
    } catch (\Throwable $e) {
        $canAccessRights = false;
    }
@endphp

@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-pencil-square-o"></i> Edit System Role</span></h1>
    <p class="hope-page-subtitle">Update the role name and description. Access rights stay unchanged until you edit them in Access Rights.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-user"></i>{{ $role->name }}</span>
        <span><i class="fa {{ $roleIsActive ? 'fa-check-circle' : 'fa-minus-circle' }}"></i>{{ $roleIsActive ? 'Active role' : 'Inactive role' }}</span>
        <span><i class="fa fa-shield"></i>{{ $isSystemRole ? 'System role' : 'Custom role' }}</span>
    </div>
</div>
@endsection

@section('content')
@if(session('successStatus'))
    <input type="hidden" id="hidEditStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
@else
    <input type="hidden" id="hidEditStatus" value="-">
@endif
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="hope-role-page hope-role-form-page">
    <section class="hope-rbac-overview" aria-label="Role preview">
        <article class="hope-rbac-role-card">
            <span class="hope-rbac-role-avatar{{ $isSystemRole ? ' is-system' : '' }}" id="rolePreviewAvatar">{{ strtoupper(substr($role->name, 0, 1)) }}</span>
            <div class="hope-rbac-role-copy">
                <span class="hope-rbac-eyebrow">RBAC role profile</span>
                <h2 id="rolePreviewName">{{ $role->name }}</h2>
                <p id="rolePreviewDescription">{{ $role->description ?: 'No description yet.' }}</p>
                <div class="hope-rbac-role-tags">
                    <span class="hope-status-pill {{ $roleIsActive ? 'is-active' : 'is-inactive' }}">
                        <i class="fa {{ $roleIsActive ? 'fa-check-circle' : 'fa-minus-circle' }}"></i>
                        {{ $roleIsActive ? 'Active' : 'Inactive' }}
                    </span>
                    <span class="hope-rbac-tag"><i class="fa fa-shield"></i>{{ $isSystemRole ? 'System role' : 'Custom role' }}</span>
                    <span class="hope-rbac-tag"><i class="fa fa-cubes"></i>{{ $coveredComponentCount }} of {{ $componentCount }} components</span>
                </div>
            </div>
        </article>

        <div class="hope-rbac-metrics">
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-blue"><i class="fa fa-th-large"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $componentCount }}</strong>
                    <span>Components</span>
                    <small>{{ $coveredComponentCount }} covered by this role</small>
                </div>
            </article>
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-teal"><i class="fa fa-check-square-o"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $grantedCount }}<small>/{{ $availableCount }}</small></strong>
                    <span>Permissions</span>
                    <div class="hope-rbac-tile-progress"><span style="width: {{ $percentage }}%"></span></div>
                </div>
            </article>
            <article class="hope-rbac-metric hope-rbac-metric-ring">
                <div class="hope-rbac-ring" style="--ring-value: {{ $percentage }}%;">
                    <span>{{ $percentage }}%</span>
                </div>
                <div class="hope-rbac-metric-body">
                    <strong>Coverage</strong>
                    <span>Role access</span>
                    <small>Selected permissions</small>
                </div>
            </article>
        </div>
    </section>

    <div class="hope-role-form-grid">
        <div class="box hope-role-card hope-role-form-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-id-card"></i> Role details</h3>
                    <p class="hope-card-subtitle">Give this role a clear name and short description. Both fields are required.</p>
                </div>
                <span class="hope-role-form-badge"><i class="fa fa-pencil"></i> Editing role</span>
            </div>
            <form role="form" id="editSystemRoleForm">
                @csrf
                <div class="box-body hope-role-form-body">
                    <div class="form-group">
                        <label for="name">System Role Name <span class="text-red">*</span></label>
                        <div class="hope-role-input-wrap">
                            <i class="fa fa-shield"></i>
                            <input type="text" id="name" name="name" required="true" value="{{ $role->name }}"
                                class="form-control" placeholder="e.g. Timetable Coordinator" autocomplete="off">
                        </div>
                        <small class="hope-role-hint">Shown in the role list, user assignments and access rights.</small>
                    </div>
                    <div class="form-group">
                        <label for="description">System Role Description <span class="text-red">*</span></label>
                        <textarea class="form-control" id="description" name="description" required
                            placeholder="Describe the duties and scope of this role.">{{ $role->description }}</textarea>
                        <small class="hope-role-hint">Explain who uses this role and what they manage.</small>
                    </div>
                </div>
                <div class="box-footer hope-role-form-footer">
                    <div class="hope-role-form-footer-left">
                        <a href="{{ route('role.list') }}" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Back to roles
                        </a>
                    </div>
                    <div class="hope-role-form-footer-right">
                        <a href="{{ route('role.edit', encrypt($role->id)) }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Reset
                        </a>
                        <a href="{{ route('role.list') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                        <button type="submit" data-action="stay" class="btn btn-primary btn-lg editSystemRole">
                            <i class="fa fa-save"></i> Save changes
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <aside class="hope-role-form-side">
            <section class="box hope-role-card hope-role-side-card">
                <div class="box-header hope-card-head">
                    <div>
                        <h3 class="box-title"><i class="fa fa-key"></i> RBAC access</h3>
                        <p class="hope-card-subtitle">Role details and permissions are separate.</p>
                    </div>
                </div>
                <div class="box-body hope-role-side-body">
                    <p class="hope-role-side-lead">Editing this form does not change access rights. Use Access Rights to add or remove permissions.</p>
                    <div class="hope-role-access-panel">
                        <div class="hope-role-access-top">
                            <span>Access coverage</span>
                            <strong>{{ $grantedCount }} / {{ $availableCount }}</strong>
                        </div>
                        <div class="hope-role-progress" role="presentation">
                            <span style="width: {{ $percentage }}%"></span>
                        </div>
                        <small>{{ $coveredComponentCount }} of {{ $componentCount }} components covered &middot; {{ $percentage }}%</small>
                    </div>
                    @if($canAccessRights)
                        <a href="{{ route('role.viewaccessright', encrypt($role->id)) }}" class="btn btn-info btn-block">
                            <i class="fa fa-key"></i> Open Access Rights
                        </a>
                    @endif
                    <ul class="hope-role-facts">
                        <li><span>Role type</span><strong>{{ $isSystemRole ? 'System role' : 'Custom role' }}</strong></li>
                        <li><span>Status</span><strong>{{ $roleIsActive ? 'Active' : 'Inactive' }}</strong></li>
                        <li><span>Permissions</span><strong>{{ $grantedCount }} of {{ $availableCount }} granted</strong></li>
                    </ul>
                </div>
            </section>
            <section class="hope-role-tip-card">
                <i class="fa fa-lightbulb-o"></i>
                <div>
                    <strong>Need to change access?</strong>
                    <p>Open Access Rights and save the permission matrix for this role.</p>
                </div>
            </section>
        </aside>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        if ($("#hidEditStatus").val() != "-") {
            toastr.success($("#hidEditStatus").val(), 'Success!');
            $("#hidEditStatus").val("-");
        }

        $('#name, #description').on('input', function() {
            var name = $.trim($('#name').val());
            var description = $.trim($('#description').val());
            var displayName = name !== '' ? name : 'Unnamed role';

            $('#rolePreviewName').text(displayName);
            $('#rolePreviewAvatar').text(displayName.charAt(0).toUpperCase() || '?');
            $('#rolePreviewDescription').text(description !== '' ? description : 'No description yet.');
        });

        $('.editSystemRole').click(function(event){

            event.preventDefault();

            var fd = new FormData($("#editSystemRoleForm")[0]);

            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, update it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: '{{ route('role.update',encrypt($role->id)) }}',
                        data: fd,
                        dataType:'JSON',
                        type:'POST',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            window.location.href = '{{ route('role.list') }}';
                        },
                        error: function(jqXhr, json, errorThrown){
                            var errors = jqXhr.responseJSON;
                            toastr.error(errors.message, 'Failure!');
                            $.each(errors['errors'], function (index, value)
                            {
                                setTimeout(function() {
                                    toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    showMethod: 'slideDown',
                                    positionClass : 'toast-bottom-right',
                                    timeOut: 4000
                                    };
                                    toastr.error(value);
                                }, 100);
                            });
                        }
                    });
                }
            }).catch(function(){
                toastr.error('Data not updated.', 'Canceled!');
            })
        });
    });
</script>
@endsection
