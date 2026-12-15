@extends('dashboard.dashMaster')

@section('title', 'Academic Analysis')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center">
    <h1>Academic Rank &amp; Qualification</h1>
    @include('dashboard.trms.analysis._pdf_buttons', ['routeBase' => 'dashboard.trms.pdf.academic'])
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">By Rank</h5>
                    <div style="height: 320px;"><canvas id="ranksChart"></canvas></div>
                </div>
            </div>
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light"><tr><th>Rank</th><th class="text-end">Registrations</th></tr></thead>
                        <tbody>
                            @foreach ($ranks as $r)
                                <tr><td>{{ $r->name }}</td><td class="text-end">{{ $r->registrations }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">By Qualification</h5>
                    <div style="height: 320px;"><canvas id="qualsChart"></canvas></div>
                </div>
            </div>
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light"><tr><th>Qualification</th><th class="text-end">Registrations</th></tr></thead>
                        <tbody>
                            @foreach ($quals as $r)
                                <tr><td>{{ $r->name }}</td><td class="text-end">{{ $r->registrations }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('footer')
    @include('dashboard.dashFooter')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;

    var ranksEl = document.getElementById('ranksChart');
    if (ranksEl) {
        new Chart(ranksEl, {
            type: 'bar',
            data: {
                labels: @json($ranks->pluck('name')),
                datasets: [{ data: @json($ranks->pluck('registrations')), backgroundColor: '#0b5d4b', borderRadius: 6 }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    var qualsEl = document.getElementById('qualsChart');
    if (qualsEl) {
        new Chart(qualsEl, {
            type: 'doughnut',
            data: {
                labels: @json($quals->pluck('name')),
                datasets: [{
                    data: @json($quals->pluck('registrations')),
                    backgroundColor: ['#0b5d4b','#c19a2b','#2a7d68','#d4b155','#4a9a86','#a8841f','#1a6d5b','#e0c778']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
});
</script>
@endpush