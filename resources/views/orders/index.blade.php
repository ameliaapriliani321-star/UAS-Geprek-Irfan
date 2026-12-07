@extends('layouts.app')
@section('title', 'Pesanan')
@section('head')<meta http-equiv="refresh" content="60">@endsection
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Operasional</p>
        <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Daftar & Status Pesanan</h1>
        <p class="mt-1 text-sm text-ink-600">Pantau pesanan dan status persiapannya.</p>
    </div>
    <a href="{{ route('orders.create') }}" class="app-button app-button-primary"><span aria-hidden="true">＋</span> Catat Pesanan</a>
</div>

@include('orders._ringkasan')

<form method="GET" class="app-card mb-5 grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_220px_auto] sm:items-end">
    <div>
        <label for="nomor" class="mb-1.5 block text-xs font-bold text-ink-600">Nomor pesanan</label>
        <div class="relative">
            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.446 4.404l3.575 3.575a1 1 0 01-1.414 1.414l-3.575-3.575A7 7 0 012 9z" clip-rule="evenodd"/></svg>
            <input id="nomor" name="nomor" value="{{ request('nomor') }}" placeholder="Cari nomor pesanan" class="app-input pl-10">
        </div>
    </div>
    <div>
        <label for="status" class="mb-1.5 block text-xs font-bold text-ink-600">Status</label>
        <select id="status" name="status" class="app-input">
            <option value="">Semua status</option>
            <option value="belum_disiapkan" @selected(request('status') === 'belum_disiapkan')>Belum disiapkan</option>
            <option value="selesai_disiapkan" @selected(request('status') === 'selesai_disiapkan')>Selesai disiapkan</option>
        </select>
    </div>
    <button class="app-button app-button-secondary sm:px-6" type="submit">Cari pesanan</button>
</form>

<div class="app-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="app-table w-full min-w-[850px] text-sm">
            <thead class="text-left"><tr>
                <th class="p-4">No. Pesanan</th><th class="p-4">Jenis</th><th class="p-4">Pelanggan</th><th class="p-4">Status</th><th class="p-4">Pemeriksaan</th><th class="p-4">Dicatat</th><th class="p-4 text-right">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr>
                    <td class="whitespace-nowrap p-4 font-mono font-bold text-ink-900">{{ $o->nomor_pesanan }}</td>
                    <td class="p-4"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $o->jenis === 'online' ? 'bg-blue-100 text-blue-800' : 'bg-cream-100 text-ink-900' }}">{{ $o->jenis_label }}</span></td>
                    <td class="p-4">{{ $o->nama_pelanggan ?: '-' }}</td>
                    <td class="p-4"><span class="whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $o->isSelesai() ? 'bg-success-50 text-success-800' : 'bg-warning-50 text-ink-900' }}">{{ $o->status_label }}</span></td>
                    <td class="p-4">
                        @if ($o->kesesuaian === 'sesuai') <span class="rounded-full bg-success-50 px-2.5 py-1 text-xs font-bold text-success-800">Sesuai</span>
                        @elseif ($o->kesesuaian === 'tidak_sesuai') <span class="rounded-full bg-danger-50 px-2.5 py-1 text-xs font-bold text-danger-800">Tidak sesuai</span>
                        @else <span class="rounded-full bg-cream-100 px-2.5 py-1 text-xs font-semibold text-ink-600">Belum</span> @endif
                    </td>
                    <td class="whitespace-nowrap p-4 text-ink-600">{{ $o->created_at->format('d/m H:i') }}</td>
                    <td class="p-4 text-right"><a class="inline-flex min-h-10 items-center rounded-lg px-3 font-bold text-ink-600 hover:bg-cream-100" href="{{ route('orders.show', $o) }}">Detail <span class="ml-1" aria-hidden="true">→</span></a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-0">
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-2xl" aria-hidden="true">🍗</div>
                        <p class="mt-4 font-bold text-ink-900">Pesanan tidak ditemukan.</p>
                        <p class="mt-1 text-sm text-ink-600">Coba ubah pencarian atau catat pesanan baru.</p>
                        <a href="{{ route('orders.create') }}" class="app-button app-button-primary mt-5">＋ Catat Pesanan</a>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $orders->links() }}</div>
@endsection
