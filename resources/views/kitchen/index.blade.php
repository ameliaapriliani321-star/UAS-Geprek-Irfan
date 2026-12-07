@extends('layouts.app')
@section('title', 'Pesanan Dapur')
@section('head')<meta http-equiv="refresh" content="20">@endsection
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Layar dapur</p>
        <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Pesanan yang Harus Disiapkan</h1>
        <p class="mt-1 text-sm text-ink-600">Halaman diperbarui otomatis tiap 20 detik · urut dari yang paling lama</p>
    </div>
    <div class="inline-flex w-fit items-center gap-2 rounded-full border border-success-200 bg-success-50 px-3 py-2 text-xs font-bold text-success-800">
        <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-success-500 opacity-50"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-success-600"></span></span>
        Auto-refresh tiap 20 detik
    </div>
</div>

@forelse ($orders as $o)
    <article class="app-card mb-4 overflow-hidden border-l-4 border-l-accent-500">
        <div class="grid gap-5 p-5 sm:p-6 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-center">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="break-all font-mono text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">{{ $o->nomor_pesanan }}</h2>
                    <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $o->jenis === 'online' ? 'bg-blue-100 text-blue-800' : 'bg-cream-100 text-ink-900' }}">{{ $o->jenis_label }}</span>
                </div>
                <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-600">
                    <span class="font-bold text-ink-900">{{ $o->created_at->format('H:i') }}</span>
                    <span>{{ $o->created_at->diffForHumans() }}</span>
                </div>
                <ul class="mt-5 grid gap-2 sm:grid-cols-2">
                    @foreach ($o->items as $i)
                        <li class="flex min-h-12 items-center gap-3 rounded-xl bg-cream-100 px-3 py-2">
                            <span class="flex h-8 min-w-8 items-center justify-center rounded-lg bg-accent-400/30 px-2 text-sm font-extrabold text-ink-900">{{ $i->jumlah }}×</span>
                            <span class="text-base font-bold text-ink-900">{{ $i->menu->nama }}</span>
                        </li>
                    @endforeach
                </ul>
                @if ($o->catatan)
                    <div class="mt-4 rounded-xl border border-warning-300 bg-warning-50 px-4 py-3 text-sm text-ink-900">
                        <p class="text-xs font-extrabold uppercase tracking-wide text-ink-900">Catatan pelanggan</p>
                        <p class="mt-1 font-semibold leading-6">{{ $o->catatan }}</p>
                    </div>
                @endif
            </div>
            <form method="POST" action="{{ route('kitchen.complete', $o) }}" onsubmit="return confirm('Tandai pesanan {{ $o->nomor_pesanan }} selesai disiapkan?')">
                @csrf
                <button class="app-button min-h-14 w-full bg-success-50 px-6 text-base font-extrabold text-success-800 hover:bg-success-100 focus-visible:outline-success-400 lg:w-auto" type="submit">
                    <span aria-hidden="true">✓</span> Selesai disiapkan
                </button>
            </form>
        </div>
    </article>
@empty
    <div class="app-card px-6 py-16 text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-success-50 text-3xl" aria-hidden="true">🍽️</div>
        <h2 class="mt-4 text-lg font-extrabold text-ink-900">Dapur sudah menyusul!</h2>
        <p class="mt-1 text-sm text-ink-600">Tidak ada pesanan yang perlu disiapkan.</p>
    </div>
@endforelse
@endsection
