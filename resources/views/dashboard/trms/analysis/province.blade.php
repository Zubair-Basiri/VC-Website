@extends('dashboard.dashMaster')

@section('title', 'Province Analysis')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center">
    <h1>Participation by Researcher Province</h1>
    @include('dashboard.trms.analysis._pdf_buttons', ['routeBase' => 'dashboard.trms.pdf.province'])
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Registrations by Province</h5>
            <div style="height: 380px;">
                <canvas id="provinceChart"></canvas>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <h5 class="card-title">All Provinces</h5>
            <table class="table table-sm table-striped">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Province</th>
                        <th class="text-end">Registrations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $i => $r)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $r->name }}</td>
                            <td class="text-end">{{ $r->registrations }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">No data yet.</td></tr>
                    @endforelse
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
    var el = document.getElementById('provinceChart');
    if (!el) return;

    new Chart(el, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Registrations',
                data: @json($chartData),
                backgroundColor: '#0b5d4b',
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
});
</script>
@endpush