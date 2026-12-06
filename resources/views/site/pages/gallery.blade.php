@extends('site.layouts.app')

@section('title', __('site.gallery.title'))

@section('content')
@include('site.partials.page-hero', ['title' => __('site.gallery.title'), 'sub' => __('site.gallery.sub'), 'image' => asset('images/site/hero-gallery.png')])

<section class="ms-section ms-section--white">
  <div class="kc-container">
    @if ($items->isEmpty())
      <div class="ms-empty">{{ __('site.gallery.empty') }}</div>
    @else
      @php($categories = $items->pluck('category')->filter()->unique()->values())
      @if ($categories->count() > 1)
        <div class="ms-chip-row" id="msGalleryFilters">
          <button type="button" class="ms-filter-btn active" data-filter="">{{ __('site.courses.all') }}</button>
          @foreach ($categories as $category)
            <button type="button" class="ms-filter-btn" data-filter="{{ $category }}">{{ \Illuminate\Support\Str::title($category) }}</button>
          @endforeach
        </div>
      @endif
      <div class="ms-grid-3 ms-gallery-page-grid" id="msGallery">
        @foreach ($items as $item)
          <figure class="ms-gallery-item ms-gallery-page-card" data-category="{{ $item->category }}">
            <a class="ms-gallery-view-trigger" href="{{ $item->mediaUrl() }}" data-gallery-open data-title="{{ $item->localized('title') }}">
              <img class="ms-media-img" src="{{ $item->mediaUrl() }}" alt="{{ $item->localized('title') }}" loading="lazy">
              <span class="ms-gallery-view-hint">@include('site.partials.icon', ['name' => 'expand'])</span>
            </a>
            <figcaption class="ms-gallery-page-caption">{{ $item->localized('title') }}</figcaption>
          </figure>
        @endforeach
      </div>
    @endif
  </div>
</section>

@if ($items->isNotEmpty())
  <div class="ms-gallery-viewer" id="msGalleryViewer" aria-hidden="true">
    <div class="ms-gallery-viewer-panel" role="dialog" aria-modal="true" aria-label="{{ __('site.gallery.title') }}" tabindex="-1">
      <button class="ms-gallery-viewer-close" id="msGalleryViewerClose" type="button" aria-label="Close image viewer">
        @include('site.partials.icon', ['name' => 'close'])
      </button>
      <div class="ms-gallery-viewer-stage">
        <button class="ms-gallery-viewer-arrow ms-gallery-viewer-prev" id="msGalleryViewerPrev" type="button" aria-label="Previous image">
          @include('site.partials.icon', ['name' => 'chevron-left'])
        </button>
        <img class="ms-gallery-viewer-image" id="msGalleryViewerImage" src="" alt="">
        <button class="ms-gallery-viewer-arrow ms-gallery-viewer-next" id="msGalleryViewerNext" type="button" aria-label="Next image">
          @include('site.partials.icon', ['name' => 'chevron-right'])
        </button>
      </div>
      <div class="ms-gallery-viewer-caption">
        <p id="msGalleryViewerTitle"></p>
        <span id="msGalleryViewerCounter" aria-live="polite"></span>
      </div>
    </div>
  </div>
@endif

@push('scripts')
<script>
  (function () {
    const gallery = document.getElementById('msGallery');
    const viewer = document.getElementById('msGalleryViewer');
    if (!gallery || !viewer) return;

    const panel = viewer.querySelector('.ms-gallery-viewer-panel');
    const viewerImage = document.getElementById('msGalleryViewerImage');
    const viewerTitle = document.getElementById('msGalleryViewerTitle');
    const viewerCounter = document.getElementById('msGalleryViewerCounter');
    const previousButton = document.getElementById('msGalleryViewerPrev');
    const nextButton = document.getElementById('msGalleryViewerNext');
    let activeIndex = 0;
    let activeSlides = [];
    let returnFocusTo = null;

    const getVisibleSlides = function () {
      return Array.from(gallery.querySelectorAll('[data-gallery-open]')).filter(function (link) {
        return link.closest('[data-category]').style.display !== 'none';
      });
    };

    const showSlide = function (index, direction) {
      if (!activeSlides.length) return;
      activeIndex = (index + activeSlides.length) % activeSlides.length;
      const slide = activeSlides[activeIndex];
      const image = slide.querySelector('img');
      viewerImage.src = image.currentSrc || image.src;
      viewerImage.alt = image.alt;
      viewerTitle.textContent = slide.dataset.title || image.alt;
      viewerCounter.textContent = (activeIndex + 1) + ' / ' + activeSlides.length;
      previousButton.disabled = activeSlides.length < 2;
      nextButton.disabled = activeSlides.length < 2;

      viewerImage.classList.remove('slide-next', 'slide-prev');
      if (direction) {
        void viewerImage.offsetWidth;
        viewerImage.classList.add(direction === 'next' ? 'slide-next' : 'slide-prev');
      }
    };

    const closeViewer = function () {
      viewer.classList.remove('open');
      viewer.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('ms-gallery-viewer-open');
      if (returnFocusTo) returnFocusTo.focus();
    };

    gallery.addEventListener('click', function (event) {
      const link = event.target.closest('[data-gallery-open]');
      if (!link) return;
      event.preventDefault();
      activeSlides = getVisibleSlides();
      activeIndex = activeSlides.indexOf(link);
      returnFocusTo = link;
      showSlide(activeIndex);
      viewer.classList.add('open');
      viewer.setAttribute('aria-hidden', 'false');
      document.body.classList.add('ms-gallery-viewer-open');
      document.getElementById('msGalleryViewerClose').focus();
    });

    document.getElementById('msGalleryViewerClose').addEventListener('click', closeViewer);
    previousButton.addEventListener('click', function () { showSlide(activeIndex - 1, 'prev'); });
    nextButton.addEventListener('click', function () { showSlide(activeIndex + 1, 'next'); });
    viewer.addEventListener('click', function (event) {
      if (event.target === viewer) closeViewer();
    });

    document.addEventListener('keydown', function (event) {
      if (!viewer.classList.contains('open')) return;
      if (event.key === 'Escape') {
        event.preventDefault();
        closeViewer();
      }
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        showSlide(activeIndex - 1, 'prev');
      }
      if (event.key === 'ArrowRight') {
        event.preventDefault();
        showSlide(activeIndex + 1, 'next');
      }
      if (event.key === 'Tab') {
        const focusableButtons = Array.from(panel.querySelectorAll('button:not(:disabled)'));
        const firstButton = focusableButtons[0];
        const lastButton = focusableButtons[focusableButtons.length - 1];
        if (event.shiftKey && document.activeElement === firstButton) {
          event.preventDefault();
          lastButton.focus();
        } else if (!event.shiftKey && document.activeElement === lastButton) {
          event.preventDefault();
          firstButton.focus();
        }
      }
    });

    document.querySelectorAll('#msGalleryFilters [data-filter]').forEach(function (button) {
      button.addEventListener('click', function () {
        document.querySelectorAll('#msGalleryFilters [data-filter]').forEach(function (filterButton) {
          filterButton.classList.toggle('active', filterButton === button);
        });
        gallery.querySelectorAll('[data-category]').forEach(function (item) {
          item.style.display = !button.dataset.filter || item.dataset.category === button.dataset.filter ? '' : 'none';
        });
      });
    });
  })();
</script>
@endpush
@endsection
