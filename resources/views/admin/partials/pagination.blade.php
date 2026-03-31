@php
    $paginator = $paginator ?? ($activities ?? null);
@endphp

@if($paginator && method_exists($paginator, 'links'))
    <div class="mt-3">
        {{ $paginator->links('pagination::bootstrap-5') }}
    </div>
@endif
