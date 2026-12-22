@extends('layouts.master')
@section('contentHeader')
<div class="hope-banner-copy">
    <h1><span><i class="fa fa-cog"></i> Configuration</span></h1>
    <p class="hope-page-subtitle">Turn system integrations on or off.</p>
    <div class="hope-banner-chips">
        <span><i class="fa fa-plug"></i>Integrations</span>
        <span><i class="fa fa-lock"></i>Admin only</span>
    </div>
</div>
@endsection
@section('content')
@if( session('successStatus') )
    <input type="hidden" id="hidStatus" value="{{ session('successStatus') }}">
    {{ session()->forget('successStatus') }}
@else
    <input type="hidden" id="hidStatus" value="-">
@endif
<div class="hope-preset-page">
    <div class="row">
        <div class="col-md-12">
            <div class="box hope-preset-card">
                <div class="box-header row hope-card-head">
                    <div class="col-md-12">
                        <h3 class="box-title"><i class="fa fa-plug"></i> Integrations</h3>
                    </div>
                </div>
                <div class="box-body">
                    <form method="POST" action="{{ route('configuration.update') }}">
                        @csrf
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 260px;">Integration</th>
                                    <th>Description</th>
                                    <th style="width: 150px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($integrations as $key => $integration)
                                <tr>
                                    <td><strong>{{ $integration['name'] }}</strong></td>
                                    <td>{{ $integration['description'] }}</td>
                                    <td>
                                        <input type="hidden" name="{{ $key }}" value="0">
                                        <label class="hope-status-switch">
                                            <input type="checkbox" name="{{ $key }}" value="1" {{ $values[$key] ? 'checked' : '' }}>
                                            <span>{{ $values[$key] ? 'Enabled' : 'Disabled' }}</span>
                                        </label>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save configuration</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        if ($("#hidStatus").val() != "-") {
            toastr.success($("#hidStatus").val(), 'Success!');
            $("#hidStatus").val("-");
        }
    });
</script>
@endsection
