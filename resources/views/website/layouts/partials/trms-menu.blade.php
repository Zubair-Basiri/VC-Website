@php
    $isTrmsActive = request()->routeIs('trms.*');
@endphp

<li @if ($isTrmsActive) class="active" @endif>
    <a href="{{ route('trms.home') }}" class="nav-link text-left">TRMS</a>
</li>