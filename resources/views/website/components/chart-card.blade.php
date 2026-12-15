@props([
    'title',
    'id',
    'type'    => 'bar',
    'data'    => [],
    'options' => [],
    'height'  => 320,
])

<section class="trms-card">
    <h3 class="trms-card__title">{{ $title }}</h3>
    <div class="trms-chart" style="height: {{ (int) $height }}px;">
        <canvas id="{{ $id }}"></canvas>
    </div>
</section>

@push('scripts')
<script>
(function () {
    if (typeof window.trmsChart !== 'function') return;
    window.trmsChart(@js($id), @js($type), @js($data), @js((object) $options));
})();
</script>
@endpush