@extends('layouts.app')
@section('title', 'Pesanan ' . $order->nomor_pesanan)
@section('content')
<a href="{{ route('orders.index') }}" class="mb-5 inline-flex min-h-10 items-center gap-2 rounded-lg pr-3 text-sm font-bold text-ink-600 hover:text-ink-900"><span aria-hidden="true">←</span> Kembali ke daftar</a>
<div class="grid gap-5 lg:grid-cols-3">
    <section class="app-card p-5 sm:p-7 lg:col-span-2">
        <div class="flex flex-col gap-4 border-b border-cream-100 pb-5 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.18em] text-ink-600">Detail pesanan</p>
                <h1 class="mt-2 break-all font-mono text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">{{ $order->nomor_pesanan }}</h1>
                <p class="mt-2 text-sm text-ink-600">{{ $order->jenis_label }} · dicatat {{ $order->created_at->format('d/m/Y H:i') }} oleh {{ $order->pencatat->name }}</p>
                @if ($order->nama_pelanggan)<p class="mt-1 text-sm font-semibold text-ink-900">Pelanggan: {{ $order->nama_pelanggan }}</p>@endif
            </div>
            <span class="w-fit rounded-full px-3 py-1.5 text-xs font-bold {{ $order->isSelesai() ? 'bg-success-50 text-success-800' : 'bg-warning-50 text-ink-900' }}">{{ $order->status_label }}</span>
        </div>
        @if ($order->status_diperbarui_at)
            <p class="mt-3 text-xs text-ink-600">Status diperbarui {{ $order->status_diperbarui_at->format('d/m/Y H:i') }}</p>
        @endif

        <div class="mt-5 overflow-hidden rounded-xl border border-cream-100">
            <div class="overflow-x-auto">
                <table class="app-table w-full min-w-[440px] text-sm">
                    <thead class="text-left"><tr><th class="p-3">Menu</th><th class="p-3 text-center">Jumlah</th><th class="p-3 text-right">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($order->items as $i)
                        <tr><td class="p-3 font-semibold text-ink-900">{{ $i->menu->nama }}</td><td class="p-3 text-center">{{ $i->jumlah }}</td><td class="whitespace-nowrap p-3 text-right">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>
                    @endforeach
                    <tr class="bg-cream-100 font-extrabold text-ink-900"><td class="p-4" colspan="2">Total</td><td class="whitespace-nowrap p-4 text-right text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        @if ($order->catatan)
            <div class="mt-5 rounded-xl border border-warning-200 bg-warning-50 p-4">
                <p class="text-xs font-extrabold uppercase tracking-wide text-ink-900">Catatan khusus</p>
                <p class="mt-1 text-sm leading-6 text-ink-900">{{ $order->catatan }}</p>
            </div>
        @endif
    </section>

    <aside class="app-card h-fit p-5 sm:p-6">
        <div class="flex items-center gap-3 border-b border-cream-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 text-lg" aria-hidden="true">✓</span>
            <div><h2 class="font-extrabold text-ink-900">Periksa Kesesuaian</h2><p class="text-xs text-ink-600">Validasi sebelum disajikan/dikirim</p></div>
        </div>
        @if ($order->kesesuaian)
            <div class="my-4 rounded-xl {{ $order->kesesuaian === 'sesuai' ? 'bg-success-50' : 'bg-danger-50' }} p-3">
                <p class="text-xs font-semibold text-ink-600">Hasil terakhir</p>
                <p class="mt-1 font-extrabold {{ $order->kesesuaian === 'sesuai' ? 'text-success-800' : 'text-danger-800' }}">{{ $order->kesesuaian === 'sesuai' ? 'Sesuai' : 'Tidak sesuai' }}</p>
                <p class="mt-1 text-xs text-ink-600">oleh {{ $order->pemeriksa?->name }}, {{ $order->diperiksa_at?->format('d/m H:i') }}</p>
                @if ($order->catatan_pemeriksaan)<p class="mt-2 text-sm text-ink-900">Catatan: {{ $order->catatan_pemeriksaan }}</p>@endif
            </div>
        @endif

        @if (! $order->isSelesai())
            <p class="mt-4 rounded-xl bg-warning-50 p-3 text-sm leading-6 text-ink-900">Pesanan belum selesai disiapkan, belum dapat diperiksa.</p>
        @elseif ($order->kesesuaian !== 'sesuai')
            <p class="mb-4 mt-4 text-sm leading-6 text-ink-600">Bandingkan daftar menu di samping dengan pesanan yang disiapkan sebelum disajikan/dikirim.</p>
            <form method="POST" action="{{ route('orders.check', $order) }}" class="space-y-3">
                @csrf
                <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border border-success-200 bg-success-50 px-3 text-sm font-bold text-success-900 transition hover:border-success-400">
                    <input type="radio" name="kesesuaian" value="sesuai" required class="h-4 w-4 accent-success-700"> Sesuai
                </label>
                <label class="flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border border-danger-200 bg-danger-50 px-3 text-sm font-bold text-danger-900 transition hover:border-danger-400">
                    <input type="radio" name="kesesuaian" value="tidak_sesuai" class="h-4 w-4 accent-danger"> Tidak sesuai
                </label>
                <div>
                    <label for="catatan_pemeriksaan" class="mb-1.5 block text-xs font-bold text-ink-600">Catatan pemeriksaan</label>
                    <textarea id="catatan_pemeriksaan" name="catatan_pemeriksaan" rows="3" placeholder="Catatan (wajib jika tidak sesuai)" class="app-input">{{ old('catatan_pemeriksaan') }}</textarea>
                    @error('catatan_pemeriksaan')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <button class="app-button app-button-primary w-full" type="submit">Simpan Pemeriksaan</button>
            </form>
        @endif
    </aside>
</div>
@endsection
