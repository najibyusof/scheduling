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
@php
    $enabledCount = count(array_filter($values));
    $configIcons = [
        'integration_api_enabled' => 'fa-plug',
        'integration_data_sync_enabled' => 'fa-refresh',
        'integration_slim_enabled' => 'fa-calendar-o',
    ];
@endphp
<div class="hope-config-page">
    <form method="POST" action="{{ route('configuration.update') }}" class="hope-config-form">
        @csrf
        <section class="hope-config-card" aria-labelledby="configuration-integrations-heading">
            <div class="hope-config-head">
                <div class="hope-config-head-main">
                    <span class="hope-config-head-icon"><i class="fa fa-plug"></i></span>
                    <div>
                        <h2 id="configuration-integrations-heading">Integrations</h2>
                        <p>Choose which system integrations are active. Select Save configuration to apply your changes.</p>
                    </div>
                </div>
                <span class="hope-config-count"><strong>{{ $enabledCount }}</strong> of {{ count($values) }} enabled</span>
            </div>

            <div class="hope-config-list">
                @foreach($integrations as $key => $integration)
                <div class="hope-config-item {{ $values[$key] ? 'is-on' : '' }}">
                    <span class="hope-config-item-icon"><i class="fa {{ $configIcons[$key] ?? 'fa-cog' }}"></i></span>
                    <div class="hope-config-item-copy">
                        <h3>{{ $integration['name'] }}</h3>
                        <p>{{ $integration['description'] }}</p>
                    </div>
                    <div class="hope-config-item-control">
                        <input type="hidden" name="{{ $key }}" value="0">
                        <label class="hope-config-switch">
                            <input class="active-status" type="checkbox" name="{{ $key }}" value="1" data-config-switch {{ $values[$key] ? 'checked' : '' }}>
                            <span class="hope-config-switch-text">{{ $values[$key] ? 'Enabled' : 'Disabled' }}</span>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="hope-config-foot">
                <span class="hope-config-foot-note"><i class="fa fa-shield"></i> Admin only. Changes apply to all users.</span>
                <button type="submit" class="hope-config-save"><i class="fa fa-save"></i> Save configuration</button>
            </div>
        </section>
    </form>
</div>
@endsection
@section('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        if ($("#hidStatus").val() != "-") {
            toastr.success($("#hidStatus").val(), 'Success!');
            $("#hidStatus").val("-");
        }

        $(document).on('change', '[data-config-switch]', function() {
            var $checkbox = $(this);
            var $item = $checkbox.closest('.hope-config-item');
            $item.toggleClass('is-on', $checkbox.is(':checked'));
            $item.find('.hope-config-switch-text').text($checkbox.is(':checked') ? 'Enabled' : 'Disabled');
            $('.hope-config-count strong').text($('[data-config-switch]:checked').length);
        });
    });
</script>
@endsection
