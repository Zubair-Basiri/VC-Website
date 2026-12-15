@extends('dashboard.trms.pdf.layout')

@section('content')
<div class="report-title-container">
    <div class="report-title">
        {{ $title }}
    </div>
    <div class="report-subtitle">
        کندهار پوهنتون — ساینسي څېړنې
    </div>
</div>

<table class="charts">
    <tr>
        <td>
            @if ($chart1) <img src="{{ $chart1 }}" alt="chart1"> @else <div class="missing">{{ __('trms.analysis.chart_unavailable', [], $lang) }}</div> @endif
        </td>
        <td>
            @if ($chart2) <img src="{{ $chart2 }}" alt="chart2"> @else <div class="missing">{{ __('trms.analysis.chart_unavailable', [], $lang) }}</div> @endif
        </td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th>{{ __('trms.form.province', [], $lang) }}</th>
            <th>{{ __('trms.analysis.registrations', [], $lang) }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $row)
            <tr>
                <td>{{ $row['label'] }}</td>
                <td class="num">{{ $row['value'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection