@extends('site.layouts.app')

@section('title', __('site.registration.title'))

@section('content')
@include('site.partials.page-hero', ['title' => __('site.registration.title'), 'sub' => __('site.registration.sub'), 'image' => asset('images/site/hero-registration.png')])

@php($chosen = (int) old('course_id', $selected))
@php($selectedCourse = $courses->firstWhere('id', $chosen))
@php($otherCourses = $courses->where('id', '!=', $chosen)->take(3))

<section class="ms-section ms-section--soft">
  <div class="kc-container kc-with-sidebar">
    <div class="kc-main-col">
      <div class="ms-form-card">
        @if ($selectedCourse)
          <div class="kc-registration-selected">
            <div class="kc-registration-selected-media">
              @if ($selectedCourse->thumbnailUrl())
                <img src="{{ $selectedCourse->thumbnailUrl() }}" alt="" loading="lazy">
              @else
                <span>{{ $selectedCourse->code }}</span>
              @endif
            </div>
            <div class="kc-registration-selected-copy">
              <span>{{ __('site.form.course') }}</span>
              <h2>{{ $selectedCourse->localized('name') }}</h2>
              <p>{{ $selectedCourse->code }}@if ($selectedCourse->durationLabel()) · {{ $selectedCourse->durationLabel() }}@endif</p>
            </div>
          </div>
        @endif
        <h2 class="ms-section-title" style="font-size:1.3rem;margin-top:0">{{ __('site.registration.form_title') }}</h2>
        @include('site.partials.form-status')
        <form method="POST" action="{{ route('site.students.registration.submit') }}" novalidate>
          @csrf
          @include('site.partials.honeypot')
          <div class="ms-form-grid">
            @include('site.partials.field', ['name' => 'name', 'label' => __('site.form.name'), 'required' => true, 'attrs' => 'autocomplete="name" maxlength="150"'])
            @include('site.partials.field', ['name' => 'phone', 'label' => __('site.form.phone'), 'type' => 'tel', 'required' => true, 'attrs' => 'autocomplete="tel" inputmode="tel" maxlength="20"'])
            @include('site.partials.field', ['name' => 'email', 'label' => __('site.form.email'), 'type' => 'email', 'attrs' => 'autocomplete="email"'])
            <div class="ms-form-group">
              <label class="ms-form-label" for="f-course_id">{{ __('site.form.course') }}</label>
              <select id="f-course_id" name="course_id" class="ms-form-select" data-searchable>
                <option value="">{{ __('site.registration.choose_course') }}</option>
                @foreach ($courses as $course)
                  <option value="{{ $course->id }}" @selected($chosen === $course->id)>{{ $course->code }} — {{ $course->localized('name') }}</option>
                @endforeach
              </select>
              @error('course_id')<div class="ms-field-error">{{ $message }}</div>@enderror
            </div>
            @include('site.partials.field', ['name' => 'message', 'label' => __('site.form.message'), 'type' => 'textarea', 'class' => 'ms-span-2', 'rows' => 3])
          </div>
          <button type="submit" class="kc-btn kc-btn-gradient">{{ __('site.common.submit') }}</button>
        </form>
      </div>
      @if ($notices->isNotEmpty())
        <section class="kc-registration-news">
          @include('site.partials.section-head', ['label' => __('site.home.news_label'), 'title' => __('site.home.news_title')])
          <div class="ms-news-list">
            <div class="ms-news-track" id="msRegistrationNewsTrack">
              @foreach ($notices as $notice)
                <div class="ms-news-item">
                  <div class="ms-news-date">{{ $notice->published_at?->translatedFormat('d M Y') }}</div>
                  <div class="ms-news-content">
                    <div class="ms-news-title">{{ $notice->localized('title') }}</div>
                    @if ($notice->localized('body'))
                      <div class="ms-news-desc">{{ \Illuminate\Support\Str::limit($notice->localized('body'), 140) }}</div>
                    @endif
                  </div>
                  @if ($notice->badge)
                    <span class="ms-news-badge ms-news-badge--{{ $notice->badge }}">{{ \Illuminate\Support\Str::title($notice->badge) }}</span>
                  @endif
                </div>
              @endforeach
            </div>
          </div>
        </section>
        @if ($notices->count() > 3)
          @push('scripts')
            <script>
              (function () { var track = document.getElementById('msRegistrationNewsTrack'); if (track) track.innerHTML += track.innerHTML; })();
            </script>
          @endpush
        @endif
      @endif
    </div>
    @include('site.partials.sidebar', ['extra' => 'site.partials.sidebar-steps', 'showNews' => false])
  </div>
</section>

@if ($otherCourses->isNotEmpty())
  <section class="ms-section ms-section--white kc-registration-explore">
    <div class="kc-container">
      @include('site.partials.section-head', ['label' => __('site.nav.courses'), 'title' => __('site.courses.title'), 'sub' => __('site.courses.sub')])
      <div class="ms-grid-3">
        @foreach ($otherCourses as $course)
          @include('site.partials.course-card')
        @endforeach
      </div>
      <div class="ms-text-center" style="margin-top: 28px;">
        <a href="{{ route('site.courses.index') }}" class="kc-btn kc-btn-outline-indigo">{{ __('site.common.view_all_courses') }}</a>
      </div>
    </div>
  </section>
@endif

@push('styles')
  <style>
    .kc-registration-news { margin-top: 34px; }
    .kc-registration-news .ms-section-head { margin-bottom: 18px; }
  </style>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css">
@endpush
@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
  <script>
    // Type to search the course list; the plain <select> still works if the script cannot load.
    if (window.TomSelect) {
      document.querySelectorAll('select[data-searchable]').forEach(function (el) {
        new TomSelect(el, { create: false, allowEmptyOption: true, maxOptions: null });
      });
    }
  </script>
@endpush
@endsection
