<div class="mb-3">
    @if ($label !== '')
        <label for="{{ $id }}" class="form-label">{{ $label }}@if ($required) <span class="req">*</span>@endif</label>
    @endif
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $id }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        class="form-control @error($name) is-invalid @enderror"
        @if ($placeholder !== '') placeholder="{{ $placeholder }}" @endif
        @if ($required) required @endif
        {{ $attributes }}
    >
    @if ($hint)
        <div class="form-text">{{ $hint }}</div>
    @endif
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
