@extends('website.layouts.trms')
@section('title', __('trms.analysis.province.title'))

@section('content')
<div class="trms-container">
    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.analysis.province.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.analysis.province.title') }}</h1>
        <p class="trms-lead">{{ __('trms.analysis.province.lead') }}</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-2 mb-8">
        <x-chart-card
            title="{{ __('trms.charts.province_top') }}"
            id="province-top"
            type="bar"
            :data="$chart"
            :options="['indexAxis' => 'y']"
            :height="360"
        />
        <x-chart-card
            title="{{ __('trms.charts.province_share') }}"
            id="province-share"
            type="doughnut"
            :data="$shareChart"
            :height="360"
        />
    </div>

    <x-ajax-section id="province-table">
        <x-data-table :rows="$rows->items()" :columns="[
            ['key' => 'rank', 'label' => __('trms.analysis.rank'), 'align' => 'end'],
            ['key' => 'code', 'label' => __('trms.analysis.code')],
            ['key' => 'name', 'label' => __('trms.analysis.province_label')],
            ['key' => 'registrations', 'label' => __('trms.analysis.registrations'), 'align' => 'end'],
            ['key' => 'share', 'label' => __('trms.analysis.share').' %', 'align' => 'end'],
            ['key' => 'researchers', 'label' => __('trms.analysis.researchers'), 'align' => 'end'],
            ['key' => 'approved', 'label' => __('trms.analysis.approved'), 'align' => 'end'],
            ['key' => 'pending', 'label' => __('trms.analysis.pending'), 'align' => 'end'],
            ['key' => 'institutions', 'label' => __('trms.analysis.institutions'), 'align' => 'end'],
        ]" />
        <x-pagination :paginator="$rows" />
    </x-ajax-section>
</div>
@endsection