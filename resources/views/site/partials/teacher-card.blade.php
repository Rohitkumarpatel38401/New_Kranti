<article class="ms-teacher-card {{ ($featured ?? false) ? 'ms-mentor-feature' : '' }}">
  <div class="ms-teacher-avatar {{ ($featured ?? false) ? 'ms-mentor-portrait' : '' }}">
    @if ($member->mediaUrl('photo_path'))
      <img src="{{ $member->mediaUrl('photo_path') }}" alt="{{ $member->name }}" loading="lazy">
    @else
      {{ \Illuminate\Support\Str::of($member->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
    @endif
    @if ($featured ?? false)
      <span class="ms-mentor-orbit" aria-hidden="true"></span>
    @endif
  </div>
  <div class="ms-teacher-info {{ ($featured ?? false) ? 'ms-mentor-copy' : '' }}">
    @if ($featured ?? false)
      <span class="ms-mentor-eyebrow">{{ __('site.home.faculty_label') }}</span>
    @endif
    <div class="ms-teacher-name">{{ $member->name }}</div>
    <div class="ms-teacher-subject">{{ $member->localized('designation') }}@if ($member->qualification) · {{ $member->qualification }}@endif</div>
    @if ($member->experience_years)
      <div class="ms-teacher-exp">@include('site.partials.icon', ['name' => 'star']) {{ __('site.common.years_exp', ['years' => $member->experience_years]) }}</div>
    @endif
  </div>
</article>
