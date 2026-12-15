@extends('dashboard.dashMaster')

@section('title', 'TRMS — Registrations')

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center">
    <div>
        <h1>Title Registrations</h1>
        <nav><ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashHome') }}">Home</a></li>
            <li class="breadcrumb-item active">TRMS</li>
        </ol></nav>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<section class="section">
    <div class="card">
        <div class="card-body pt-3">

            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control"
                           placeholder="Search ID, title, name, email…">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach (['Submitted','Under Initial Screening','Under Technical Review','Revision Required','Revised Title Received','Approved','Rejected','Duplicate','Withdrawn'] as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Researcher</th>
                            <th>Province</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $r)
                            <tr>
                                <td><code>{{ $r->registration_id }}</code></td>
                                <td>{{ Str::limit($r->proposed_title, 60) }}</td>
                                <td>{{ $r->full_name }}</td>
                                <td>{{ __('trms.opt.provinces.' . $r->province) }}</td>
                                <td>
                                    <span class="badge bg-{{ match($r->review_status) {
                                        'Approved'              => 'success',
                                        'Rejected', 'Duplicate' => 'danger',
                                        'Revision Required'     => 'warning',
                                        'Submitted'             => 'secondary',
                                        default                 => 'info',
                                    } }}">{{ $r->review_status }}</span>
                                </td>
                                <td>{{ $r->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('dashboard.trms.show', $r) }}"
                                       class="btn btn-sm btn-outline-primary">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">No registrations yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $registrations->links() }}
        </div>
    </div>
</section>
@endsection

@section('footer')
    @include('dashboard.dashFooter')
@endsection