@props(['status' => ''])

@php
    $map = [
        'Approved'                => 'approved',
        'Under Technical Review'  => 'review',
        'Under Initial Screening' => 'review',
        'Revision Required'       => 'revision',
        'Revised Title Received'  => 'revision',
        'Rejected'                => 'rejected',
        'Duplicate'               => 'rejected',
        'Withdrawn'               => 'draft',
        'Submitted'               => 'draft',
    ];
    $tone = $map[$status] ?? 'draft';
@endphp

<span class="trms-badge trms-badge--{{ $tone }}">{{ __('trms.statuses.'.$status) !== 'trms.statuses.'.$status ? __('trms.statuses.'.$status) : $status }}</span>