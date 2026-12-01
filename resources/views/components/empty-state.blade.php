@props(['title' => 'Belum ada data', 'message' => null])

<div class="ns-empty">
    <span class="ns-empty-icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
            <path d="M4.98 4a.5.5 0 0 0-.39.188L1.54 8H6a.5.5 0 0 1 .5.5 1.5 1.5 0 1 0 3 0A.5.5 0 0 1 10 8h4.46l-3.05-3.812A.5.5 0 0 0 11.02 4H4.98zM3.55 7.5 5.44 5h5.12l1.89 2.5H10.9a2.5 2.5 0 0 1-4.8 0H3.55z"/>
            <path d="M2 9.5V13a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V9.5a.5.5 0 0 0-.5-.5H14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2h-.5a.5.5 0 0 0-.5.5z"/>
        </svg>
    </span>
    <p class="fw-semibold text-dark mb-1">{{ $title }}</p>
    @if ($message)
        <p class="small mb-0">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
