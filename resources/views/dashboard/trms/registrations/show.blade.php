@extends('dashboard.dashMaster')

@section('title', 'Review ' . $registration->registration_id)

@section('header')
    @include('dashboard.dashHeader')
@endsection

@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center">
    <h1>Review: <code>{{ $registration->registration_id }}</code></h1>
    <a href="{{ route('dashboard.trms.index') }}" class="btn btn-sm btn-secondary">← Back to list</a>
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

{{-- ─────────── Read-only snapshot ─────────── --}}
<section class="section">
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Researcher</h5>
                    <dl class="row mb-0">
                        <dt class="col-4">Name</dt><dd class="col-8">{{ $registration->full_name }}</dd>
                        <dt class="col-4">Rank</dt><dd class="col-8">{{ __('trms.opt.ranks.' . $registration->academic_rank) }}</dd>
                        <dt class="col-4">Qualification</dt><dd class="col-8">{{ __('trms.opt.qualifications.' . $registration->qualification) }}</dd>
                        <dt class="col-4">Email</dt><dd class="col-8">{{ $registration->email }}</dd>
                        <dt class="col-4">Mobile</dt><dd class="col-8">{{ $registration->mobile }}</dd>
                        <dt class="col-4">Country</dt><dd class="col-8">{{ $registration->country }}</dd>
                        <dt class="col-4">Province</dt><dd class="col-8">{{ __('trms.opt.provinces.' . $registration->province) }}</dd>
                        <dt class="col-4">Department</dt><dd class="col-8">{{ $registration->department }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Institution</h5>
                    <dl class="row mb-0">
                        <dt class="col-4">Name</dt><dd class="col-8">{{ $registration->institution_name }}</dd>
                        <dt class="col-4">Category</dt><dd class="col-8">{{ __('trms.opt.institution_categories.' . $registration->institution_category) }}</dd>
                        <dt class="col-4">Ownership</dt><dd class="col-8">{{ __('trms.opt.ownership.' . $registration->institution_ownership) }}</dd>
                        <dt class="col-4">Country</dt><dd class="col-8">{{ $registration->institution_country }}</dd>
                        <dt class="col-4">Province</dt><dd class="col-8">{{ $registration->institution_province ? __('trms.opt.provinces.' . $registration->institution_province) : '—' }}</dd>
                        <dt class="col-4">Faculty</dt><dd class="col-8">{{ $registration->faculty ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Proposed Research</h5>
            <dl class="row mb-0">
                <dt class="col-3">Original Title</dt><dd class="col-9">{{ $registration->proposed_title }}</dd>
                <dt class="col-3">Language</dt><dd class="col-9">{{ __('trms.opt.title_languages.' . $registration->title_language) }}</dd>
                <dt class="col-3">Theme</dt><dd class="col-9">{{ __('trms.opt.themes.' . $registration->theme) }}</dd>
                <dt class="col-3">Subtheme</dt><dd class="col-9">{{ __('trms.opt.subthemes.' . $registration->subtheme) }}</dd>
                <dt class="col-3">Category</dt><dd class="col-9">{{ __('trms.opt.categories.' . $registration->category) }}</dd>
                <dt class="col-3">Authors</dt><dd class="col-9">{{ $registration->number_of_authors }}</dd>
                <dt class="col-3">Keywords</dt><dd class="col-9">{{ $registration->keywords }}</dd>
                <dt class="col-3">Rationale</dt><dd class="col-9">{{ $registration->rationale }}</dd>
                <dt class="col-3">Maqasid</dt>
                <dd class="col-9">
                    @foreach (['din' => 'DIN','nafs' => 'NAFS','aql' => 'AQL','nasl' => 'NASL','mal' => 'MAL'] as $k => $code)
                        @if ($registration->{'maqasid_' . $k})
                            <span class="badge bg-success">{{ $code }}</span>
                        @endif
                    @endforeach
                </dd>
            </dl>
        </div>
    </div>
</section>

{{-- ─────────── Review panel ─────────── --}}
<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Review Panel</h5>

            <form method="POST" action="{{ route('dashboard.trms.review.update', $registration) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="review_status" class="form-select" required>
                            @foreach (['Submitted','Under Technical Review','Revision Required','Approved','Rejected'] as $s)
                                <option value="{{ $s }}" @selected($registration->review_status === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Revised Title <small class="text-muted">(optional)</small></label>
                        <input type="text" name="revised_title" class="form-control"
                               value="{{ old('revised_title', $registration->revised_title) }}" maxlength="300"
                               placeholder="If the committee suggested wording changes">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Approved Title <small class="text-muted">(optional — final approved wording)</small></label>
                        <input type="text" name="approved_title" class="form-control"
                               value="{{ old('approved_title', $registration->approved_title) }}" maxlength="300"
                               placeholder="Leave blank if the original/revised title is approved as-is">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Committee Comments <small class="text-muted">(internal — not shown to researcher)</small></label>
                        <textarea name="committee_comments" class="form-control" rows="3">{{ old('committee_comments', $registration->committee_comments) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Message to Researcher <small class="text-muted">(shown on the tracking page)</small></label>
                        <textarea name="message_to_researcher" class="form-control" rows="3">{{ old('message_to_researcher', $registration->message_to_researcher) }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary">
                        <i class="bi bi-check2-circle"></i> Save Review
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection

@section('footer')
    @include('dashboard.dashFooter')
@endsection