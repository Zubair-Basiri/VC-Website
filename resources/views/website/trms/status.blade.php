@extends('website.layouts.trms')
@section('title', __('trms.status.title'))

@section('content')
<div class="trms-container">
    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.status.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.status.title') }}</h1>
        <p class="trms-lead">{{ __('trms.status.lead') }}</p>
    </header>

    <form method="GET" action="{{ route('trms.status') }}" class="trms-card mb-6">
        <div class="trms-grid trms-grid--2">
            <div>
                <label class="trms-label">Tracking ID</label>
                <input type="text" name="ref" value="{{ $ref }}" dir="ltr" class="trms-input" placeholder="TRMS-2026-000128">
            </div>
            <div>
                <label class="trms-label">Email</label>
                <input type="email" name="email" value="{{ $email }}" dir="ltr" class="trms-input" placeholder="your@email.com">
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="trms-btn trms-btn--primary">{{ __('trms.status.button') }}</button>
        </div>
    </form>

    @if ($needsEmail)
        <div class="trms-alert trms-alert--info">Please enter the email address you used when submitting.</div>
    @endif

    @if ($notFound)
        <div class="trms-alert trms-alert--info">
            No registration found with that ID and email. Please check and try again.
        </div>
    @endif

    @if ($record)
        <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr] mb-8">
            <section class="trms-card">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-[color:var(--trms-muted)] uppercase">{{ __('trms.status.current') }}</p>
                        <p class="text-lg font-extrabold text-[color:var(--trms-green)]" dir="ltr">{{ $record->registration_id }}</p>
                    </div>
                    <x-status-badge :status="$record->review_status" />
                </div>
                <dl class="grid gap-3 text-sm">
                    <div><dt class="trms-kpi__label">Title</dt><dd class="mt-1">{{ $record->approved_title ?? $record->revised_title ?? $record->proposed_title }}</dd></div>
                    <div><dt class="trms-kpi__label">Submitted</dt><dd class="mt-1">{{ $record->created_at->format('Y-m-d') }}</dd></div>
                    @if ($record->message_to_researcher)
                        <div><dt class="trms-kpi__label">Message from committee</dt><dd class="mt-1">{{ $record->message_to_researcher }}</dd></div>
                    @endif
                    {{-- <div><dt class="trms-kpi__label">Manuscript</dt><dd class="mt-1">{{ $record->manuscript_status }}</dd></div> --}}
                </dl>
            </section>
            <aside class="trms-card">
                <h2 class="trms-card__title mb-3">{{ __('trms.form.researcher_info') }}</h2>
                <dl class="grid gap-3 text-sm">
                    <div><dt class="trms-kpi__label">Name</dt><dd class="mt-1">{{ $record->full_name }}</dd></div>
                    <div><dt class="trms-kpi__label">Institution</dt><dd class="mt-1">{{ $record->institution_name }}</dd></div>
                    <div><dt class="trms-kpi__label">Province</dt><dd class="mt-1">{{ __('trms.opt.provinces.' . $record->province) }}</dd></div>
                </dl>
            </aside>
        </div>
    @endif

    @if ($recent->isNotEmpty())
        <h2 class="trms-h2 mt-8 mb-3">{{ __('trms.status.recent') }}</h2>
        <x-data-table :rows="$recent->map(fn ($r) => [
            'id' => $r->registration_id,
            'title' => Str::limit($r->proposed_title, 60),
            'province' => __('trms.opt.provinces.' . $r->province),
            'status' => $r->review_status,
            'date' => $r->created_at->format('Y-m-d'),
        ])->all()" :columns="[
            ['key' => 'id', 'label' => '#'],
            ['key' => 'title', 'label' => __('trms.form.title_field')],
            ['key' => 'province', 'label' => __('trms.form.province')],
            ['key' => 'status', 'label' => __('trms.status.current'), 'badge' => true],
            ['key' => 'date', 'label' => __('trms.analysis.approved'), 'align' => 'end'],
        ]" />
    @endif
</div>
@endsection