@extends('website.layouts.trms')

@section('title', __('trms.nav.home'))

@section('content')
<div class="trms-container">

    {{-- Hero --}}
    <section class="trms-card mb-8 overflow-hidden relative">
        <div class="grid gap-8 lg:grid-cols-[1.35fr_1fr] items-center">
            <div>
                <span class="trms-eyebrow">{{ __('trms.home.eyebrow') }}</span>
                <h1 class="trms-h1">{{ __('trms.home.title') }}</h1>
                <p class="trms-lead">{{ __('trms.home.lead') }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('trms.register') }}" class="trms-btn trms-btn--primary">{{ __('trms.home.cta_primary') }}</a>
                    <a href="{{ route('trms.find') }}" class="trms-btn trms-btn--ghost">{{ __('trms.home.cta_secondary') }}</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @foreach (array_slice($kpis, 0, 4) as $kpi)
                    <div class="trms-kpi {{ $kpi['tone'] === 'gold' ? 'trms-kpi--gold' : '' }}">
                        <div class="trms-kpi__label">{{ __('trms.kpi.'.$kpi['key']) }}</div>
                        <div class="trms-kpi__value">{{ $kpi['value'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KPIs --}}
    <section class="mb-8">
        <h2 class="trms-h2 mb-4">{{ __('trms.home.kpi_heading') }}</h2>
        <div class="trms-kpi-grid">
            @foreach ($kpis as $kpi)
                <div class="trms-kpi {{ $kpi['tone'] === 'gold' ? 'trms-kpi--gold' : '' }}">
                    <div class="trms-kpi__label">{{ __('trms.kpi.'.$kpi['key']) }}</div>
                    <div class="trms-kpi__value">{{ $kpi['value'] }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Modules --}}
    <section class="mb-8">
        <h2 class="trms-h2 mb-4">{{ __('trms.home.modules_heading') }}</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['trms.register', 'trms.nav.register'],
                ['trms.find', 'trms.nav.find'],
                ['trms.status', 'trms.nav.status'],
                ['trms.province', 'trms.nav.province'],
                ['trms.academic', 'trms.nav.academic'],
                ['trms.institutional', 'trms.nav.institutional'],
                ['trms.thematic', 'trms.nav.thematic'],
            ] as [$route, $label])
                <a href="{{ route($route) }}"
                   class="trms-card block hover:border-[color:var(--trms-green)] transition-colors no-underline">
                    <div class="trms-card__title text-[color:var(--trms-ink)]">{{ __($label) }}</div>
                    <p class="trms-card__hint mt-2">→</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Recent --}}
    <section>
        <h2 class="trms-h2 mb-4">{{ __('trms.home.recent_heading') }}</h2>
        <x-data-table :rows="$recent" :columns="[
            ['key' => 'id', 'label' => '#'],
            ['key' => 'title', 'label' => __('trms.form.title_field')],
            ['key' => 'theme', 'label' => __('trms.form.theme')],
            ['key' => 'province', 'label' => __('trms.form.province')],
            ['key' => 'status', 'label' => __('trms.status.current'), 'badge' => true],
            ['key' => 'date', 'label' => __('trms.analysis.approved'), 'align' => 'end'],
        ]" />
    </section>
</div>
@endsection