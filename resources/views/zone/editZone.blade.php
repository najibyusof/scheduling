@extends('layouts.master')
@section('contentHeader')
@include('partials.hopePageBanner', [
    'icon' => 'fa fa-pencil-square-o',
    'title' => 'Edit Zone',
    'subtitle' => 'Update the zone details and linked campuses.',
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
                        <h3 class="box-title"><i class="fa fa-map-signs"></i> Zone details</h3>
                        <p class="hope-card-subtitle">Update the information shown in the zone directory.</p>
                    </div>
                    <span class="hope-preset-badge"><i class="fa fa-pencil"></i> Edit zone</span>
                </div>
                @csrf
                <div class="box-body hope-preset-body">
                    <div class="row">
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
            <div><h4><i class="fa fa-building"></i> Campus</h4><p>Select the campuses that belong to this zone.</p></div>
        </div>

        <div class="box box-primary hope-preset-card">
            <div class="box-body hope-preset-body">
                <div class="row">
                    @foreach ($campuses as $campus)
                        <div class="col-md-4">
                            <input type="checkbox" value="{{$campus->id}}" name="lstcampus" style="margin-right: 5px; cursor: pointer;"
                            @foreach ($zonecampuses as $zonecampus)
                                {{$zonecampus->campus_id==$campus->id? 'checked':''}}
                            @endforeach
                            >{{$campus->code}} - {{$campus->name}}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 form-group">
                <div class="hope-preset-form-footer">
                    <button type="submit" data-action="stay" class="btn btn-primary btn-lg fa fa-save editZone"> Save</button>
                    <a href="{{ route('zone.edit',encrypt($zone->id)) }}" class="btn btn-default btn-lg fa fa-refresh"> Reset</a>
                    <a href="{{ route('zone.view') }}" class="btn btn-default btn-lg fa fa-remove"> Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
@section('scripts')

    <script type="text/javascript">
        $(document).ready(function() {

            $('.editZone').click(function(event){                
                event.preventDefault();
                
                var lstCampus = [];                
                var fd = new FormData($("#editZoneForm")[0]);
                $("input:checkbox[name=lstcampus]").each(function(){
                    if($(this).prop('checked')){
                        lstCampus.push($(this).val());
                        fd.append('lstCampus[]', $(this).val());
                    }
                });                
                
                if (lstCampus.length<1){
                    toastr.error('Please select at least one campus!', 'Warning!');
                    return;
                }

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
                            url: '{{ route('zone.update',encrypt($zone->id)) }}',
                            data: fd,
                            dataType:'JSON',
                            type:'POST',
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                window.location.href = '{{ route('zone.view') }}';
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
