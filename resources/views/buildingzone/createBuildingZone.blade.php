@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-plus-circle',
    'title' => 'Create Zone',
    'subtitle' => 'Add a new zone and select the buildings linked to it.',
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
                    <h3 class="box-title"><i class="fa fa-map-o"></i> Zone details</h3>
                    <p class="hope-card-subtitle">Choose the campus and department, then enter the zone details.</p>
                </div>
                <span class="hope-preset-badge"><i class="fa fa-plus"></i> New zone</span>
            </div>
        <form role="form" id="createZoneForm">
            @csrf
            <div class="box-body hope-preset-body">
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

        <div class="hope-preset-section-head">
            <div><h4><i class="fa fa-building"></i> Building</h4><p>Select the buildings that belong to this zone.</p></div>
        </div>

        <div class="box box-primary hope-preset-card">
            <div class="box-body hope-preset-body">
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
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save createZone"> Save</button>
                    <a href="{{ route('buildingzone.create') }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('buildingzone.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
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