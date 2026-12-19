@extends('layouts.master')
@section('contentHeader')
@php
    $profileRoleCount = $userroles->count();
    $profileName = optional($user)->name ?: 'User profile';
@endphp
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-user-circle-o"></i> Edit User Profile</span></h1>
    <p class="hope-page-subtitle">Update your account details. Role assignments are shown for reference and cannot be changed here.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-user"></i>{{ $profileName }}</span>
        <span><i class="fa fa-tags"></i>{{ $profileRoleCount }} {{ $profileRoleCount === 1 ? 'role' : 'roles' }}</span>
        <span><i class="fa fa-lock"></i>Role access is read-only</span>
    </div>
</div>
@endsection
@section('content')
<div class="hope-role-page hope-role-form-page hope-user-form-page">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif
    <form role="form" id="editUserForm">
        @csrf
        <div class="hope-role-form-grid">
            <div class="hope-user-form-main">
                <div class="box hope-role-card hope-role-form-card">
                    <div class="box-header hope-card-head">
                        <div>
                            <h3 class="box-title"><i class="fa fa-id-card"></i> Profile details</h3>
                            <p class="hope-card-subtitle">Update your name and staff details. Fields marked with * are required.</p>
                        </div>
                        <span class="hope-role-form-badge"><i class="fa fa-user"></i> My profile</span>
                    </div>
                    <div class="box-body hope-role-form-body">
                        <div class="hope-user-field-grid">
                            <div class="form-group">
                                <label for="name">Full Name <span class="text-red">*</span></label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-user"></i>
                                    <input type="text" id="name" name="name" required="true" value="{{ optional($user)->name }}" class="form-control"/>
                                </div>
                                <small class="hope-role-hint">Display name shown in user lists and reports.</small>
                            </div>
                            <div class="form-group">
                                <label for="username">Staff ID <span class="text-red">*</span></label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-barcode"></i>
                                    <input type="text" id="username" name="username" required="true" value="{{ optional($user)->username }}" class="form-control"/>
                                </div>
                                <small class="hope-role-hint">Used to sign in and identify your account.</small>
                            </div>
                            <div class="form-group">
                                <label for="shortname">Short Name <span class="text-red">*</span></label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-sort-alpha-asc"></i>
                                    <input type="text" id="shortname" name="shortname" maxlength="10" required="true" value="{{optional($user)->shortname}}" class="form-control"/>
                                </div>
                                <small class="hope-role-hint">Up to 10 characters, shown in timetables.</small>
                            </div>
                            <div class="form-group">
                                <label for="grade">Grade</label>
                                <div class="hope-role-input-wrap">
                                    <i class="fa fa-graduation-cap"></i>
                                    <input type="text" id="grade" name="grade" value="{{ optional($user)->grade }}" class="form-control"/>
                                </div>
                                <small class="hope-role-hint">Optional staff grade or position.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="box hope-role-card hope-user-card">
                    <div class="box-header hope-card-head">
                        <div>
                            <h3 class="box-title"><i class="fa fa-users"></i> Role access</h3>
                            <p class="hope-card-subtitle">These role assignments come from the user administrator and are read-only here.</p>
                        </div>
                        <span class="hope-role-form-badge"><i class="fa fa-lock"></i> Read-only</span>
                    </div>
                    <div class="box-body hope-user-role-body">
                        <div class="table-responsive">
                            <table id="result" class="table table-striped hope-user-role-table hope-user-role-readonly">
                                <thead>
                                    <tr>
                                        <th>Role Name</th>
                                        <th>Default Role</th>
                                        <th>State</th>
                                        <th>Campus</th>
                                        <th>Default Campus</th>
                                        <th>Department</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($userroles as $userrole)
                                @php $r = rand(100,200); @endphp
                                <tr>
                                    <td><input type="text" name="displayrole" value="{{ optional($userrole->roles)->name}}" disabled></td>
                                    <td><input type="radio" name="radRole" title="Set this as default role" style="cursor:pointer" {{$user->role_id==$userrole->role_id? 'checked':''}} disabled></td>
                                    <td><input type="text" name="displayrole" size="30" value="{{ optional(optional($userrole->campus)->state)->state_code }} - {{ optional(optional($userrole->campus)->state)->state_name}}" disabled></td>
                                    <td id="dvCampus{{$r}}"><input type="text" name="displayrole" size="30" value="{{ optional($userrole->campus)->code}} - {{ optional($userrole->campus)->name }}" disabled></td>
                                    <td><input type="radio" name="radCampus" style="cursor:pointer" {{$user->campus_id==$userrole->campus_id? 'checked':''}} disabled></td>
                                    <td id="dvDepartment{{$r}}"><input type="text" name="displayrole" size="30" value="{{ optional($userrole->department)->code}} - {{ optional($userrole->department)->name}}" disabled></td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="hope-user-role-hint">
                            <i class="fa fa-info-circle"></i>
                            To change roles or campus access, contact a user administrator.
                        </p>
                    </div>
                </div>
            </div>

            <aside class="hope-role-form-side">
                <section class="box hope-role-card hope-role-side-card">
                    <div class="box-header hope-card-head">
                        <div>
                            <h3 class="box-title"><i class="fa fa-id-badge"></i> Profile summary</h3>
                            <p class="hope-card-subtitle">Current details for your account.</p>
                        </div>
                    </div>
                    <div class="box-body hope-role-side-body">
                        <div class="hope-user-summary">
                            <span class="hope-user-avatar">{{ strtoupper(substr($profileName, 0, 1)) }}</span>
                            <div class="hope-user-name-text">
                                <strong>{{ $profileName }}</strong>
                                <small>{{ optional($user)->username ?: 'No Staff ID' }}</small>
                            </div>
                        </div>
                        <ul class="hope-role-facts">
                            <li><span>Short name</span><strong>{{ optional($user)->shortname ?: '-' }}</strong></li>
                            <li><span>Grade</span><strong>{{ optional($user)->grade ?: '-' }}</strong></li>
                            <li><span>Assigned roles</span><strong>{{ $profileRoleCount }}</strong></li>
                        </ul>
                    </div>
                </section>
                <section class="hope-role-tip-card">
                    <i class="fa fa-lightbulb-o"></i>
                    <div>
                        <strong>Short name tip</strong>
                        <p>Changing your full name can update the short name automatically. Check the short name before you save.</p>
                    </div>
                </section>
            </aside>
        </div>

        <div class="hope-role-form-footer hope-user-form-footer">
            <div class="hope-role-form-footer-left">
                <a href="{{ route('home') }}" class="btn btn-default">
                    <i class="fa fa-arrow-left"></i> Back to home
                </a>
            </div>
            <div class="hope-role-form-footer-right">
                <a href="{{ route('edituserprofile',encrypt($user->users_id)) }}" class="btn btn-default">
                    <i class="fa fa-refresh"></i> Reset
                </a>
                <a href="{{ route('home') }}" class="btn btn-default">
                    <i class="fa fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary btn-lg editUser">
                    <i class="fa fa-save"></i> Save
                </button>
            </div>
        </div>
    </form>
