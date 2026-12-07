@extends('layouts.app')
@section('title', 'Stok Harian')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Persediaan</p>
        <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Riwayat Stok Harian</h1>
        <p class="mt-1 text-sm text-ink-600">Catatan persediaan berdasarkan tanggal dan shift.</p>
    </div>
    <a href="{{ route('stock.create') }}" class="app-button app-button-primary"><span aria-hidden="true">＋</span> Catat Stok</a>
</div>
<div class="app-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="app-table w-full min-w-[980px] text-sm">
            <thead class="text-left"><tr>
                <th class="p-3.5">Tanggal</th><th class="p-3.5">Shift</th><th class="p-3.5">Bahan</th>
                <th class="p-3.5 text-right">Awal</th><th class="p-3.5 text-right">Tambahan</th><th class="p-3.5 text-right">Terjual</th><th class="p-3.5 text-right">Sisa</th>
                <th class="p-3.5 text-right">Selisih</th><th class="p-3.5">Pencatat</th>
            </tr></thead>
            <tbody>
            @forelse ($stocks as $s)
                <tr class="{{ $s->selisih != 0 ? '!bg-danger-50' : '' }}">
                    <td class="whitespace-nowrap p-3.5">{{ $s->tanggal->format('d/m/Y') }}</td>
                    <td class="p-3.5"><span class="rounded-full bg-cream-100 px-2.5 py-1 text-xs font-semibold text-ink-900">{{ \App\Models\DailyStock::SHIFTS[$s->shift] ?? $s->shift }}</span></td>
                    <td class="p-3.5 font-semibold">{{ $s->item->nama }} <span class="font-normal text-ink-600">({{ $s->item->satuan }})</span></td>
                    <td class="p-3.5 text-right tabular-nums">{{ $s->stok_awal + 0 }}</td>
                    <td class="p-3.5 text-right tabular-nums">{{ $s->tambahan + 0 }}</td>
                    <td class="p-3.5 text-right tabular-nums">{{ $s->terjual + 0 }}</td>
                    <td class="p-3.5 text-right tabular-nums">{{ $s->sisa + 0 }}</td>
                    <td class="p-3.5 text-right font-bold tabular-nums {{ $s->selisih != 0 ? 'text-danger' : 'text-success-700' }}">{{ $s->selisih + 0 }}</td>
                    <td class="p-3.5">{{ $s->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="p-0">
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-2xl" aria-hidden="true">📦</div>
                        <p class="mt-4 font-bold text-ink-900">Belum ada catatan stok.</p>
                        <p class="mt-1 text-sm text-ink-600">Catat stok harian agar persediaan mudah dipantau.</p>
                        <a href="{{ route('stock.create') }}" class="app-button app-button-primary mt-5">＋ Catat Stok</a>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="mt-3 text-xs leading-5 text-ink-600">Selisih = (stok awal + tambahan) − terjual − sisa. Nilai selain 0 ditandai merah.</p>
<div class="mt-5">{{ $stocks->links() }}</div>
@endsection
