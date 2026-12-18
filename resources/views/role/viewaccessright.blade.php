@extends('layouts.master')
@section('contentHeader')
<h1>
    <span>
        <p class="fa fa-chevron-circle-right"></p>&nbsp; Access Rights
    </span>
</h1>
@endsection
@section('content')
<div class="row">
    @if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
    @else
    <input type="hidden" id="hidStatus" value="-">
    @endif
    <div class="col-md-12">
        <div class="box">
            <div class="box-header row">
                <div class="col-md-6">
                    <h3 class="box-title">
                        <div class="fa fa-reorder"></div>&nbsp;List of Access Rights for {{ $role->name }}
                    </h3>
                </div>
                <div class="col-md-6">
                    <div id="button" class="pull-right"></div>
                </div>
            </div>
            <div class="box-body">
                <form id="editAccessRightForm" name="editAccessRightForm">
                    <input type="hidden" id="role_id" name="role_id" value="{{ encrypt($role->id) }}">
                    <table id="result" class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Module</th>
                                <th>Component</th>
                                <th>Sub No.</th>
                                <th>Sub Component</th>
                                <th><input type="checkbox" class="toggleView" /> View</th>
                                <th><input type="checkbox" class="toggleCreate" /> Create</th>
                                <th><input type="checkbox" class="toggleUpdate" /> Update</th>
                                <th><input type="checkbox" class="toggleDelete" /> Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; @endphp
                            @foreach($models as $model)
                            <tr>
                                <td>{{ $model->id }}</td>
                                <td>{{ $model->module }}</td>
                                <td>{{ $model->components }}</td>
                                <td>{{ $model->sub_components_no }}</td>
                                <td>{{ $model->sub_components_name }}</td>
                                <td>
                                    @if($permissions->where('name','view-'.$model->sub_components)->first()->available== 1)
                                    <input type="checkbox" class="checkAllView" name="permissions[]"
                                        value="view-{{ $model->sub_components }}"
                                        {{ ($role->hasPermissionTo('view-' . $model->sub_components)) ? "checked" : "" }}>
                                    @endif
                                </td>
                                <td>
                                    @if($model->sub_components != 'accessrights' && $model->sub_components != 'impersonate' && $model->sub_components != 'audittrail')
                                        @if($permissions->where('name','create-'.$model->sub_components)->first()->available== 1)
                                            <input type="checkbox" class="checkAllCreate" name="permissions[]"
                                                value="create-{{ $model->sub_components }}"
                                                {{ ($role->hasPermissionTo('create-' . $model->sub_components)) ? "checked" : "" }}>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if($model->sub_components != 'accessrights' && $model->sub_components != 'impersonate' && $model->sub_components != 'audittrail')
                                        @if($permissions->where('name','update-'.$model->sub_components)->first()->available== 1)
                                            <input type="checkbox" class="checkAllUpdate" name="permissions[]"
                                                value="update-{{ $model->sub_components }}"
                                                {{ ($role->hasPermissionTo('update-' . $model->sub_components)) ? "checked" : "" }}>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    @if($model->sub_components != 'accessrights' && $model->sub_components != 'impersonate' && $model->sub_components != 'audittrail')
                                        @if($permissions->where('name','delete-'.$model->sub_components)->first()->available== 1)
                                            <input type="checkbox" class="checkAllDelete" name="permissions[]"
                                                value="delete-{{ $model->sub_components }}"
                                                {{ ($role->hasPermissionTo('delete-' . $model->sub_components)) ? "checked" : "" }}>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </form>
            </div>
            <div class="box-footer">
                <div class="pull-left">
                    <a href="{{ route('role.list') }}">
                        <button type="button" class="btn btn-primary btn-fill loading">
                            <span>
                                <i class="fa fa-times"></i>
                            </span>Back
                        </button>
                    </a>
                    <a href="{{ route('role.viewaccessright', encrypt($role->id)) }}">
                        <button type="button" class="btn btn-warning btn-fill loading">
                            <span>
                                <i class="fa fa-refresh"></i>
                            </span>Reset
                        </button>
                    </a>
                </div>
                <div class="pull-right">
                    <button type="button" class="btn btn-primary btn-fill loading save">
                        <span>
                            <i class=" loadicon fa fa-spinner fa-spin"></i>
                            <i class="fa fa-save"></i>
                        </span>Save
                    </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<!-- SlimScroll -->
