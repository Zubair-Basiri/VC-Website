@props(['label', 'name', 'hint' => null, 'required' => false])

<div>
    <label for="{{ $name }}" class="trms-label">
        {{ $label }}@if ($required) <span class="req" aria-hidden="true">*</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="trms-hint">{{ $hint }}</p>
    @endif
</div>