<div class="hope-banner-copy">
    <h1><span><i class="{{ $icon }}"></i> {{ $title }}</span></h1>
    <p class="hope-page-subtitle">{{ $subtitle }}</p>
    <div class="hope-banner-chips">
        @foreach($chips as $label => $chipIcon)
            <span><i class="{{ $chipIcon }}"></i>{{ $label }}</span>
        @endforeach
    </div>
</div>
