@extends('dashboard.dashMaster')

@section('title', 'TRMS — Backup & Restore')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle">
    <h1>TRMS — Backup &amp; Restore</h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashHome') }}">Home</a></li>
        <li class="breadcrumb-item">TRMS</li>
        <li class="breadcrumb-item active">Backup &amp; Restore</li>
    </ol></nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
    </div>
@endif

<section class="section">

    {{-- Current data counts --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card"><div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Faculties</div>
                <div class="fs-3 fw-bold text-success">{{ number_format($currentCounts['faculties']) }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card"><div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">Proposed Titles</div>
                <div class="fs-3 fw-bold text-success">{{ number_format($currentCounts['proposed_titles']) }}</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card"><div class="card-body">
                <div class="text-muted small fw-bold text-uppercase">TRMS Registrations</div>
                <div class="fs-3 fw-bold text-success">{{ number_format($currentCounts['trms_registrations']) }}</div>
            </div></div>
        </div>
    </div>

    {{-- ────── DOWNLOAD ────── --}}
    <div class="card">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h5 class="card-title mb-1">
                    <i class="bi bi-download text-primary"></i> Download Backup
                </h5>
                <p class="small text-muted mb-0">
                    Saves a JSON file to your computer with all three TRMS tables —
                    <code>Faculties</code>, <code>Proposed Titles</code>, <code>Registrations</code>.
                    Nothing is stored on the server.
                </p>
            </div>
            <a href="{{ route('dashboard.trms.backup.download') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-download"></i> Download Backup Now
            </a>
        </div>
    </div>

    {{-- ────── RESTORE ────── --}}
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">
                <i class="bi bi-upload text-warning"></i> Restore from Backup File
            </h5>
            <p class="small text-muted mb-3">
                Upload a <code>trms-backup-*.json</code> file from your computer to restore the tables.
            </p>

            <form method="POST" action="{{ route('dashboard.trms.backup.restore') }}"
                enctype="multipart/form-data"
                id="restore-form"
                onsubmit="return confirmRestore(this);">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Backup File (.json)</label>
                        <input type="file" name="file" accept=".json,application/json" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Restore Mode</label>
                        <select name="mode" class="form-select" required>
                            <option value="merge">Merge — skip existing rows</option>
                            <option value="replace">Replace — delete all then insert</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-warning w-100">
                            <i class="bi bi-upload"></i> Restore
                        </button>
                    </div>
                </div>
            </form>

            <div class="alert alert-warning small mt-3 mb-0">
                <strong>Replace mode</strong> wipes all rows in <code>Faculties</code>,
                <code>Proposed Titles</code>, and <code>Registrations</code> before inserting from the backup.
                <strong>Always download a fresh backup first</strong> so you can roll back if needed.
            </div>
        </div>
    </div>

</section>
<script>
function confirmRestore(form) {
    var mode = form.querySelector('[name="mode"]').value;

    if (mode === 'replace') {
        return confirm(
            '⚠️  REPLACE MODE\n\n' +
            'This will DELETE ALL current TRMS data first, then insert everything from the backup.\n\n' +
            'Any records that exist now but are NOT in the backup will be permanently lost.\n\n' +
            'Are you sure you want to continue?'
        );
    }

    return confirm(
        '✓  MERGE MODE\n\n' +
        'Existing records will be skipped. Only new records from the backup will be added.\n\n' +
        'Nothing will be deleted.\n\n' +
        'Continue?'
    );
}
</script>
@endsection

@section('footer')
    @include('dashboard.dashFooter')
@endsection