<script src="{{ asset('adminLTE/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ asset('adminLTE/plugins/fastclick/fastclick.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {

            // set default value for check all
            var allViewChecked = $('.checkAllView:checked').length;
            var allView = $('.checkAllView').length;

            if(allViewChecked == allView){
                $('.toggleView').prop('checked', true);
            }

            var allCreateChecked = $('.checkAllCreate:checked').length;
            var allCreate = $('.checkAllCreate').length;

            if(allCreateChecked == allCreate){
                $('.toggleCreate').prop('checked', true);
            }

            var allUpdateChecked = $('.checkAllUpdate:checked').length;
            var allUpdate = $('.checkAllUpdate').length;

            if(allUpdateChecked == allUpdate){
                $('.toggleUpdate').prop('checked', true);
            }

            var allDeleteChecked = $('.checkAllDelete:checked').length;
            var allDelete = $('.checkAllDelete').length;

            if(allDeleteChecked == allDelete){
                $('.toggleDelete').prop('checked', true);
            }

            // check all view
            $('.toggleView').click(function(event) {
                if(this.checked) {
                    // Iterate each checkbox
                    $('.checkAllView').each(function() {
                        this.checked = true;
                    });
                }
                else {
                    $('.checkAllView').each(function() {
                        this.checked = false;
                    });
                }
            });

            // check all create
            $('.toggleCreate').click(function(event) {
                if(this.checked) {
                    // Iterate each checkbox
                    $('.checkAllCreate').each(function() {
                        this.checked = true;
                    });
                }
                else {
                    $('.checkAllCreate').each(function() {
                        this.checked = false;
                    });
                }
            });

            // check all update
            $('.toggleUpdate').click(function(event) {
                if(this.checked) {
                    // Iterate each checkbox
                    $('.checkAllUpdate').each(function() {
                        this.checked = true;
                    });
                }
                else {
                    $('.checkAllUpdate').each(function() {
                        this.checked = false;
                    });
                }
            });


            // check all delete
            $('.toggleDelete').click(function(event) {
                if(this.checked) {
                    // Iterate each checkbox
                    $('.checkAllDelete').each(function() {
                        this.checked = true;
                    });
                }
                else {
                    $('.checkAllDelete').each(function() {
                        this.checked = false;
                    });
                }
            });

            $('.table').DataTable(
                {
                    "scrollX": true,
                    "paginate": false,
                    "ordering": false
                },
            );

            $(".loadicon").hide();
            function loading() {
                $(".loadicon").show();
                $(".loading").prop('disabled', true);
            }

            $('.save').click(function(event){
                event.preventDefault();

                var fd = new FormData($("#editAccessRightForm")[0]);
                loading();

                swal({
					title: 'Are you sure?',
					text: "You won't be able to revert this!",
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
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                $(".loadicon").hide();
                                $(".loading").prop('disabled', false);
                                localStorage.setItem("accessRightSuccess",response.OperationStatus);
                                window.location.href = '{{ route("role.list") }}';
                            },
                            error: function(jqXhr, json, errorThrown){
                                $(".loadicon").hide();
                                $(".loading").prop('disabled', false);
                                var errors = jqXhr.responseJSON;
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
                    } else {
                        $(".loadicon").hide();
                        $(".loading").prop('disabled', false);
                    }
				}).catch(function(){
					toastr.error('Data not saved.', 'Canceled!');
				})
            });
        });
</script>

@endsection
