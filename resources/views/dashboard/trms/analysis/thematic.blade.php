@extends('dashboard.dashMaster')

@section('title', 'Thematic Analysis')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center">
    <h1>Research Themes &amp; Maqasid</h1>
    @include('dashboard.trms.analysis._pdf_buttons', ['routeBase' => 'dashboard.trms.pdf.thematic'])
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">By Theme</h5>
                    <div style="height: 420px;"><canvas id="themesChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Maqasid Coverage</h5>
                    <div style="height: 420px;"><canvas id="maqasidChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <h5 class="card-title">All Themes</h5>
            <table class="table table-sm">
                <thead class="table-light"><tr><th>Theme</th><th class="text-end">Registrations</th></tr></thead>
                <tbody>
                    @foreach ($themes as $r)
                        <tr><td>{{ $r->name }}</td><td class="text-end">{{ $r->registrations }}</td></tr>
                    @endforeach
                </tbody>
            </table>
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

    var themesEl = document.getElementById('themesChart');
    if (themesEl) {
        new Chart(themesEl, {
            type: 'bar',
            data: {
                labels: @json($themes->pluck('name')),
                datasets: [{ data: @json($themes->pluck('registrations')), backgroundColor: '#0b5d4b', borderRadius: 6 }]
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

    var maqasidEl = document.getElementById('maqasidChart');
    if (maqasidEl) {
        new Chart(maqasidEl, {
            type: 'radar',
            data: {
                labels: ['DIN','NAFS','AQL','NASL','MAL'],
                datasets: [{
                    data: [{{ $maqasid['DIN'] }},{{ $maqasid['NAFS'] }},{{ $maqasid['AQL'] }},{{ $maqasid['NASL'] }},{{ $maqasid['MAL'] }}],
                    backgroundColor: 'rgba(11,93,75,.2)',
                    borderColor: '#0b5d4b',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { r: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }
});
</script>
@endpush