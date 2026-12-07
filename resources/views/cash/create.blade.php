@extends('layouts.app')
@section('title', 'Catat Kas')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Keuangan</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Catat Kas Outlet</h1>
    <p class="mt-1 text-sm text-ink-600">Masukkan transaksi kas untuk shift yang berjalan.</p>
</div>
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<section class="app-card mb-5 max-w-3xl border-accent-400 bg-warning-50/50 p-4 sm:p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-ink-600">Penjualan hari ini (otomatis dari pesanan)</p>
            <p class="mt-1 text-2xl font-extrabold tabular-nums text-brand-600">{{ $rp($ringkasan->total) }}</p>
            <p class="mt-1 text-xs text-ink-600">{{ $ringkasan->jml_pesanan }} pesanan · sudah dicatat kas masuk {{ $rp($ringkasan->kas_masuk) }}</p>
        </div>
        @if ($ringkasan->belum_dicatat_kas > 0)
            <button type="button" id="fill-sales" class="app-button app-button-primary" data-jumlah="{{ $ringkasan->belum_dicatat_kas }}">Isi otomatis {{ $rp($ringkasan->belum_dicatat_kas) }}</button>
        @else
            <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-bold text-success-800">✓ Sudah tercatat semua</span>
        @endif
    </div>
</section>
<form method="POST" action="{{ route('cash.store') }}" class="app-card max-w-3xl space-y-5 p-5 pb-24 sm:p-7 sm:pb-7" onsubmit="return confirm('Simpan catatan kas? Catatan tidak dapat diubah setelah disimpan.')">
    @csrf
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="tanggal" class="mb-1.5 block text-sm font-bold text-ink-900">Tanggal *</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="app-input">
            @error('tanggal')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="shift" class="mb-1.5 block text-sm font-bold text-ink-900">Shift *</label>
            <select id="shift" name="shift" required class="app-input">
                @foreach (\App\Models\DailyStock::SHIFTS as $k => $v)
                    <option value="{{ $k }}" @selected(old('shift') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            @error('shift')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label for="jenis" class="mb-1.5 block text-sm font-bold text-ink-900">Jenis kas *</label>
        <select id="jenis" name="jenis" required class="app-input">
            <option value="masuk" @selected(old('jenis') === 'masuk')>Kas masuk</option>
            <option value="keluar" @selected(old('jenis') === 'keluar')>Kas keluar</option>
        </select>
        @error('jenis')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="jumlah" class="mb-1.5 block text-sm font-bold text-ink-900">Jumlah (Rp) *</label>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-sm font-bold text-ink-600">Rp</span>
            <input id="jumlah" type="number" name="jumlah" min="1" step="1" value="{{ old('jumlah') }}" required class="app-input pl-11 tabular-nums">
        </div>
        @error('jumlah')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="keterangan" class="mb-1.5 block text-sm font-bold text-ink-900">Keterangan *</label>
        <input id="keterangan" name="keterangan" value="{{ old('keterangan') }}" required maxlength="255" class="app-input" placeholder="Contoh: Penjualan shift pagi / Beli es batu">
        @error('keterangan')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
    </div>
    <div class="sticky bottom-2 z-10 flex flex-col-reverse gap-2 rounded-2xl border border-cream-200 bg-white/95 p-3 shadow-lg backdrop-blur sm:static sm:flex-row sm:justify-end sm:border-0 sm:bg-transparent sm:p-0 sm:shadow-none">
        <a href="{{ route('cash.index') }}" class="app-button app-button-secondary">Batal</a>
        <button class="app-button app-button-primary" type="submit">Simpan</button>
    </div>
</form>
@endsection
@section('scripts')
<script>
    document.getElementById('fill-sales')?.addEventListener('click', (e) => {
        document.getElementById('jenis').value = 'masuk';
        document.getElementById('jumlah').value = e.currentTarget.dataset.jumlah;
        document.getElementById('keterangan').value = 'Penjualan harian ({{ $ringkasan->tanggal->format('d/m/Y') }})';
        document.getElementById('tanggal').value = '{{ $ringkasan->tanggal->toDateString() }}';
        document.getElementById('jumlah').focus();
    });
</script>
@endsection
