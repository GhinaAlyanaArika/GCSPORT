<div {{ $attributes->merge(['class' => 'alert-gcs ' . $type]) }} role="alert">
    <i class="bi {{ $icon }}"></i>
    <div>{{ $slot }}</div>
</div>
