@extends('layouts.master')
@section('contentHeader')
    <h1>
        <span><p class="fa fa-chevron-circle-right"></p>&nbsp; Create Zone</span>
    </h1>
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('create-'.$model))
<div class="row">
    <div class="col-md-12">
        <div class="box box-primary">
        <form role="form" id="createZoneForm">
            @csrf
            <div class="box-body">
                <div class="row">
                    @include('campus.partial.campuslist')
                    @include('zone.partial.zonelist')
                    <div class="col-sm-6 form-group">
                        <label>Zone Code</label><span class="text-red">*</span>
                        <input type="text" id="code" name="code" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-6 form-group">
                        <label>Zone Name</label><span class="text-red">*</span>
                        <input type="text" id="name" name="name" required="true" class="form-control" required/>
                    </div>
                    <div class="col-sm-12 form-group">
                        <label>Zone Description</label><span class="text-red">*</span>
                        <textarea class="form-control" type="text" name="description" required=""></textarea>
                    </div>
                </div>                
            </div>            
        </div>

        <h4>
            <span>
                <p class="fa fa-building"></p>&nbsp;Building
            </span>
        </h4>

        <div class="box box-primary">
            <div class="box-body">
                <div class="row" id="displayBuilding">
                    @foreach ($buildings as $building)
                        <div class="col-md-4">
                            <input type="checkbox" value="{{$building->id}}" name="lstBuilding" style="margin-right: 5px; cursor: pointer;">{{$building->code}} - {{$building->name}}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="pull-right">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createZone"><font style="font-family: arial">&nbsp; <b>Save</b></font></button>
                    <a href="{{ route('buildingzone.create') }}" class="btn btn-default btn-lg fa fa-refresh"><font style="font-family: arial">&nbsp; Reset</font></a>
                    <a href="{{ route('buildingzone.view') }}" class="btn btn-default btn-lg fa fa-remove"><font style="font-family: arial">&nbsp; Cancel</font></a>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>
@endif
@endsection
@section('scripts')
    
    <script type="text/javascript">
        var Buildings = {!! json_encode($buildings->toArray(), JSON_HEX_TAG) !!};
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

            $('.createZone').click(function(event){
                var lstCampus = [];
                event.preventDefault();
                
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
                            url: '{{ route('buildingzone.store') }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('buildingzone.view') }}';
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
                var fd = new FormData($("#createZoneForm")[0]);
                $("input:checkbox[name=lstBuilding]").each(function(){
                    if($(this).prop('checked')){
                        lstCampus.push($(this).val());
                        fd.append('lstBuilding[]', $(this).val());
                    }
                });                
                
                if (lstCampus.length<1){
                    toastr.error('Please select at least one campus!', 'Warning!');
                    return;
                }
            });
            
            $("#campus").addClass("selection");
            $("#zone").addClass("selection");
            
            $(document).on('change', '.selection', function(){
                var campus = $('#campus').val();
                console.log(' campus: '+campus);
                
                if(campus=='Select Campus'){
                    campus = null;
                }
                var zone = $('#zone').val();
                console.log('zone: '+zone);
                
                if(zone==0){
                    zone = null;
                }
                console.log('zone: '+zone+' campus: '+campus);
                var divBuilding = '';
                
                if(campus==null && zone==null){
                    for(var i = 0; i < Buildings.length; i++){
                        var checked='';
                        divBuilding += '<div class="col-md-4">';
                        divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                        divBuilding += '</div>';
                    }
                }else if(campus!=null && zone==null){
                    for(var i = 0; i < Buildings.length; i++){
                        if(campus==Buildings[i].campus_id){
                            var checked='';
                            divBuilding += '<div class="col-md-4">';
                            divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                            divBuilding += '</div>';
                        }
                    }
                }else if(campus==null && zone!=null){
                    for(var i = 0; i < Buildings.length; i++){
                        if(zone==Buildings[i].zone_id){
                            var checked='';
                            divBuilding += '<div class="col-md-4">';
                            divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                            divBuilding += '</div>';
                        }
                    }
                }else{
                    for(var i = 0; i < Buildings.length; i++){
                        if(zone==Buildings[i].zone_id && campus==Buildings[i].campus_id){
                            var checked='';
                            divBuilding += '<div class="col-md-4">';
                            divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                            divBuilding += '</div>';
                        }
                    }
                }
                $("#displayBuilding").html(divBuilding);
            });
      });

    </script>

@endsection