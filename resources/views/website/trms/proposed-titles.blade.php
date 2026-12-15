@extends('website.layouts.trms')

@section('title', __('trms.proposed_titles.title'))

@section('content')
<div class="trms-container">

    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.proposed_titles.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.proposed_titles.title') }}</h1>
        <p class="trms-lead">
            {{ __('trms.proposed_titles.lead') }}
        </p>
    </header>

    <x-ajax-section id="proposed-titles-section">

        {{-- Faculty filter --}}
        <div class="trms-card mb-6">
            <div class="trms-grid trms-grid--2" style="align-items: end;">
                <div>
                    <label class="trms-label" for="faculty-filter">
                        {{ __('trms.proposed_titles.faculty_label') }}
                    </label>
                    <select id="faculty-filter" name="faculty_id" class="trms-select" data-ajax-filter>
                        <option value="">{{ __('trms.proposed_titles.all_faculties') }}</option>
                        @foreach ($faculties as $faculty)
                        @php
                            $facultyName = match(app()->getLocale()) {
                                'ps' => $faculty->name_ps ?: $faculty->name_en,
                                'fa' => $faculty->name_dr ?: $faculty->name_en,
                                'ar' => $faculty->name_ar ?: $faculty->name_en,
                                default => $faculty->name_en,
                            };
                        @endphp

                        <option value="{{ $faculty->id }}" @selected($facultyId == $faculty->id)>
                            {{ $facultyName }} ({{ $faculty->titles_count }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    @if ($facultyId)
                        <a href="{{ route('trms.proposed-titles') }}" class="trms-btn trms-btn--ghost">
                            {{ __('trms.proposed_titles.clear_filter') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Result summary --}}
        <div class="trms-results-summary mb-4">
            <p class="trms-lead" style="margin: 0;">
                {{ __('trms.proposed_titles.showing', [
                    'from'  => $titles->firstItem() ?? 0,
                    'to'    => $titles->lastItem() ?? 0,
                    'total' => number_format($titles->total()),
                ]) }}
            </p>
        </div>

        @if ($titles->count())
            <div class="trms-titles-table-wrapper">
                <table class="trms-titles-table">
                    <thead>
                        <tr>
                            <th class="trms-titles-table__id" dir="ltr">ID</th>
                            <th class="trms-titles-table__ps" dir="rtl">پښتو</th>
                            <th class="trms-titles-table__dr" dir="rtl">دری</th>
                            <th class="trms-titles-table__ar" dir="rtl">العربية</th>
                            <th class="trms-titles-table__en" dir="ltr">English</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($titles as $title)
                            <tr>
                                <td class="trms-titles-table__id" dir="ltr">
                                    <code>{{ $title->title_code }}</code>
                                </td>
                                <td class="trms-titles-table__ps" dir="rtl" lang="ps">{{ $title->title_ps }}</td>
                                <td class="trms-titles-table__dr" dir="rtl" lang="fa">{{ $title->title_dr }}</td>
                                <td class="trms-titles-table__ar" dir="rtl" lang="ar">{{ $title->title_ar }}</td>
                                <td class="trms-titles-table__en" dir="ltr" lang="en">{{ $title->title_en }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$titles" />
        @else
            <div class="trms-empty">
                <p>{{ __('trms.proposed_titles.no_results') }}</p>
                <a href="{{ route('trms.proposed-titles') }}" class="trms-btn trms-btn--ghost">
                    {{ __('trms.proposed_titles.show_all') }}
                </a>
            </div>
        @endif

    </x-ajax-section>
</div>
@endsection