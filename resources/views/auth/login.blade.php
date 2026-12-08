@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="card ns-card">
        <div class="card-body p-4 p-md-5">
            <h1 class="h4 fw-bold mb-1">Silakan masuk</h1>
            <p class="ns-muted mb-4">Masukkan username dan password akun Anda.</p>

            <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text"
                           class="form-control form-control-lg @error('username') is-invalid @enderror"
                           id="username"
                           name="username"
                           value="{{ old('username') }}"
                           autocomplete="username"
                           autofocus
                           required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group input-group-lg">
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               autocomplete="current-password"
                               required>
                        <button class="btn btn-outline-secondary"
                                type="button"
                                data-toggle-password="#password"
                                aria-label="Tampilkan password">Lihat</button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button class="btn btn-ns btn-lg btn-touch w-100" type="submit">Masuk</button>
            </form>

            <div class="mt-3 text-center">
                <button type="button"
                        class="btn btn-link btn-sm text-decoration-none"
                        data-bs-toggle="modal"
                        data-bs-target="#forgotPasswordModal">Lupa Password?</button>
            </div>
        </div>
    </div>

    @include('auth.partials.forgot-password-modal')
@endsection
