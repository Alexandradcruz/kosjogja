@extends('layouts.app')

@section('title', 'Login Admin — KosJogja')

@section('content')
<section class="auth-card">
    <div class="eyebrow">AREA PENGELOLA</div>
    <h1>Login admin</h1>
    <p class="muted">Masuk untuk mengelola informasi kos yang tampil di KosJogja.</p>

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <div class="field">
            <label for="email">Email admin</label>
            <input id="email" name="email" type="email" autocomplete="email"
                   value="{{ old('email') }}" required autofocus>
            @error('email')
                <p class="error-text" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password"
                   autocomplete="current-password" required>
            @error('password')
                <p class="error-text" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-block">Masuk ke dashboard →</button>
    </form>

    {{-- Hapus baris ini sebelum aplikasi dipublikasikan --}}
    <p class="muted login-demo-note">Akun demo lokal: admin@kosjogja.test · jogja12345</p>
</section>
@endsection