</div>

@include('adminLTE.partial.delModal')
@endsection
@section('scripts')

    <script type="text/javascript">
        var roles = {!! json_encode($roles->toArray(), JSON_HEX_TAG) !!};
        var states = {!! json_encode($states->toArray(), JSON_HEX_TAG) !!};
        var campus = {!! json_encode($campuses->toArray(), JSON_HEX_TAG) !!};
        var department = {!! json_encode($departments->toArray(), JSON_HEX_TAG) !!};
        var dataset = [];

        function removeRow(obj){
            $(obj).closest('tr').remove();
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
                if (eval($(b).val())===eval(department[i].campus_id)){
                    ddDepartment += "<option value='" + department[i].zone.id + "'>" + department[i].zone.code + " - " + department[i].zone.name + "</option>";
                }
            }
            ddDepartment += "</select>";
            $("#dvDepartment" + a).html(ddDepartment);
        }

        $(document).ready(function() {
            var arr;
            var tmp = {};

            $("#name").change(function(){
                var longname = $("#name").val().split(/\s+/);
                longname = longname.slice(0,3);
                $("#shortname").val("");
                for(var i = 0; i < longname.length; ++i){
                    $("#shortname").val(function(){
                        return this.value + longname[i].charAt(0);
                    });
                }
            });

            if ($("#hidStatus").val()!="-"){
                toastr.success($("#hidStatus").val(), 'Success!');
                $("#hidStatus").val("-");
            }

            $('body').on('click','.assignRole',function () {
                var objID = Math.floor((Math.random() * 1000) + 1);
                var obj = "<tr>";

                var ddRole = "<select class='form-control'>";
                ddRole += "<option>Select Role</option>";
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

            $('.editUser').click(function(event){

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

                var fd = new FormData($("#editUserForm")[0]);
                fd.append('lstRole',data);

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
                            url: '{{ route('updateuserprofile',encrypt($user->users_id)) }}',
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
                });
            });
        });

    </script>

@endsection
