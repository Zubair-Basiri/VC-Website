@extends('dashboard.dashMaster')

@section('title', 'Institutional Analysis')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center">
    <h1>Institutional Participation</h1>
    @include('dashboard.trms.analysis._pdf_buttons', ['routeBase' => 'dashboard.trms.pdf.institutional'])
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">By Category</h5>
                    <div style="height: 320px;"><canvas id="catsChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">By Ownership</h5>
                    <div style="height: 320px;"><canvas id="ownsChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <h5 class="card-title">All Categories</h5>
            <table class="table table-sm">
                <thead class="table-light"><tr><th>Category</th><th class="text-end">Registrations</th></tr></thead>
                <tbody>
                    @foreach ($categories as $r)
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

    var catsEl = document.getElementById('catsChart');
    if (catsEl) {
        new Chart(catsEl, {
            type: 'doughnut',
            data: {
                labels: @json($categories->pluck('name')),
                datasets: [{
                    data: @json($categories->pluck('registrations')),
                    backgroundColor: ['#0b5d4b','#c19a2b','#2a7d68','#d4b155','#4a9a86','#a8841f','#1a6d5b']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    var ownsEl = document.getElementById('ownsChart');
    if (ownsEl) {
        new Chart(ownsEl, {
            type: 'bar',
            data: {
                labels: @json($ownership->pluck('name')),
                datasets: [{ data: @json($ownership->pluck('registrations')), backgroundColor: '#0b5d4b', borderRadius: 6 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }
});
</script>
@endpush