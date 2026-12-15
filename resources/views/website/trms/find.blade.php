@extends('website.layouts.trms')
@section('title', __('trms.find.title'))

@section('content')
<div class="trms-container">
    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.find.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.find.title') }}</h1>
        <p class="trms-lead">{{ __('trms.find.lead') }}</p>
    </header>

    <form method="GET" action="{{ route('trms.find') }}" class="trms-card mb-6">
        <div class="flex flex-col gap-3 sm:flex-row">
            <input type="search" name="q" value="{{ $q }}" class="trms-input flex-1"
                   placeholder="{{ __('trms.find.search_placeholder') }}">
            <button type="submit" class="trms-btn trms-btn--primary">{{ __('trms.find.search') }}</button>
        </div>
    </form>

    <h2 class="trms-h2 mb-3">{{ __('trms.find.results') }}</h2>
    <x-ajax-section id="find-results">
        <x-data-table :rows="$results->items()" :columns="[
            ['key' => 'id', 'label' => '#'],
            ['key' => 'title', 'label' => __('trms.form.title_field')],
            ['key' => 'researcher', 'label' => __('trms.form.full_name')],
            ['key' => 'institution', 'label' => __('trms.form.institution_name')],
            ['key' => 'theme', 'label' => __('trms.form.theme')],
            ['key' => 'status', 'label' => __('trms.status.current'), 'badge' => true],
        ]" />
        <x-pagination :paginator="$results" />
    </x-ajax-section>
</div>
@endsection