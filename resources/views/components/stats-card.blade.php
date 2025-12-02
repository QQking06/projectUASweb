{{-- resources/views/components/stats-card.blade.php --}}
<div class="bg-white rounded-3 p-4 border" style="border-color:#E5E7EB;">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <p class="text-muted mb-1" style="font-size:14px;">{{ $title }}</p>
            <p class="mb-0" style="font-size:18px; color:#1E1E1E; font-weight:600;">
                {{ $value }}
            </p>
        </div>

        <div class="rounded-3 d-flex align-items-center justify-content-center"
             style="width:48px; height:48px; background-color:{{ $color }}20; color:{{ $color }};">
            {{ $icon }}
        </div>
    </div>
</div>
