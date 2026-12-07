{{-- Ringkasan penjualan hari ini: otomatis dari pesanan yang dicatat. Variabel: $ringkasan --}}
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<section class="app-card mb-5 overflow-hidden" aria-label="Ringkasan penjualan hari ini">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-cream-100 bg-cream-100/60 px-4 py-3 sm:px-5">
        <div>
            <h2 class="font-extrabold text-ink-900">Pendapatan Hari Ini</h2>
            <p class="text-xs text-ink-600">{{ $ringkasan->tanggal->translatedFormat('l, d F Y') }} · dihitung otomatis dari pesanan yang dicatat</p>
        </div>
        <a href="{{ route('cash.create') }}" class="app-button app-button-secondary min-h-10 px-3 text-sm">Catat ke Kas →</a>
    </div>
    <div class="grid grid-cols-2 gap-px bg-cream-200 lg:grid-cols-4">
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-ink-600">Total pendapatan</p>
            <p class="mt-1 text-xl font-extrabold tabular-nums text-brand-600 sm:text-2xl">{{ $rp($ringkasan->total) }}</p>
        </div>
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-ink-600">Jumlah pesanan</p>
            <p class="mt-1 text-xl font-extrabold tabular-nums text-ink-900 sm:text-2xl">{{ $ringkasan->jml_pesanan }}</p>
            <p class="text-xs text-ink-600">{{ $ringkasan->jml_porsi }} item terjual</p>
        </div>
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-ink-600">Dine in</p>
            <p class="mt-1 text-lg font-extrabold tabular-nums text-ink-900 sm:text-xl">{{ $rp($ringkasan->total_dine_in) }}</p>
        </div>
        <div class="bg-white p-4 sm:p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-ink-600">Online</p>
            <p class="mt-1 text-lg font-extrabold tabular-nums text-ink-900 sm:text-xl">{{ $rp($ringkasan->total_online) }}</p>
        </div>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-sm sm:px-5">
        <span class="text-ink-600">Sudah dicatat sebagai kas masuk: <strong class="tabular-nums text-ink-900">{{ $rp($ringkasan->kas_masuk) }}</strong></span>
        @if ($ringkasan->belum_dicatat_kas > 0)
            <span class="rounded-full bg-warning-50 px-3 py-1 text-xs font-bold text-warning-800">Belum masuk kas: {{ $rp($ringkasan->belum_dicatat_kas) }}</span>
        @elseif ($ringkasan->total > 0)
            <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-bold text-success-800">✓ Seluruh penjualan sudah tercatat di kas</span>
        @endif
    </div>
</section>
