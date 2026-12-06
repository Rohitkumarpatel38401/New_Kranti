@if (session('status'))
  <div class="ms-alert ms-alert--ok ms-toast-alert" role="status">
    <span>{{ session('status') }}</span>
    <button type="button" class="ms-toast-alert-close" aria-label="Dismiss notification">&times;</button>
  </div>
@endif
@if ($errors->any())
  @php($validationMessages = $errors->all())
  <div class="ms-alert ms-alert--bad ms-toast-alert" role="alert">
    <ul class="ms-toast-alert-errors">
      @foreach (array_slice($validationMessages, 0, count($validationMessages) > 3 ? 2 : 3) as $message)
        <li>{{ $message }}</li>
      @endforeach
      @if (count($validationMessages) > 3)
        <li>{{ __('site.form.more_errors', ['count' => count($validationMessages) - 2]) }}</li>
      @endif
    </ul>
    <button type="button" class="ms-toast-alert-close" aria-label="Dismiss notification">&times;</button>
  </div>
@endif

@push('scripts')
  <script>
    document.querySelectorAll('.ms-toast-alert').forEach(function (toast) {
      document.body.appendChild(toast);

      var remaining = 6000;
      var startedAt = 0;
      var timeoutId;

      function startTimer() {
        startedAt = performance.now();
        toast.classList.remove('ms-toast-alert--paused');
        timeoutId = window.setTimeout(function () {
          toast.remove();
        }, remaining);
      }

      function pauseTimer() {
        if (!timeoutId) return;

        window.clearTimeout(timeoutId);
        timeoutId = null;
        remaining -= performance.now() - startedAt;
        toast.classList.add('ms-toast-alert--paused');
      }

      startTimer();
      toast.addEventListener('mouseenter', pauseTimer);
      toast.addEventListener('mouseleave', function () {
        if (remaining > 0 && !timeoutId) startTimer();
      });
      toast.addEventListener('focusin', pauseTimer);
      toast.addEventListener('focusout', function (event) {
        if (!toast.contains(event.relatedTarget) && remaining > 0 && !timeoutId) startTimer();
      });
    });

    document.querySelectorAll('.ms-toast-alert-close').forEach(function (button) {
      button.addEventListener('click', function () {
        button.closest('.ms-toast-alert')?.remove();
      });
    });
  </script>
@endpush
