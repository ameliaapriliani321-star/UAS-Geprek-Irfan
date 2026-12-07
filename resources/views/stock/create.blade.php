@extends('layouts.app')
@section('title', 'Catat Stok Harian')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Persediaan</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Catat Stok Harian</h1>
    <p class="mt-1 text-sm text-ink-600">Masukkan jumlah setiap bahan untuk satu shift.</p>
</div>
<form method="POST" action="{{ route('stock.store') }}" class="space-y-5 pb-24 sm:pb-0" onsubmit="return confirm('Simpan catatan stok? Catatan tidak dapat diubah setelah disimpan.')">
    @csrf
    <section class="app-card p-5 sm:p-6">
        <div class="mb-5 flex items-center gap-3 border-b border-cream-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 font-bold text-ink-600">01</span>
            <div><h2 class="font-extrabold text-ink-900">Waktu pencatatan</h2><p class="text-xs text-ink-600">Pilih tanggal dan shift operasional</p></div>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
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
    </section>

    <section class="app-card overflow-hidden">
        <div class="border-b border-cream-100 p-5 sm:px-6">
            <h2 class="font-extrabold text-ink-900">Rincian stok bahan</h2>
            <p class="mt-1 text-xs text-ink-600">Isi stok awal, tambahan, terjual, dan sisa untuk tiap bahan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="app-table w-full min-w-[760px] text-sm">
                <thead class="text-left"><tr><th class="p-3">Bahan</th><th class="p-3">Stok awal</th><th class="p-3">Tambahan</th><th class="p-3">Terjual</th><th class="p-3">Sisa</th></tr></thead>
                <tbody>
                @foreach ($items as $n => $item)
                    <tr>
                        <td class="p-3 font-bold">{{ $item->nama }} <span class="font-normal text-ink-600">({{ $item->satuan }})</span>
                            <input type="hidden" name="items[{{ $n }}][stock_item_id]" value="{{ $item->id }}">
                        </td>
                        @foreach (['stok_awal', 'tambahan', 'terjual', 'sisa'] as $f)
                            <td class="p-3">
                                <input type="number" step="0.01" min="0" required name="items[{{ $n }}][{{ $f }}]" value="{{ old("items.$n.$f", 0) }}" class="app-input min-w-28 text-right tabular-nums">
                                @error("items.$n.$f")<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="sticky bottom-2 z-10 flex flex-col-reverse gap-2 rounded-2xl border border-cream-200 bg-white/95 p-3 shadow-lg backdrop-blur sm:static sm:flex-row sm:justify-end sm:border-0 sm:bg-transparent sm:p-0 sm:shadow-none">
        <a href="{{ route('stock.index') }}" class="app-button app-button-secondary">Batal</a>
        <button class="app-button app-button-primary" type="submit">Simpan</button>
    </div>
</form>
@endsection
