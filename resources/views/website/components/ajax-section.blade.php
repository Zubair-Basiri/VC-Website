@props(['id'])

<div data-ajax-section="{{ $id }}"
     x-data="trmsSection()"
     :class="{ 'is-loading': loading }"
     class="trms-ajax-section">
    {{ $slot }}
</div>