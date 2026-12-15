@extends('dashboard.dashMaster')

@section('title', 'Import Proposed Titles')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle">
    <h1>Import Proposed Titles</h1>
    <nav><ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashHome') }}">Home</a></li>
        <li class="breadcrumb-item active">Import Titles</li>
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
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Upload Word Document (.docx)</h5>
            <p class="text-muted small mb-3">
                The parser expects faculty headings containing one of: <code>Faculty of</code>,
                <code>پوهنځی</code>, <code>كلية</code>. Table rows with a title code
                (e.g. <code>SHR-FQH-0001</code>) are treated as titles.
            </p>

            <form method="POST" action="{{ route('dashboard.trms.proposed-titles.import.upload') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Word Document (.docx)</label>
                        <input type="file" name="docx" accept=".docx" class="form-control" required>
                        <div class="form-text">Max 50 MB. Expected: 33 faculties, 6,246 titles.</div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="dry_run" value="1" class="form-check-input" id="dry_run" checked>
                            <label class="form-check-label" for="dry_run">Dry run (preview only)</label>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="update" value="1" class="form-check-input" id="update">
                            <label class="form-check-label" for="update">Update existing titles</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-upload"></i> Process Document
                </button>
            </form>
        </div>
    </div>

    @if ($report)
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">
                    Import Report
                    @if ($report['dry_run'] ?? false)
                        <span class="badge bg-info ms-2">DRY RUN</span>
                    @endif
                </h5>

                @if (isset($report['error']))
                    <div class="alert alert-danger">{{ $report['error'] }}</div>
                @else
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6>Faculties</h6>
                            <table class="table table-sm">
                                <tr><td>Inserted</td><td class="text-end fw-bold">{{ $report['faculties']['inserted'] }}</td></tr>
                                <tr><td>Matched (existing)</td><td class="text-end">{{ $report['faculties']['matched'] }}</td></tr>
                                <tr><td>Errors</td><td class="text-end">{{ count($report['faculties']['errors']) }}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Titles</h6>
                            <table class="table table-sm">
                                <tr><td>Inserted</td><td class="text-end fw-bold">{{ $report['titles']['inserted'] }}</td></tr>
                                <tr><td>Skipped (existing)</td><td class="text-end">{{ $report['titles']['skipped'] }}</td></tr>
                                <tr><td>Updated</td><td class="text-end">{{ $report['titles']['updated'] }}</td></tr>
                                <tr><td>Failed</td><td class="text-end text-danger">{{ $report['titles']['failed'] }}</td></tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <h6>Validation</h6>
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr><th>Metric</th><th class="text-end">Expected</th><th class="text-end">Extracted</th><th class="text-end">In DB After</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Faculties</td>
                                <td class="text-end">{{ $report['validation']['faculties_expected'] }}</td>
                                <td class="text-end {{ $report['validation']['faculties_extracted'] === $report['validation']['faculties_expected'] ? 'text-success' : 'text-danger fw-bold' }}">{{ $report['validation']['faculties_extracted'] }}</td>
                                <td class="text-end">{{ $report['validation']['faculties_in_db_after'] }}</td>
                            </tr>
                            <tr>
                                <td>Titles</td>
                                <td class="text-end">{{ number_format($report['validation']['titles_expected']) }}</td>
                                <td class="text-end {{ $report['validation']['titles_extracted'] === $report['validation']['titles_expected'] ? 'text-success' : 'text-danger fw-bold' }}">{{ number_format($report['validation']['titles_extracted']) }}</td>
                                <td class="text-end">{{ number_format($report['validation']['titles_in_db_after']) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    @if ($report['parser_errors_total'] > 0)
                        <h6 class="mt-3 text-danger">Parser Errors ({{ $report['parser_errors_total'] }})</h6>
                        <ul class="small">
                            @foreach (array_slice($report['parser_errors'], 0, 20) as $err)
                                <li>{{ $err['message'] ?? '' }} @if(isset($err['title_code']))<code>{{ $err['title_code'] }}</code>@endif</li>
                            @endforeach
                        </ul>
                        @if ($report['parser_errors_total'] > 20)
                            <p class="small text-muted">… and {{ $report['parser_errors_total'] - 20 }} more.</p>
                        @endif
                    @endif

                    @if (! empty($report['warnings']))
                        <h6 class="mt-3 text-warning">Warnings</h6>
                        <ul class="small">
                            @foreach (array_slice($report['warnings'], 0, 10) as $w)
                                <li>{{ $w }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if (($report['dry_run'] ?? false) && ! isset($report['error']))
                        <div class="alert alert-info mt-3 mb-0">
                            This was a <strong>dry run</strong> — nothing was inserted. Re-upload without the
                            "Dry run" checkbox to commit the data.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif
</section>
@endsection

@section('footer')
    @include('dashboard.dashFooter')
@endsection