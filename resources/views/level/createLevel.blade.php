@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Level',
    'subtitle' => 'Add a new level under a building.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Required fields marked *' => 'fa fa-asterisk',
    ],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <div class="box box-primary hope-preset-card">
            <div class="box-header hope-card-head">
                <div>
                    <h3 class="box-title"><i class="fa fa-layer-group"></i> Level details</h3>
                    <p class="hope-card-subtitle">Choose the campus and building, then enter the level details.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New level</span>
            </div>
            <form role="form" id="createLevelForm">
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        @include('campus.partial.campuslist')
                        {{-- @include('zone.partial.zonelist') --}}
                        <div class="col-sm-6 form-group">
                            <label>Department</label><span class="text-red">*</span>
                            <input type="text" id="zone" name="zone" class="form-control" readonly/>
                        </div>
                        @include('building.partial.buildinglist')
                        <div class="col-sm-6 form-group">
                            <label>Level Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Level Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Level Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required=""></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <div class="hope-preset-form-footer">
                                <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createLevel"> Save</button>
                                <a href="{{ route('level.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                                <a href="{{ route('level.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        if ($('#campus').val()!='0'){
            getBuilding($('#campus').val(),$('#campus').parent());
        }

        function getBuilding(campusID,div){
            var op = '';

            $.ajax({
                type : 'GET',
                url : '{{ route('building.campusbuilding') }}',
                data : {'id':campusID},
                success : function(data){
                    op += '<option value="0">Select Building</option>';
                    for (var i=0; i<data.length; i++){
                        op += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                    }

                    $('#building').html('');
                    $('#building').append(op);
                },
                error : function(){
                    alert('Failed');
                }
            });
        }
        
        $(document).ready(function() {

            var zone = '';
            $.ajax({
                type : 'GET',
                url : '{{ route('zone.campuszone') }}',
                data : {'id':0},
                success : function(data){
                    zone += '<option value="0">Select Department</option>';
                    for (var i=0; i<data.length; i++){
                        zone += '<option value="' + data[i].id + '">' + data[i].code + ' - ' + data[i].name + '</option>';
                    }

                    $('#zone').html('');
                    $('#zone').append(zone);
                },
                error : function(){
                    alert('Failed');
                }
            });

            $(document).on('change','#campus', function(){
                getBuilding($(this).val(),$(this).parent());
            });

            $(document).on('change','#building', function(){
                var buildingID = $(this).val();

                $.ajax({
                    type : 'GET',
                    url : '{{ route('building.zonebuilding') }}',
                    data : {'id':buildingID},
                    success : function(data){
                        $('#zone').val('');
                        if(data.zone) {
                            $('#zone').val(data.zone.code + ' - ' + data.zone.name);
                        }
                    },
                    error : function(){
                        alert('Failed');
                    }
                });
            });

            $('.createLevel').click(function(event){

                event.preventDefault();

                var fd = new FormData($("#createLevelForm")[0]);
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
                            url: '{{ route('level.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('level.view') }}';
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
