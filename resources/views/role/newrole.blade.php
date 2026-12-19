@extends('layouts.master')

@php
    $coverage = \App\Support\RbacAccess::coverage([]);
    $availableCount = $coverage['available'];
    $componentCount = $coverage['total_components'];
    $subComponentCount = \App\Support\RbacAccess::models()->count();
@endphp

@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-user-plus"></i> Create System Role</span></h1>
    <p class="hope-page-subtitle">Create a role and describe what it is for. You can set its RBAC permissions after you save.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-shield"></i>New custom role</span>
        <span><i class="fa fa-th-large"></i>{{ $componentCount }} components</span>
        <span><i class="fa fa-key"></i>{{ $availableCount }} permissions</span>
    </div>
</div>
@endsection

@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="hope-role-page hope-role-form-page">
    <section class="hope-rbac-overview" aria-label="Role preview">
        <article class="hope-rbac-role-card">
            <span class="hope-rbac-role-avatar" id="rolePreviewAvatar">N</span>
            <div class="hope-rbac-role-copy">
                <span class="hope-rbac-eyebrow">New RBAC role profile</span>
                <h2 id="rolePreviewName">New system role</h2>
                <p id="rolePreviewDescription">Add a name and description to preview how this role will appear.</p>
                <div class="hope-rbac-role-tags">
                    <span class="hope-rbac-tag"><i class="fa fa-shield"></i>Custom role</span>
                    <span class="hope-rbac-tag"><i class="fa fa-cubes"></i>{{ $componentCount }} components</span>
                </div>
            </div>
        </article>

        <div class="hope-rbac-metrics">
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-blue"><i class="fa fa-th-large"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $componentCount }}</strong>
                    <span>Components</span>
                    <small>{{ $subComponentCount }} sub-components</small>
                </div>
            </article>
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-teal"><i class="fa fa-check-square-o"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>{{ $availableCount }}</strong>
                    <span>Available permissions</span>
                    <small>Set in Access Rights</small>
                </div>
            </article>
            <article class="hope-rbac-metric">
                <span class="hope-rbac-metric-icon tone-amber"><i class="fa fa-eye"></i></span>
                <div class="hope-rbac-metric-body">
                    <strong>2</strong>
                    <span>Starter permissions</span>
                    <small>View reports</small>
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
                <span class="hope-role-form-badge"><i class="fa fa-pencil"></i> New role</span>
            </div>
            <form role="form" id="createSystemRoleForm">
                @csrf
                <div class="box-body hope-role-form-body">
                    <div class="form-group">
                        <label for="name">System Role Name <span class="text-red">*</span></label>
                        <div class="hope-role-input-wrap">
                            <i class="fa fa-shield"></i>
                            <input type="text" id="name" name="name" required="true" class="form-control"
                                placeholder="e.g. Timetable Coordinator" autocomplete="off">
                        </div>
                        <small class="hope-role-hint">Shown in the role list, user assignments and access rights.</small>
                    </div>
                    <div class="form-group">
                        <label for="description">System Role Description <span class="text-red">*</span></label>
                        <textarea class="form-control" id="description" name="description" required
                            placeholder="Describe the duties and scope of this role."></textarea>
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
                        <a href="{{ route('role.create') }}" class="btn btn-default">
                            <i class="fa fa-refresh"></i> Reset
                        </a>
                        <a href="{{ route('role.list') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                        <button type="submit" data-action="stay" class="btn btn-primary btn-lg createSystemRole">
                            <i class="fa fa-save"></i> Save role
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
                        <p class="hope-card-subtitle">What happens after you save.</p>
                    </div>
                </div>
                <div class="box-body hope-role-side-body">
                    <p class="hope-role-side-lead">New roles start with two view permissions:</p>
                    <ul class="hope-role-starter-list">
                        <li>
                            <span class="hope-role-starter-icon"><i class="fa fa-eye"></i></span>
                            <div>
                                <strong>View Timetable Report</strong>
                                <small>view-timetablereport</small>
                            </div>
                        </li>
                        <li>
                            <span class="hope-role-starter-icon"><i class="fa fa-eye"></i></span>
                            <div>
                                <strong>View KS Hour Report</strong>
                                <small>view-ksreport</small>
                            </div>
                        </li>
                    </ul>
                    <ol class="hope-role-steps">
                        <li>
                            <span>1</span>
                            <div>
                                <strong>Save role details</strong>
                                <p>Create the role with its name and description.</p>
                            </div>
                        </li>
                        <li>
                            <span>2</span>
                            <div>
                                <strong>Open Access Rights</strong>
                                <p>Use the Access Rights button in the role list.</p>
                            </div>
                        </li>
                        <li>
                            <span>3</span>
                            <div>
                                <strong>Choose permissions</strong>
                                <p>Grant rights by component and save.</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </section>
            <section class="hope-role-tip-card">
                <i class="fa fa-lightbulb-o"></i>
                <div>
                    <strong>Keep the name clear</strong>
                    <p>Use the duty or scope, such as "Timetable Coordinator" or "Faculty AR Reviewer".</p>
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
        $('#name, #description').on('input', function() {
            var name = $.trim($('#name').val());
            var description = $.trim($('#description').val());
            var displayName = name !== '' ? name : 'New system role';

            $('#rolePreviewName').text(displayName);
            $('#rolePreviewAvatar').text(displayName.charAt(0).toUpperCase() || 'N');
            $('#rolePreviewDescription').text(description !== '' ? description : 'Add a name and description to preview how this role will appear.');
        });

        $('.createSystemRole').click(function(event){

            event.preventDefault();

            var fd = new FormData($("#createSystemRoleForm")[0]);

            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, create it!'
            }).then((result) => {
                if (result.value == true) {
                    $.ajax({
                        url: '{{ route('role.store') }}',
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
                toastr.error('Data not created.', 'Canceled!');
            })
        });
    });
</script>
@endsection
