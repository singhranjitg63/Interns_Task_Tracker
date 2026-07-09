{{--
    Shared avatar component — takes a $user (Team Lead or Intern) and an
    optional $size (px). Interns use InternProfile::imageUrl(); Team Leads
    (who have no profile/image table) get a ui-avatars.com placeholder.
--}}
@props(['user', 'size' => 40, 'showName' => true])

@php
    $src = $user->isIntern() && $user->internProfile
        ? $user->internProfile->imageUrl()
        : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0d6efd&color=fff';
@endphp

<div class="d-flex align-items-center gap-2">
    <img src="{{ $src }}"
         alt="{{ $user->name }}"
         class="rounded-circle"
         style="width: {{ $size }}px; height: {{ $size }}px; object-fit: cover;">

    @if ($showName)
        <span>{{ $user->name }}</span>
    @endif
</div>