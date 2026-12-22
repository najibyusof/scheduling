@php
    $titleId = $titleId ?? null;
@endphp
<div class="modal-header">
    <span class="hope-modal-icon{{ !empty($danger) ? ' hope-modal-icon-danger' : '' }}"><i class="{{ $icon }}"></i></span>
    <div class="hope-modal-heading">
        <h4 class="modal-title"@if($titleId) id="{{ $titleId }}"@endif>{{ $title }}</h4>
        <p class="hope-modal-subtitle">{{ $subtitle }}</p>
    </div>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
