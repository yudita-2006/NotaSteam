@props(['title', 'value', 'hint' => null])

<div class="card ns-card h-100">
    <div class="card-body">
        <p class="ns-muted small mb-2">{{ $title }}</p>
        <p class="ns-summary-value mb-1">{{ $value }}</p>
        @if ($hint)
            <p class="ns-muted small mb-0">{{ $hint }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
