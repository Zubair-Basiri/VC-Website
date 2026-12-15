@extends('website.layouts.trms')
@section('title', __('trms.analysis.academic.title'))

@section('content')
<div class="trms-container">
    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.analysis.academic.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.analysis.academic.title') }}</h1>
        <p class="trms-lead">{{ __('trms.analysis.academic.lead') }}</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-2 mb-8">
        <x-chart-card
            title="{{ __('trms.charts.ranks') }}"
            id="ranks-chart"
            type="bar"
            :data="$ranksChart"
            :height="360"
        />
        <x-chart-card
            title="{{ __('trms.charts.qualifications') }}"
            id="quals-chart"
            type="doughnut"
            :data="$qualsChart"
            :height="360"
        />
    </div>

    <section class="mb-8">
        <h2 class="trms-h2 mb-3">{{ __('trms.analysis.academic.ranks') }}</h2>
        <x-ajax-section id="academic-ranks">
            <x-data-table :rows="$ranks->items()" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
                ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
                ['key' => 'researchers', 'label' => __('trms.analysis.researchers'), 'align' => 'end'],
            ]" />
            <x-pagination :paginator="$ranks" />
        </x-ajax-section>
    </section>

    <section>
        <h2 class="trms-h2 mb-3">{{ __('trms.analysis.academic.qualifications') }}</h2>
        <x-ajax-section id="academic-quals">
            <x-data-table :rows="$qualifications->items()" :columns="[
                ['key' => 'code', 'label' => __('trms.analysis.code')],
                ['key' => 'name', 'label' => __('trms.analysis.classification')],
                ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
                ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
                ['key' => 'researchers', 'label' => __('trms.analysis.researchers'), 'align' => 'end'],
            ]" />
            <x-pagination :paginator="$qualifications" />
        </x-ajax-section>
    </section>
</div>
@endsection