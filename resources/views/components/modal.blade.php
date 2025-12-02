{{-- resources/views/components/modal.blade.php --}}
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius:16px;">

      <div class="modal-header">
        <h5 class="modal-title fw-semibold" style="color:#1E1E1E;">
          {{ $title }}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        {{ $slot }}
      </div>

      @if(isset($footer))
      <div class="modal-footer">
        {{ $footer }}
      </div>
      @endif

    </div>
  </div>
</div>
