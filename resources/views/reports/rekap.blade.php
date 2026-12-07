@extends('layouts.app')
@section('title', 'Rekap Outlet')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Pemilik · Ringkasan</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Rekap Penjualan, Stok, dan Kas per Outlet</h1>
    <p class="mt-1 text-sm text-ink-600">Ringkasan periode {{ $from->format('d M Y') }} – {{ $to->format('d M Y') }}.</p>
</div>
@include('reports._period')

<div class="mb-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cream-100 text-xl" aria-hidden="true">🧾</span>
        <div><p class="text-xs font-bold text-ink-600">Total pesanan</p><p class="mt-1 text-2xl font-extrabold text-ink-900">{{ number_format($rows->sum('jml_pesanan'), 0, ',', '.') }}</p></div>
    </article>
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-success-50 text-xl" aria-hidden="true">↗</span>
        <div><p class="text-xs font-bold text-ink-600">Total penjualan</p><p class="mt-1 text-xl font-extrabold text-ink-900">Rp {{ number_format($rows->sum('penjualan'), 0, ',', '.') }}</p></div>
    </article>
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $rows->sum('selisih_kas') != 0 ? 'bg-danger-50' : 'bg-success-50' }} text-xl" aria-hidden="true">↔</span>
        <div><p class="text-xs font-bold text-ink-600">Selisih kas</p><p class="mt-1 text-xl font-extrabold text-ink-900">Rp {{ number_format($rows->sum('selisih_kas'), 0, ',', '.') }}</p></div>
    </article>
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $rows->sum('jml_selisih_stok') > 0 ? 'bg-warning-50' : 'bg-success-50' }} text-xl" aria-hidden="true">⚠</span>
        <div><p class="text-xs font-bold text-ink-600">Stok bermasalah</p><p class="mt-1 text-2xl font-extrabold text-ink-900">{{ number_format($rows->sum('jml_selisih_stok'), 0, ',', '.') }} <span class="text-sm font-semibold text-ink-600">catatan</span></p></div>
    </article>
</div>

<div class="app-card overflow-hidden">
    <div class="border-b border-cream-100 px-5 py-4">
        <h2 class="font-extrabold text-ink-900">Ringkasan per outlet</h2>
        <p class="mt-1 text-xs text-ink-600">Perbandingan penjualan, arus kas, dan catatan stok.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="app-table w-full min-w-[1150px] text-sm">
            <thead class="text-left"><tr>
                <th class="p-3.5">Outlet</th><th class="p-3.5 text-right">Pesanan</th><th class="p-3.5 text-right">Penjualan</th><th class="p-3.5 text-right">dari Online</th>
                <th class="p-3.5 text-right">Kas masuk</th><th class="p-3.5 text-right">Kas keluar</th><th class="p-3.5 text-right">Selisih kas</th><th class="p-3.5 text-right">Stok bermasalah</th><th class="p-3.5 text-right">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td class="p-3.5 font-bold">{{ $r->outlet->nama }}</td>
                    <td class="p-3.5 text-right tabular-nums">{{ number_format($r->jml_pesanan, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right font-semibold tabular-nums">Rp {{ number_format($r->penjualan, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($r->penjualan_online, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($r->kas_masuk, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($r->kas_keluar, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right font-bold tabular-nums {{ $r->selisih_kas != 0 ? 'text-danger' : 'text-success-700' }}">Rp {{ number_format($r->selisih_kas, 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $r->jml_selisih_stok > 0 ? 'bg-danger-50 text-danger-800' : 'bg-success-50 text-success-800' }}">{{ $r->jml_selisih_stok }} / {{ $r->jml_catatan_stok }}</span></td>
                    <td class="p-3.5 text-right"><a class="inline-flex min-h-10 items-center rounded-lg px-3 font-bold text-ink-600 hover:bg-cream-100" href="{{ route('reports.selisih', ['outlet_id' => $r->outlet->id, 'dari' => $from->toDateString(), 'sampai' => $to->toDateString()]) }}">Telusuri <span class="ml-1" aria-hidden="true">→</span></a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="p-10 text-center text-sm text-ink-600">Belum ada data outlet untuk ditampilkan.</td></tr>
            @endforelse
            @if ($rows->isNotEmpty())
                <tr class="border-t bg-cream-100/80 font-extrabold text-ink-900">
                    <td class="p-3.5">Total semua outlet</td>
                    <td class="p-3.5 text-right tabular-nums">{{ number_format($rows->sum('jml_pesanan'), 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($rows->sum('penjualan'), 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($rows->sum('penjualan_online'), 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($rows->sum('kas_masuk'), 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($rows->sum('kas_keluar'), 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($rows->sum('selisih_kas'), 0, ',', '.') }}</td>
                    <td class="p-3.5 text-right">{{ $rows->sum('jml_selisih_stok') }} / {{ $rows->sum('jml_catatan_stok') }}</td>
                    <td></td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
<p class="mt-3 text-xs leading-5 text-ink-600">Selisih kas = penjualan pada sistem − kas masuk yang dicatat kasir. "Stok bermasalah" = jumlah catatan stok yang selisihnya ≠ 0 / total catatan.</p>
@endsection
