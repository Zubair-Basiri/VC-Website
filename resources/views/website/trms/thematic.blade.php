@extends('website.layouts.trms')
@section('title', __('trms.analysis.thematic.title'))

@section('content')
<div class="trms-container">
    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.analysis.thematic.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.analysis.thematic.title') }}</h1>
        <p class="trms-lead">{{ __('trms.analysis.thematic.lead') }}</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-2 mb-8">
        <x-chart-card
            title="{{ __('trms.charts.themes') }}"
            id="themes-chart"
            type="bar"
            :data="$themesChart"
            :options="['indexAxis' => 'y']"
            :height="420"
        />
        <x-chart-card
            title="{{ __('trms.charts.maqasid') }}"
            id="maqasid-chart"
            type="radar"
            :data="$maqasidChart"
            :height="420"
        />
    </div>

    <section class="mb-8">
        <h2 class="trms-h2 mb-3">{{ __('trms.analysis.thematic.themes') }}</h2>
        <x-ajax-section id="thematic-themes">
            <x-data-table :rows="$themes->items()" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.theme')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
                ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
                ['key' => 'approved', 'label' => __('trms.analysis.approved'), 'align' => 'end'],
                ['key' => 'din', 'label' => 'DIN', 'align' => 'end'],
                ['key' => 'nafs', 'label' => 'NAFS', 'align' => 'end'],
                ['key' => 'aql', 'label' => 'AQL', 'align' => 'end'],
                ['key' => 'nasl', 'label' => 'NASL', 'align' => 'end'],
                ['key' => 'mal', 'label' => 'MAL', 'align' => 'end'],
            ]" />
            <x-pagination :paginator="$themes" />
        </x-ajax-section>
    </section>

    <section class="mb-8">
        <h2 class="trms-h2 mb-3">{{ __('trms.analysis.thematic.subthemes') }}</h2>
        <x-ajax-section id="thematic-subthemes">
            <x-data-table :rows="$subthemes->items()" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
                ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
            ]" />
            <x-pagination :paginator="$subthemes" />
        </x-ajax-section>
    </section>

    <div class="grid gap-8 md:grid-cols-2">
        <section>
            <h2 class="trms-h2 mb-3">{{ __('trms.analysis.thematic.languages') }}</h2>
            <x-data-table :rows="$languages" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
            ]" />
        </section>
        <section>
            <h2 class="trms-h2 mb-3">{{ __('trms.analysis.thematic.categories') }}</h2>
            <x-data-table :rows="$categories" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
            ]" />
        </section>
    </div>
</div>
@endsection