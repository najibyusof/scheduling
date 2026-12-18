@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Edit User</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    @if( session('successStatus') )
        <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
        {{ session()->forget('successStatus') }}
    @else
        <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12">
        <div class="box box-primary">
            <form role="form" id="editUserForm">
                @csrf
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Full Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" value="{{ $user->name }}" class="form-control"/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Staff ID</label><span class="text-red">*</span>
                            <input type="text" id="username" name="username" required="true" value="{{ $user->username }}" class="form-control"/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Short Name</label><span class="text-red">*</span>
                            <input type="text" id="shortname" name="shortname" maxlength="10" required="true" value="{{$user->shortname}}" class="form-control"/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Grade</label>
                            <input type="text" id="grade" name="grade" value="{{ $user->grade }}" class="form-control"/>
                        </div>
                    </div>
                </div>
            </div>

            <h4>
                <span>
                    <p class="fa fa-users"></p>&nbsp;Role
                    <span class="pull-right">
                    <button type="button" class="btn btn-primary btn-sm assignRole"><i class="fa fa-plus" style="margin-right: 10px;"></i>Add Role</button>
                </span>
                </span>
            </h4>
            <div class="box box-primary">
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <table id="result" class="table table-striped">
                                <tr>
                                    <th>Role Name</th>
                                    <th>Default Role</th>
                                    <th>State</th>
                                    <th>Campus</th>
                                    <th>Default Campus</th>
                                    <th>Department</th>
                                    <th>&nbsp;</th>
                                </tr>
                                @foreach ($userroles as $userrole)
                                @php $r = rand(100,200); @endphp
                                <tr>
                                    <td><select class="form-control">
                                            <option>Select Role</option>
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id}}" {{ $userrole->role_id==$role->id? 'selected':''}} required>{{ $role->name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td align="center"><input type="radio" name="radRole" id='radRole' title="Set this as default role" style="cursor:pointer" {{ $user->role_id==$userrole->role_id? 'checked':'' }}></td>
                                    <td><select class="form-control" onchange="getCampus({{$r}},this)">
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id}}" {{ optional($userrole->campus)->state_id==$state->id? 'selected':''}}>{{ $state->state_name}}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td id="dvCampus{{$r}}"><select class="form-control" onchange="getDepartment({{$r}},this)">
                                            <option value="">Select Campus</option>
                                            @if ($userrole->campus_id!=null)
                                                @php $curcampus = $campuses->where('state_id',optional($userrole->campus)->state_id) @endphp
                                                @foreach ($curcampus as $_campus)
                                                    <option value="{{ $_campus->id}}" {{ $userrole->campus_id==$_campus->id? 'selected':''}}>{{ $_campus->code.' - '.$_campus->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td align="center"><input type="radio" name="radCampus" id="radCampus" title="Set this as default role" style="cursor:pointer" {{ $user->campus_id==$userrole->campus_id? 'checked':'' }}></td>
                                    <td id="dvDepartment{{$r}}"><select class="form-control">
                                    <!-- <td id="dvDepartment{{$r}}"><select class="form-control" onchange="getDepartment({{$r}},this)"> -->
                                            <option value="">Select Department</option>
                                            @if ($userrole->campus_id!=null)
                                                @php $curdept = $departments->where('campus_id',$userrole->campus_id) @endphp
                                                @foreach ($curdept as $department)
                                                    <option value="{{ $department->zone->id}}" {{ $userrole->department_id==$department->zone->id? 'selected':''}}>{{ $department->zone->code.' - '.$department->zone->name}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </td>
                                    <td align="right">
                                        <button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 form-group">
                    <div class="pull-right">
                        <button type="submit" class="btn btn-primary btn-lg fa fa-save editUser"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                        <a href="{{ route('edituser',encrypt($user->users_id)) }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                        <a href="{{ route('viewuser') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@include('adminLTE.partial.delModal')
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        var roles = {!! json_encode($roles->toArray(), JSON_HEX_TAG) !!};
        var states = {!! json_encode($states->toArray(), JSON_HEX_TAG) !!};
        var campus = {!! json_encode($campuses->toArray(), JSON_HEX_TAG) !!};
        var department = {!! json_encode($departments->toArray(), JSON_HEX_TAG) !!};
        var dataset = [];
        console.log(campus);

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
                obj += "<td align='center'><input type='radio' name='radRole' id='radRole' title='Set this as default role' style='cursor:pointer'></td>";
                obj += "<td>" + ddState + "</td>";
                obj += "<td id='dvCampus" + objID + "'><select class='form-control'><option value=''>Select Campus</option></select></td>";
                obj += "<td align='center'><input type='radio' name='radCampus' id='radCampus' title='Set this as default rol' style='cursor:pointer'></td>";
                obj += "<td id='dvDepartment" + objID + "'><select class='form-control'><option value=''>Select Department</option></select></td>";
                obj += "<td align='right'><button type='button' class='fa fa-trash-o' onclick='removeRow(this)'></button></td>";
                obj += "</tr>";
                $("#result").append(obj);
            });

            $('body').on('click','#radCampus',function (e) {
                $('#result #radCampus').prop('checked', false);
                $(this).prop('checked',true);
            });

            $('body').on('click','#radRole',function (e) {
                $('#result #radRole').prop('checked', false);
                $(this).prop('checked',true);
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
                            url: '{{ route('updateuser',encrypt($user->users_id)) }}',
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
