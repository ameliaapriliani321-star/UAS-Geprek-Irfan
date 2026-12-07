@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-cream-200 bg-white shadow-xl shadow-ink-900/5 lg:min-h-[590px] lg:grid-cols-2">
    <section class="relative flex min-h-64 flex-col justify-between overflow-hidden bg-gradient-to-br from-cream-200 via-cream-100 to-accent-400 p-7 text-ink-900 sm:p-10 lg:p-12">
        <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full border-[34px] border-ink-900/10"></div>
        <div class="absolute -bottom-28 -left-20 h-72 w-72 rounded-full bg-white/40 blur-2xl"></div>
        <div class="relative">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-white/60 bg-white/70 shadow-lg" aria-hidden="true">
                <img src="{{ asset('favicon.ico') }}?v=2" alt="" class="h-10 w-10 object-contain">
            </div>
            <p class="mt-8 text-xs font-bold uppercase tracking-[.24em] text-ink-600">Geprek Irfan Sambalado · Sistem Outlet</p>
            <h1 class="mt-3 max-w-md text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Sajian hangat, operasional yang tertata.</h1>
            <p class="mt-4 max-w-md text-sm leading-7 text-ink-600 sm:text-base">Sistem pencatatan pesanan, stok, dan kas outlet.</p>
        </div>
        <div class="relative mt-10 hidden rounded-2xl border border-white/70 bg-white/70 p-4 backdrop-blur-sm sm:block">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent-400/30 text-xl" aria-hidden="true">✦</span>
                <div><p class="font-bold">Kerja lebih ringkas</p><p class="mt-0.5 text-xs text-ink-600">Pantau setiap catatan dengan mudah.</p></div>
            </div>
        </div>
    </section>
    <section class="flex items-center p-6 sm:p-10 lg:p-12">
        <div class="mx-auto w-full max-w-md">
            <p class="text-sm font-bold text-ink-600">Selamat datang kembali</p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Masuk ke akun Anda</h2>
            <p class="mt-2 text-sm leading-6 text-ink-600">Gunakan akun outlet untuk melanjutkan pekerjaan.</p>
            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-ink-900">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="app-input @error('email') border-danger-500 @enderror" placeholder="nama@geprek.test">
                    @error('email')<p class="mt-1.5 text-sm font-medium text-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-ink-900">Kata sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password" class="app-input pr-20 @error('password') border-danger-500 @enderror" placeholder="Masukkan kata sandi">
                        <button id="toggle-password" type="button" class="absolute inset-y-0 right-0 min-w-20 rounded-r-xl px-3 text-xs font-bold text-ink-600 hover:bg-cream-100 hover:text-ink-900" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
                    </div>
                    @error('password')<p class="mt-1.5 text-sm font-medium text-danger">{{ $message }}</p>@enderror
                </div>
                <label class="flex min-h-11 cursor-pointer items-center gap-2.5 text-sm text-ink-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-cream-200 text-ink-600 focus:ring-brand-300">
                    Ingat saya
                </label>
                <button class="app-button app-button-primary w-full" type="submit">Masuk <span aria-hidden="true">→</span></button>
            </form>
            <p class="mt-8 text-center text-xs text-ink-600">Geprek Irfan Sambalado · Sistem pencatatan outlet</p>
        </div>
    </section>
</div>
@endsection
@section('scripts')
<script>
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('toggle-password');
    if (passwordInput && togglePassword) {
        togglePassword.addEventListener('click', () => {
            const shouldShow = passwordInput.type === 'password';
            passwordInput.type = shouldShow ? 'text' : 'password';
            togglePassword.textContent = shouldShow ? 'Sembunyi' : 'Lihat';
            togglePassword.setAttribute('aria-label', shouldShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            togglePassword.setAttribute('aria-pressed', String(shouldShow));
        });
    }
</script>
@endsection
