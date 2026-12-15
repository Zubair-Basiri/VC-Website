@extends('website.layouts.trms')
@section('title', __('trms.analysis.institutional.title'))

@section('content')
<div class="trms-container">
    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.analysis.institutional.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.analysis.institutional.title') }}</h1>
        <p class="trms-lead">{{ __('trms.analysis.institutional.lead') }}</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-2 mb-8">
        <x-chart-card
            title="{{ __('trms.charts.institution_categories') }}"
            id="cat-chart"
            type="doughnut"
            :data="$catChart"
            :height="360"
        />
        <x-chart-card
            title="{{ __('trms.charts.institution_ownership') }}"
            id="own-chart"
            type="bar"
            :data="$ownChart"
            :height="360"
        />
    </div>

    <section class="mb-8">
        <h2 class="trms-h2 mb-3">{{ __('trms.analysis.institutional.categories') }}</h2>
        <x-ajax-section id="institutional-categories">
            <x-data-table :rows="$categories->items()" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
                ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
            ]" />
            <x-pagination :paginator="$categories" />
        </x-ajax-section>
    </section>

    <section>
        <h2 class="trms-h2 mb-3">{{ __('trms.analysis.institutional.ownership') }}</h2>
        <x-ajax-section id="institutional-ownership">
            <x-data-table :rows="$ownership->items()" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
                ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
            ]" />
            <x-pagination :paginator="$ownership" />
        </x-ajax-section>
    </section>
</div>
@endsection