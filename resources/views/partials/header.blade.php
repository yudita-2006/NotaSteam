@auth
    @php
        $user = auth()->user();
        $isOwner = ($user->peran ?? null) === 'owner';
        $displayName = $user->nama_lengkap ?? $user->name ?? 'Pengguna';
        $initials = collect(preg_split('/\s+/', trim($displayName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    @endphp

    <header class="ns-app-header no-print">
        <nav class="navbar navbar-expand-lg ns-navbar">
            <div class="container">
                <a class="navbar-brand ns-brand" href="{{ $isOwner ? route('owner.dashboard') : route('kasir.dashboard') }}">
                    NotaSteam
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nsMainNav"
                        aria-controls="nsMainNav" aria-expanded="false" aria-label="Buka navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="nsMainNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                        @if ($isOwner)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"
                                   href="{{ route('owner.dashboard') }}"
                                   @if (request()->routeIs('owner.dashboard')) aria-current="page" @endif>Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.laporan.*') ? 'active' : '' }}"
                                   href="{{ route('owner.laporan.index') }}"
                                   @if (request()->routeIs('owner.laporan.*')) aria-current="page" @endif>Laporan Pendapatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.jenis-layanan.*') ? 'active' : '' }}"
                                   href="{{ route('owner.jenis-layanan.index') }}"
                                   @if (request()->routeIs('owner.jenis-layanan.*')) aria-current="page" @endif>Jenis &amp; Layanan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('owner.akun.*') ? 'active' : '' }}"
                                   href="{{ route('owner.akun.edit') }}"
                                   @if (request()->routeIs('owner.akun.*')) aria-current="page" @endif>Akun Owner</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}"
                                   href="{{ route('kasir.dashboard') }}"
                                   @if (request()->routeIs('kasir.dashboard')) aria-current="page" @endif>Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kasir.transaksi.create') ? 'active' : '' }}"
                                   href="{{ route('kasir.transaksi.create') }}"
                                   @if (request()->routeIs('kasir.transaksi.create')) aria-current="page" @endif>Transaksi Baru</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kasir.transaksi.index') ? 'active' : '' }}"
                                   href="{{ route('kasir.transaksi.index') }}"
                                   @if (request()->routeIs('kasir.transaksi.index')) aria-current="page" @endif>Transaksi Tersimpan</a>
                            </li>
                        @endif
                    </ul>

                    <div class="d-flex align-items-center gap-3">
                        <span class="ns-avatar" aria-hidden="true">{{ $initials ?: 'NS' }}</span>
                        <div class="d-none d-md-block lh-sm">
                            <div class="fw-semibold">{{ $displayName }}</div>
                            <div class="small ns-muted">{{ $isOwner ? 'Owner' : 'Kasir' }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-secondary btn-touch" type="submit">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>
@endauth
