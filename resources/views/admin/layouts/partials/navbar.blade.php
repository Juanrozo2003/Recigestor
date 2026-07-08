<nav class="admin-topbar">
    <div>
        <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h5>
    </div>
    <div class="d-flex align-items-center">
        <span class="me-3">
            @if(Auth::user()->isRoot())
                <span class="badge bg-danger">Root</span>
            @else
                <span class="badge bg-info">Auxiliar</span>
            @endif
        </span>
        <span class="me-3">
            <i class="fas fa-user-circle"></i> {{ Auth::user()->nombre }}
        </span>
        <span class="text-muted small">
            <i class="fas fa-calendar"></i> {{ now()->format('d/m/Y') }}
        </span>
    </div>
</nav>
