@extends('layouts.app')
@section('title', 'Kas Outlet')
@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Keuangan</p>
        <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Riwayat Kas Outlet</h1>
        <p class="mt-1 text-sm text-ink-600">Catatan kas masuk dan keluar outlet.</p>
    </div>
    <a href="{{ route('cash.create') }}" class="app-button app-button-primary"><span aria-hidden="true">＋</span> Catat Kas</a>
</div>
@include('orders._ringkasan')
<div class="app-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="app-table w-full min-w-[780px] text-sm">
            <thead class="text-left"><tr><th class="p-3.5">Tanggal</th><th class="p-3.5">Shift</th><th class="p-3.5">Jenis</th><th class="p-3.5 text-right">Jumlah</th><th class="p-3.5">Keterangan</th><th class="p-3.5">Pencatat</th></tr></thead>
            <tbody>
            @forelse ($entries as $e)
                <tr>
                    <td class="whitespace-nowrap p-3.5">{{ $e->tanggal->format('d/m/Y') }}</td>
                    <td class="p-3.5"><span class="rounded-full bg-cream-100 px-2.5 py-1 text-xs font-semibold text-ink-900">{{ \App\Models\DailyStock::SHIFTS[$e->shift] ?? $e->shift }}</span></td>
                    <td class="p-3.5"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $e->jenis === 'masuk' ? 'bg-success-50 text-success-800' : 'bg-danger-50 text-danger-800' }}">{{ ucfirst($e->jenis) }}</span></td>
                    <td class="whitespace-nowrap p-3.5 text-right font-bold tabular-nums">Rp {{ number_format($e->jumlah, 0, ',', '.') }}</td>
                    <td class="p-3.5">{{ $e->keterangan }}</td>
                    <td class="p-3.5">{{ $e->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-0">
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-success-50 text-2xl" aria-hidden="true">💵</div>
                        <p class="mt-4 font-bold text-ink-900">Belum ada catatan kas.</p>
                        <p class="mt-1 text-sm text-ink-600">Mulai catat transaksi kas outlet.</p>
                        <a href="{{ route('cash.create') }}" class="app-button app-button-primary mt-5">＋ Catat Kas</a>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-5">{{ $entries->links() }}</div>
@endsection
