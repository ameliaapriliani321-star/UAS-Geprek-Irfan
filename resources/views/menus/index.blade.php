@extends('layouts.app')
@section('title', 'Kelola Menu')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Pemilik · Pengaturan</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Kelola Menu</h1>
    <p class="mt-1 text-sm text-ink-600">Tambah menu baru atau perbarui informasi menu yang tersedia.</p>
</div>

<section class="app-card mb-6 p-5 sm:p-6">
    <div class="mb-5 flex items-center gap-3 border-b border-cream-100 pb-4">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 text-lg" aria-hidden="true">＋</span>
        <div><h2 class="font-extrabold text-ink-900">Tambah menu baru</h2><p class="text-xs text-ink-600">Isi nama, kategori, harga, dan foto menu.</p></div>
    </div>
    <form method="POST" action="{{ route('menus.store') }}" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)_minmax(150px,.8fr)_minmax(200px,1fr)_auto] lg:items-end">
        @csrf
        <div><label for="new-menu-name" class="mb-1.5 block text-xs font-bold text-ink-600">Nama</label><input id="new-menu-name" name="nama" required class="app-input" placeholder="Contoh: Ayam Geprek"></div>
        <div><label for="new-menu-category" class="mb-1.5 block text-xs font-bold text-ink-600">Kategori</label><input id="new-menu-category" name="kategori" value="Makanan" required class="app-input"></div>
        <div><label for="new-menu-price" class="mb-1.5 block text-xs font-bold text-ink-600">Harga (Rp)</label><input id="new-menu-price" type="number" name="harga" min="0" required class="app-input tabular-nums"></div>
        <div>
            <label for="new-menu-image" class="mb-1.5 block text-xs font-bold text-ink-600">Foto menu (opsional)</label>
            <input id="new-menu-image" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="app-input cursor-pointer text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-cream-100 file:px-2 file:py-1 file:font-bold file:text-ink-600">
        </div>
        <button class="app-button app-button-primary" type="submit"><span aria-hidden="true">＋</span> Tambah menu</button>
    </form>
</section>

<section class="app-card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-cream-100 px-5 py-4">
        <div><h2 class="font-extrabold text-ink-900">Daftar menu</h2><p class="mt-1 text-xs text-ink-600">Perbarui informasi menu lalu simpan per baris.</p></div>
        <span class="rounded-full bg-cream-100 px-3 py-1 text-xs font-bold text-ink-600">{{ $menus->count() }} menu</span>
    </div>
    @error('gambar')<p class="mx-5 mt-4 rounded-xl border border-danger-200 bg-danger-50 px-3 py-2 text-sm text-danger-800">{{ $message }}</p>@enderror
    <div class="overflow-x-auto">
        <table class="app-table w-full min-w-[1180px] text-sm">
            <thead class="text-left"><tr><th class="p-3.5">Foto</th><th class="p-3.5">Nama</th><th class="p-3.5">Kategori</th><th class="p-3.5">Harga</th><th class="p-3.5">Aktif</th><th class="p-3.5 text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse ($menus as $m)
                @php
                    $menuEmoji = match (strtolower($m->kategori)) {
                        'makanan' => '🍗',
                        'minuman' => '🥤',
                        default => '🍽️',
                    };
                @endphp
                <tr>
                    <td class="p-3">
                        @if ($m->gambar_url)
                            <img src="{{ $m->gambar_url }}" alt="Foto {{ $m->nama }}" loading="lazy" class="h-16 w-16 rounded-xl border border-cream-200 object-cover">
                        @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-gradient-to-br from-cream-100 to-accent-400/30 text-2xl" aria-label="Foto menu belum tersedia">{{ $menuEmoji }}</div>
                        @endif
                    </td>
                    <td class="p-3"><label class="sr-only" for="menu-name-{{ $m->id }}">Nama menu</label><input id="menu-name-{{ $m->id }}" form="menu-{{ $m->id }}" name="nama" value="{{ $m->nama }}" required class="app-input min-w-44"></td>
                    <td class="p-3"><label class="sr-only" for="menu-category-{{ $m->id }}">Kategori</label><input id="menu-category-{{ $m->id }}" form="menu-{{ $m->id }}" name="kategori" value="{{ $m->kategori }}" required class="app-input min-w-32"></td>
                    <td class="p-3"><label class="sr-only" for="menu-price-{{ $m->id }}">Harga (Rp)</label><input id="menu-price-{{ $m->id }}" form="menu-{{ $m->id }}" type="number" name="harga" value="{{ $m->harga }}" min="0" required class="app-input w-32 tabular-nums"></td>
                    <td class="p-3">
                        <label class="inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm font-semibold text-ink-900">
                            <input form="menu-{{ $m->id }}" type="checkbox" name="aktif" value="1" @checked($m->aktif) class="h-5 w-5 rounded border-cream-200 text-ink-600 focus:ring-brand-300">
                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $m->aktif ? 'bg-success-50 text-success-800' : 'bg-cream-100 text-ink-600' }}">{{ $m->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </td>
                    <td class="p-3">
                        <div class="flex min-w-56 flex-col items-end gap-2">
                            <label for="menu-image-{{ $m->id }}" class="sr-only">Foto menu baru</label>
                            <input id="menu-image-{{ $m->id }}" form="menu-{{ $m->id }}" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="app-input min-h-10 cursor-pointer px-2 py-1 text-xs file:mr-1 file:rounded-md file:border-0 file:bg-cream-100 file:px-2 file:py-1 file:font-bold file:text-ink-600">
                            <form id="menu-{{ $m->id }}" method="POST" action="{{ route('menus.update', $m) }}" enctype="multipart/form-data">@csrf @method('PUT')
                                <button class="app-button app-button-secondary min-h-10 px-3 text-sm text-ink-600" type="submit">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('menus.destroy', $m) }}" onsubmit="return confirm('Hapus menu {{ addslashes($m->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="app-button min-h-10 px-3 text-sm text-danger-700 hover:bg-danger-50" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-0">
                    <div class="px-6 py-12 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-2xl" aria-hidden="true">🍽️</div>
                        <p class="mt-4 font-bold text-ink-900">Belum ada menu.</p>
                        <p class="mt-1 text-sm text-ink-600">Gunakan formulir di atas untuk menambahkan menu.</p>
                    </div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
