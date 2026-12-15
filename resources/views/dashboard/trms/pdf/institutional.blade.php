@extends('dashboard.trms.pdf.layout')
@section('content')
<h1 class="title">{{ $title }}</h1>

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
            <th>{{ __('trms.analysis.institutional.categories', [], $lang) }}</th>
            <th>{{ __('trms.analysis.registrations', [], $lang) }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $row)
            <tr><td>{{ $row['label'] }}</td><td class="num">{{ $row['value'] }}</td></tr>
        @endforeach
    </tbody>
</table>

<table class="data" style="margin-top: 20px;">
    <thead>
        <tr>
            <th>{{ __('trms.analysis.institutional.ownership', [], $lang) }}</th>
            <th>{{ __('trms.analysis.registrations', [], $lang) }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($ownership as $row)
            <tr><td>{{ $row['label'] }}</td><td class="num">{{ $row['value'] }}</td></tr>
        @endforeach
    </tbody>
</table>
@endsection