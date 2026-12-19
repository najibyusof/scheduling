@extends('layouts.master')
@section('contentHeader')
@php
    $totalRoles = $roles->count();
    $totalCampuses = $campus->count();
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-user-plus"></i> Create User</span></h1>
    <p class="hope-page-subtitle">Add a new user account, assign system roles, and choose the default role and working campus.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-user"></i>New account</span>
        <span><i class="fa fa-tags"></i>{{ $totalRoles }} {{ $totalRoles === 1 ? 'role' : 'roles' }}</span>
        <span><i class="fa fa-building"></i>{{ $totalCampuses }} {{ $totalCampuses === 1 ? 'campus' : 'campuses' }}</span>
    </div>
</div>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="hope-role-page hope-role-form-page hope-user-form-page">
    <form role="form" id="createUserForm">
        @csrf
        <div class="hope-role-form-grid">
            <div class="hope-user-form-main">
                <div class="box hope-role-card hope-role-form-card">
                    <div class="box-header hope-card-head">
                        <div>
                            <h3 class="box-title"><i class="fa fa-id-card"></i> User details</h3>
                            <p class="hope-card-subtitle">Enter the account name and staff details. Fields marked with * are required.</p>
                        </div>
                        <span class="hope-role-form-badge"><i class="fa fa-user-plus"></i> New user</span>
                    </div>
                    <div class="box-body hope-role-form-body">
                        <div class="hope-user-field-grid">
                            <div class="form-group">
                                <label for="name">Full Name <span class="text-red">*</span></label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-user"></i>
                                    <input type="text" id="name" name="name" required="true" class="form-control"
                                        placeholder="e.g. Nur Aisyah" autocomplete="off"/>
                                </div>
                                <small class="hope-role-hint">Display name shown in user lists and reports.</small>
                            </div>
                            <div class="form-group">
                                <label for="username">Staff ID <span class="text-red">*</span></label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-barcode"></i>
                                    <input type="text" id="username" name="username" required="true" class="form-control"
                                        placeholder="e.g. A123456" autocomplete="off"/>
                                </div>
                                <small class="hope-role-hint">Used to sign in. The initial password is the Staff ID.</small>
                            </div>
                            <div class="form-group">
                                <label for="shortname">Short Name <span class="text-red">*</span></label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-sort-alpha-asc"></i>
                                    <input type="text" id="shortname" name="shortname" maxlength="10" required="true" class="form-control"
                                        placeholder="e.g. NA" autocomplete="off"/>
                                </div>
                                <small class="hope-role-hint">Up to 10 characters, shown in timetables.</small>
                            </div>
                            <div class="form-group">
                                <label for="grade">Grade</label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-graduation-cap"></i>
                                    <input type="text" id="grade" name="grade" class="form-control"
                                        placeholder="Optional" autocomplete="off"/>
                                </div>
                                <small class="hope-role-hint">Optional staff grade or position.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box hope-role-card hope-user-card">
                    <div class="box-header hope-card-head">
                        <div>
                            <h3 class="box-title"><i class="fa fa-users"></i> System roles</h3>
                            <p class="hope-card-subtitle">Assign at least one role. Set the default role and default working campus with the radio buttons.</p>
                        </div>
                        <div class="hope-head-actions">
                            <button type="button" class="btn btn-primary btn-sm assignRole">
                                <i class="fa fa-plus"></i> Assign Role
                            </button>
                        </div>
                    </div>
                    <div class="box-body hope-user-role-body">
                        <div class="table-responsive">
                            <table id="result" class="table table-striped hope-user-role-table">
                                <thead>
                                    <tr>
                                        <th>Role Name</th>
                                        <th>Default Role</th>
                                        <th>State</th>
                                        <th>Campus</th>
                                        <th>Default Campus</th>
                                        <th>Department</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <p class="hope-user-role-hint">
                            <i class="fa fa-info-circle"></i>
                            Use <strong>Assign Role</strong> to add a role row. State, campus, and department can stay blank when a role has no campus scope.
                        </p>
                    </div>
                </div>
            </div>

            <aside class="hope-role-form-side">
                <section class="box hope-role-card hope-role-side-card">
                    <div class="box-header hope-card-head">
                        <div>
                            <h3 class="box-title"><i class="fa fa-check-square-o"></i> Before you save</h3>
                            <p class="hope-card-subtitle">A quick check for the new account.</p>
                        </div>
                    </div>
                    <div class="box-body hope-role-side-body">
                        <p class="hope-role-side-lead">Complete these steps so the new user can sign in and open the right pages.</p>
                        <ol class="hope-role-steps">
                            <li>
                                <span>1</span>
                                <div>
                                    <strong>Enter account details</strong>
                                    <p>Full name, Staff ID, and short name are required.</p>
                                </div>
                            </li>
                            <li>
                                <span>2</span>
                                <div>
                                    <strong>Assign at least one role</strong>
                                    <p>Use Assign Role, then choose a role in the new row.</p>
                                </div>
                            </li>
                            <li>
                                <span>3</span>
                                <div>
                                    <strong>Set default access</strong>
                                    <p>Choose the default role and working campus, then save.</p>
                                </div>
                            </li>
                        </ol>
                        <ul class="hope-role-facts">
                            <li><span>Account status</span><strong>Active</strong></li>
                            <li><span>Initial password</span><strong>Staff ID</strong></li>
                            <li><span>Roles needed</span><strong>At least 1</strong></li>
                        </ul>
                    </div>
                </section>
                <section class="hope-role-tip-card">
                    <i class="fa fa-lightbulb-o"></i>
                    <div>
                        <strong>Use clear names</strong>
                        <p>Enter the full staff name and a short name that is easy to read in a timetable.</p>
                    </div>
                </section>
            </aside>
        </div>

        <div class="hope-role-form-footer hope-user-form-footer">
            <div class="hope-role-form-footer-left">
                <a href="{{ route('viewuser') }}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Back to users
                </a>
            </div>
            <div class="hope-role-form-footer-right">
                <a href="{{ route('createuser') }}" class="btn btn-default">
                    <i class="fa fa-refresh"></i> Reset
                </a>
                <a href="{{ route('viewuser') }}" class="btn btn-default">
                    <i class="fa fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary btn-lg createUser">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </form>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        var roles = {!! json_encode($roles->toArray(), JSON_HEX_TAG) !!};
        var states = {!! json_encode($states->toArray(), JSON_HEX_TAG) !!};
        var campus = {!! json_encode($campus->toArray(), JSON_HEX_TAG) !!};
        var department = {!! json_encode($department->toArray(), JSON_HEX_TAG) !!};
        var dataset = [];

        function removeRow(obj){
            swal({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if(result.value == true){
                    $(obj).closest('tr').remove();
                }
            });
        }

        function getCampus(a,b){
            var ddCampus = "<select class='form-control' onchange='getDepartment(\"" + a + "\", this)'>";
            ddCampus += "<option value=''>Select Campus</option>";
            for (var i=0; i<campus.length; i++){
                if (eval($(b).val())===eval(campus[i].state_id)){
                    ddCampus += "<option value='" + campus[i].id + "'>" + campus[i].code + " - " + campus[i].name + "</option>";
                }
            }
            ddCampus += "</select>";
            $("#dvCampus" + a).html(ddCampus);
        }

        function getDepartment(a,b){
            var ddDepartment = "<select class='form-control'>";
            ddDepartment += "<option value=''>Select Department</option>";
            for (var i=0; i<department.length; i++){
                if (eval($(b).val())===eval(department[i].campus.id)){
                    ddDepartment += "<option value='" + department[i].zone_id + "'>" + department[i].zone.code + " - " + department[i].zone.name + "</option>";
                }
            }
            ddDepartment += "</select>";
            $("#dvDepartment" + a).html(ddDepartment);
        }

        $(document).ready(function() {
            var arr;
            var tmp = {};

            //refreshData(dataset);

            $('body').on('click','.assignRole',function () {
                var objID = Math.floor((Math.random() * 1000) + 1);
                var obj = "<tr>";

                var ddRole = "<select class='form-control'>";
                ddRole += "<option value=''>Select Role</option>";
                for (var i=0; i<roles.length; i++){
                    ddRole += "<option value='" + roles[i].id + "'>" + roles[i].name + "</option>";
                }
                ddRole += "</select>";

                var ddState = "<select class='form-control' onchange='getCampus(\"" + objID + "\", this)'>";
                ddState += "<option value=''>Select State</option>";
                for (var i=0; i<states.length; i++){
                    ddState += "<option value='" + states[i].id + "'>" + states[i].state_name + "</option>";
                }
                ddState += "</select>";

                obj += "<td>" + ddRole + "</td>";
                obj += "<td align='center'><input type='radio' name='radRole' title='Set this as default role' style='cursor:pointer'></td>";
                obj += "<td>" + ddState + "</td>";
                obj += "<td id='dvCampus" + objID + "'><select class='form-control'><option value=''>Select Campus</option></select></td>";
                obj += "<td align='center'><input type='radio' name='radCampus' title='Set this as working campus'  style='cursor:pointer'></td>";
                obj += "<td id='dvDepartment" + objID + "'><select class='form-control'><option value=''>Select Department</option></select></td>";
                obj += "<td align='right'><button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button></td>";
                obj += "</tr>";
                $("#result").append(obj);
            });


            $('.createUser').click(function(event){

                event.preventDefault();

                var table = document.getElementById("result");
                var data="";
                for (var i = 1; i< table.rows.length;  i++) {
                    row = table.rows[i];
                    for (var j=0; j<6;  j++) {
                        col = row.cells[j];
                        if (j==0){
                            if (data==""){
                                data += col.firstChild.value;
                            }  else {
                                data += "|" + col.firstChild.value;
                            }
                        }

                        if (j>0){
                            if (j==1 || j==4){
                                console.log(col.getElementsByTagName('input')[0]);
                                if (col.getElementsByTagName('input')[0].checked==true){
                                    data += "~1";
                                } else {
                                    data += "~0";
                                }
                            } else {
                                data += "~" + col.firstChild.value;
                            }
                        }
                    }
                }


                if (data==""){
                    toastr.error("Please assign atleast one role", 'Failure!');
                    return;
                }


                var fd = new FormData($("#createUserForm")[0]);
                fd.append('lstRole',data);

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
                            url: '{{ route('storeuser') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('viewuser') }}';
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
                                            positionClass: 'toast-bottom-right',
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
                });
            });
        });

    </script>

@endsection
