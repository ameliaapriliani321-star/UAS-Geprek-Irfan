@extends('layouts.app')
@section('title', 'Telusuri Selisih')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Pemilik · Audit</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Telusuri Selisih Stok dan Kas</h1>
    <p class="mt-1 text-sm text-ink-600">Tinjau rincian selisih untuk outlet dan periode terpilih.</p>
</div>
@include('reports._period')

<div class="mb-7 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $hari->sum('selisih') != 0 ? 'bg-danger-50' : 'bg-success-50' }} text-xl" aria-hidden="true">↔</span>
        <div><p class="text-xs font-bold text-ink-600">Selisih kas periode</p><p class="mt-1 text-xl font-extrabold text-ink-900">Rp {{ number_format($hari->sum('selisih'), 0, ',', '.') }}</p></div>
    </article>
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $stocks->where('selisih', '!=', 0)->count() > 0 ? 'bg-warning-50' : 'bg-success-50' }} text-xl" aria-hidden="true">⚠</span>
        <div><p class="text-xs font-bold text-ink-600">Catatan stok bermasalah</p><p class="mt-1 text-2xl font-extrabold text-ink-900">{{ number_format($stocks->where('selisih', '!=', 0)->count(), 0, ',', '.') }}</p></div>
    </article>
    <article class="app-card flex items-center gap-4 p-4 sm:p-5">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-xl" aria-hidden="true">📅</span>
        <div><p class="text-xs font-bold text-ink-600">Hari terpantau</p><p class="mt-1 text-2xl font-extrabold text-ink-900">{{ number_format($hari->count(), 0, ',', '.') }}</p></div>
    </article>
</div>

<section class="mb-7">
    <div class="mb-3">
        <h2 class="text-lg font-extrabold text-ink-900">Selisih kas per hari</h2>
        <p class="mt-1 text-xs text-ink-600">Perbandingan penjualan sistem dan pencatatan kas.</p>
    </div>
    <div class="app-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="app-table w-full min-w-[780px] text-sm">
                <thead class="text-left"><tr><th class="p-3.5">Tanggal</th><th class="p-3.5 text-right">Penjualan (sistem)</th><th class="p-3.5 text-right">Kas masuk dicatat</th><th class="p-3.5 text-right">Kas keluar</th><th class="p-3.5 text-right">Selisih</th></tr></thead>
                <tbody>
                @forelse ($hari as $h)
                    <tr class="{{ $h->selisih != 0 ? '!bg-danger-50' : '' }}">
                        <td class="whitespace-nowrap p-3.5">{{ \Carbon\Carbon::parse($h->tanggal)->format('d/m/Y') }}</td>
                        <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($h->penjualan, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($h->kas_masuk, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right tabular-nums">Rp {{ number_format($h->kas_keluar, 0, ',', '.') }}</td>
                        <td class="p-3.5 text-right font-extrabold tabular-nums {{ $h->selisih != 0 ? 'text-danger' : 'text-success-700' }}">Rp {{ number_format($h->selisih, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-sm text-ink-600">Tidak ada data pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="mb-7">
    <div class="mb-3">
        <h2 class="text-lg font-extrabold text-ink-900">Riwayat stok (selisih ≠ 0 ditandai merah)</h2>
        <p class="mt-1 text-xs text-ink-600">Rincian stok bahan yang dicatat untuk periode ini.</p>
    </div>
    <div class="app-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="app-table w-full min-w-[1080px] text-sm">
                <thead class="text-left"><tr>
                    <th class="p-3.5">Tanggal</th><th class="p-3.5">Shift</th><th class="p-3.5">Bahan</th>
                    <th class="p-3.5 text-right">Awal</th><th class="p-3.5 text-right">Tambahan</th><th class="p-3.5 text-right">Terjual</th><th class="p-3.5 text-right">Sisa</th><th class="p-3.5 text-right">Selisih</th>
                    <th class="p-3.5">Pencatat</th><th class="p-3.5">Waktu catat</th>
                </tr></thead>
                <tbody>
                @forelse ($stocks as $s)
                    <tr class="{{ $s->selisih != 0 ? '!bg-danger-50' : '' }}">
                        <td class="whitespace-nowrap p-3.5">{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td class="p-3.5">{{ \App\Models\DailyStock::SHIFTS[$s->shift] ?? $s->shift }}</td>
                        <td class="p-3.5 font-semibold">{{ $s->item->nama }} <span class="font-normal text-ink-600">({{ $s->item->satuan }})</span></td>
                        <td class="p-3.5 text-right tabular-nums">{{ $s->stok_awal + 0 }}</td>
                        <td class="p-3.5 text-right tabular-nums">{{ $s->tambahan + 0 }}</td>
                        <td class="p-3.5 text-right tabular-nums">{{ $s->terjual + 0 }}</td>
                        <td class="p-3.5 text-right tabular-nums">{{ $s->sisa + 0 }}</td>
                        <td class="p-3.5 text-right font-extrabold tabular-nums {{ $s->selisih != 0 ? 'text-danger' : 'text-success-700' }}">{{ $s->selisih + 0 }}</td>
                        <td class="p-3.5">{{ $s->user->name }}</td>
                        <td class="whitespace-nowrap p-3.5 text-ink-600">{{ $s->created_at->format('d/m H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="p-8 text-center text-sm text-ink-600">Tidak ada catatan stok pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<section>
    <div class="mb-3">
        <h2 class="text-lg font-extrabold text-ink-900">Riwayat kas</h2>
        <p class="mt-1 text-xs text-ink-600">Catatan transaksi kas pada outlet dan periode ini.</p>
    </div>
    <div class="app-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="app-table w-full min-w-[900px] text-sm">
                <thead class="text-left"><tr><th class="p-3.5">Tanggal</th><th class="p-3.5">Shift</th><th class="p-3.5">Jenis</th><th class="p-3.5 text-right">Jumlah</th><th class="p-3.5">Keterangan</th><th class="p-3.5">Pencatat</th><th class="p-3.5">Waktu catat</th></tr></thead>
                <tbody>
                @forelse ($entries as $e)
                    <tr>
                        <td class="whitespace-nowrap p-3.5">{{ $e->tanggal->format('d/m/Y') }}</td>
                        <td class="p-3.5">{{ \App\Models\DailyStock::SHIFTS[$e->shift] ?? $e->shift }}</td>
                        <td class="p-3.5"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $e->jenis === 'masuk' ? 'bg-success-50 text-success-800' : 'bg-danger-50 text-danger-800' }}">{{ ucfirst($e->jenis) }}</span></td>
                        <td class="whitespace-nowrap p-3.5 text-right font-semibold tabular-nums">Rp {{ number_format($e->jumlah, 0, ',', '.') }}</td>
                        <td class="p-3.5">{{ $e->keterangan }}</td>
                        <td class="p-3.5">{{ $e->user->name }}</td>
                        <td class="whitespace-nowrap p-3.5 text-ink-600">{{ $e->created_at->format('d/m H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-sm text-ink-600">Tidak ada catatan kas pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
