@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Zone',
    'subtitle' => 'Update the zone details and linked buildings.',
    'chips' => [
        'Space Management' => 'fa fa-building',
        'Edit existing zone' => 'fa fa-pencil',
    ],
])
@endsection
@section('content')
@if(auth()->user()->rolesession->hasPermissionTo('update-'.$model))
<div class="row">
    <div class="col-md-12 hope-preset-page">
        <form role="form" id="editZoneForm">
            <div class="box box-primary hope-preset-card">
                <div class="box-header hope-card-head">
                    <div>
                        <h3 class="box-title"><i class="fa fa-map-o"></i> Zone details</h3>
                        <p class="hope-card-subtitle">Update the information shown in the zone directory.</p>
                    </div>
                    <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit zone</span>
                </div>
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
                        <div class="col-sm-6 form-group">
                            <label>Campus Name</label><span class="text-red">*</span>
                            <select class="form-control" id="campus" name="campus" required="required">
                                <option selected>Select Campus</option>
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Department</label><span class="text-red"></span>
                            <select class="form-control" id="zone" name="zone">
                                <option selected value="0">Select Department</option>
                            </select>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Zone Code</label><span class="text-red">*</span>
                            <input type="text" id="code" name="code" required="true" class="form-control" value="{{ $zone->code }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Zone Name</label><span class="text-red">*</span>
                            <input type="text" id="name" name="name" required="true" class="form-control" value="{{ $zone->name }}" required/>
                        </div>
                        <div class="col-sm-6 form-group">
                            <label>Zone Description</label><span class="text-red">*</span>
                            <textarea class="form-control" type="text" name="description" required="">{{ $zone->description }}</textarea>
                        </div>
                    </div>
                </div>            
            </div>
        </form>

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-building"></i> Building</h4><p>Select the buildings that belong to this zone.</p></div>
        </div>

        <div class="box box-primary hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row" id="displayBuilding">
                    @foreach ($buildings as $building)
                        <div class="col-md-4">
                            <input type="checkbox" value="{{$building->id}}" name="lstBuilding" style="margin-right: 5px; cursor: pointer;"
                            @foreach ($zonebuildings as $zonebuilding)
                                {{$zonebuilding->building_id==$building->id? 'checked':''}}
                            @endforeach
                            >{{$building->code}} - {{$building->name}}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editZone"> Save</button>
                    <a href="{{ route('buildingzone.edit',encrypt($zone->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('buildingzone.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        var Zone = {!! json_encode($zone->toArray(), JSON_HEX_TAG) !!};
        var Buildings = {!! json_encode($buildings->toArray(), JSON_HEX_TAG) !!};
        var zoneBuildings = {!! json_encode($zonebuildings->toArray(), JSON_HEX_TAG) !!};
        var campus = {!! json_encode($campus->toArray(), JSON_HEX_TAG) !!};
        var department = {!! json_encode($zones->toArray(), JSON_HEX_TAG) !!};
        
        function populateCampus(){
            for(var i = 0; i < campus.length; i++){
                $('#campus').append('<option value="'+campus[i].id+'">'+campus[i].code+' - '+campus[i].name+'</option>');
            }
        }

        function populateFaculty(){
            for(var i = 0; i < department.length; i++){
                $('#zone').append('<option value="'+department[i].id+'">'+department[i].code+' - '+department[i].name+'</option>');
            }
        }

        
        $(document).ready(function() {
            populateCampus();
            populateFaculty();
            if(Zone.campus_id!=null){
                $("#campus").val(Zone.campus_id);
            }
            
            if(Zone.faculty_id!=null){
                $("#zone").val(Zone.faculty_id);
            }
            $("#campus").addClass("selection");
            $("#zone").addClass("selection");

            $('.editZone').click(function(event){                
                event.preventDefault();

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
                            url: '{{ route('buildingzone.update',encrypt($zone->id)) }}',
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
                var lstCampus = [];                
                var fd = new FormData($("#editZoneForm")[0]);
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

            $(document).on('change', '.selection', function(){
                var campus = $('#campus').val();
                // console.log(' campus: '+campus);
                
                if(campus=='Select Campus'){
                    campus = null;
                }
                var zone = $('#zone').val();
                // console.log('zone: '+zone);
                
                if(zone==0){
                    zone = null;
                }
                // console.log('zone: '+zone+' campus: '+campus);
                var divBuilding = '';
                
                if(campus==null && zone==null){
                    for(var i = 0; i < Buildings.length; i++){
                        
                        var checked='';
                        
                        for(var j = 0; j < zoneBuildings.length; j++){
                            if(zoneBuildings[j].building_id == Buildings[i].id){
                                checked = 'checked';
                                break;
                            }
                        }

                        divBuilding += '<div class="col-md-4">';
                        divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                        divBuilding += '</div>';
                    }
                }else if(campus!=null && zone==null){
                    for(var i = 0; i < Buildings.length; i++){
                        if(campus==Buildings[i].campus_id){
                            var checked='';
                            
                            for(var j = 0; j < zoneBuildings.length; j++){
                                if(zoneBuildings[j].building_id == Buildings[i].id){
                                    checked = 'checked';
                                    break;
                                }
                            }

                            divBuilding += '<div class="col-md-4">';
                            divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                            divBuilding += '</div>';
                        }
                    }
                }else if(campus==null && zone!=null){
                    for(var i = 0; i < Buildings.length; i++){
                        if(zone==Buildings[i].zone_id){
                            var checked='';
                            
                            for(var j = 0; j < zoneBuildings.length; j++){
                                if(zoneBuildings[j].building_id == Buildings[i].id){
                                    checked = 'checked';
                                    break;
                                }
                            }

                            divBuilding += '<div class="col-md-4">';
                            divBuilding += '<input type="checkbox" value="'+Buildings[i].id+'" name="lstBuilding" style="margin-right: 5px; cursor: pointer;" '+checked+'>'+Buildings[i].code+' - '+Buildings[i].name;
                            divBuilding += '</div>';
                        }
                    }
                }else{
                    for(var i = 0; i < Buildings.length; i++){
                        if(zone==Buildings[i].zone_id && campus==Buildings[i].campus_id){
                            var checked='';
                            
                            for(var j = 0; j < zoneBuildings.length; j++){
                                if(zoneBuildings[j].building_id == Buildings[i].id){
                                    checked = 'checked';
                                    break;
                                }
                            }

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
