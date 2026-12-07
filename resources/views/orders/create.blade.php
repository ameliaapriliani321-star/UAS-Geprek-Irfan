@extends('layouts.app')
@section('title', 'Catat Pesanan')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Pesanan baru</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Catat Pesanan</h1>
    <p class="mt-1 text-sm text-ink-600">Ketuk menu untuk menambahkannya ke pesanan.</p>
</div>

@include('orders._ringkasan')

@php $initialJenis = old('jenis', array_key_first(\App\Models\Order::JENIS)); @endphp
@php $menuData = $menus->map(fn ($m) => ['id' => $m->id, 'nama' => $m->nama, 'kategori' => $m->kategori, 'harga' => $m->harga, 'foto' => $m->gambar_url])->values(); @endphp
<form method="POST" action="{{ route('orders.store') }}" class="pb-28 md:pb-0" id="order-form">
    @csrf
    <div class="grid items-start gap-5 md:grid-cols-[minmax(0,1.55fr)_minmax(300px,.85fr)]">
        <div class="space-y-5">
            <section class="app-card p-4 sm:p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-extrabold text-ink-900">Pilih menu</h2>
                        <p class="mt-1 text-xs text-ink-600">Ketuk kartu untuk menambah 1 item ke keranjang.</p>
                    </div>
                    <span id="menu-count" class="rounded-full bg-cream-100 px-3 py-1 text-xs font-bold text-ink-600"></span>
                </div>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.446 4.404l3.575 3.575a1 1 0 01-1.414 1.414l-3.575-3.575A7 7 0 012 9z" clip-rule="evenodd"/></svg>
                    <input id="menu-search" type="search" class="app-input pl-10" placeholder="Cari nama atau kategori menu" aria-label="Cari menu">
                </div>
                <div id="category-chips" class="-mx-1 mt-3 flex gap-2 overflow-x-auto px-1 pb-2">
                    <button type="button" class="category-chip app-button min-h-11 shrink-0 rounded-full bg-accent-400 px-4 py-2 text-sm text-ink-900" data-category="*" aria-pressed="true">Semua</button>
                    @foreach ($menus->pluck('kategori')->filter()->unique() as $category)
                        <button type="button" class="category-chip app-button app-button-secondary min-h-11 shrink-0 rounded-full px-4 py-2 text-sm" data-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
                <div id="menu-grid" class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4"></div>
                <div id="menu-empty" class="hidden rounded-2xl border border-dashed border-cream-200 bg-cream-100 px-5 py-10 text-center">
                    <span class="text-3xl" aria-hidden="true">🍽️</span>
                    <p class="mt-2 font-bold text-ink-900">Menu tidak ditemukan.</p>
                    <p class="mt-1 text-sm text-ink-600">Coba kata kunci atau kategori lain.</p>
                </div>
                @error('items')<p class="mt-3 rounded-xl border border-danger-200 bg-danger-50 px-3 py-2 text-sm text-danger-800">{{ $message }}</p>@enderror
            </section>

            <section class="app-card p-4 sm:p-5">
                <div class="mb-3">
                    <h2 class="font-extrabold text-ink-900">Jenis pesanan *</h2>
                    @error('jenis')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (\App\Models\Order::JENIS as $jenisValue => $jenisLabel)
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis" value="{{ $jenisValue }}" required @checked($initialJenis === $jenisValue) class="peer sr-only">
                            <span class="flex min-h-12 items-center justify-center gap-2 rounded-xl border border-cream-200 bg-white px-3 text-sm font-bold text-ink-600 transition hover:border-accent-500 peer-checked:border-accent-500 peer-checked:bg-accent-400 peer-checked:text-ink-900 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-300">
                                <span aria-hidden="true">{{ $jenisValue === 'dine_in' ? '🍽️' : '🛵' }}</span>
                                {{ $jenisValue === 'dine_in' ? 'Dine in' : 'Online' }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            <details class="app-card group p-4 sm:p-5" @if (old('nama_pelanggan') || old('catatan') || $errors->has('nama_pelanggan') || $errors->has('catatan')) open @endif>
                <summary class="flex min-h-10 cursor-pointer list-none items-center justify-between gap-3 font-extrabold text-ink-900">
                    <span>Tambah detail (opsional)</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-cream-100 text-ink-600 transition group-open:rotate-180" aria-hidden="true">⌄</span>
                </summary>
                <div class="mt-4 space-y-4 border-t border-cream-100 pt-4">
                    <div>
                        <label for="nama_pelanggan" class="mb-1.5 block text-sm font-bold text-ink-900">Nama pelanggan (opsional)</label>
                        <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="app-input @error('nama_pelanggan') border-danger-500 @enderror">
                        @error('nama_pelanggan')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="catatan" class="mb-1.5 block text-sm font-bold text-ink-900">Catatan khusus pelanggan</label>
                        <textarea id="catatan" name="catatan" rows="3" class="app-input min-h-24" placeholder="Contoh: sambal dipisah, tanpa lalapan">{{ old('catatan') }}</textarea>
                        @error('catatan')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
                    </div>
                </div>
            </details>
        </div>

        <aside id="cart-panel" class="fixed inset-x-0 bottom-0 z-40 max-h-[85vh] translate-y-full rounded-t-3xl border border-cream-200 bg-white p-4 shadow-2xl transition-transform duration-300 md:sticky md:top-24 md:inset-auto md:z-auto md:max-h-none md:translate-y-0 md:rounded-2xl md:p-5">
            <div class="mb-3 flex items-center justify-between md:hidden">
                <div class="mx-auto h-1.5 w-12 rounded-full bg-cream-200" aria-hidden="true"></div>
                <button id="close-cart" type="button" class="absolute right-4 top-3 flex h-11 w-11 items-center justify-center rounded-full bg-cream-100 text-ink-600" aria-label="Tutup keranjang">×</button>
            </div>
            <div class="mb-4 flex items-center justify-between border-b border-cream-100 pb-4">
                <div>
                    <h2 class="font-extrabold text-ink-900">Keranjang pesanan</h2>
                    <p id="cart-count-label" class="mt-1 text-xs text-ink-600">0 item</p>
                </div>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cream-100 text-lg" aria-hidden="true">🧾</span>
            </div>
            <div id="cart-items" class="max-h-[36vh] space-y-3 overflow-y-auto md:max-h-[45vh]"></div>
            <div id="cart-empty" class="rounded-xl bg-cream-100 px-4 py-5 text-center text-sm text-ink-600">Belum ada menu dipilih.</div>
            <div id="cart-hidden-fields" class="hidden"></div>
            <div class="mt-4 border-t border-cream-100 pt-4">
                <div class="flex items-center justify-between">
                    <span class="font-semibold text-ink-600">Total</span>
                    <span id="cart-total" class="text-xl font-extrabold text-ink-900">Rp 0</span>
                </div>
                <div class="mt-4 grid gap-2">
                    <button id="submit-order" type="submit" class="app-button app-button-primary w-full" onclick="return confirm('Simpan pesanan ini?')" disabled>Simpan Pesanan</button>
                    <a href="{{ route('orders.index') }}" class="app-button app-button-secondary w-full">Batal</a>
                </div>
            </div>
        </aside>
    </div>
</form>

<section class="app-card mt-6 overflow-hidden" aria-label="Catatan pesanan hari ini">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-cream-100 px-4 py-3 sm:px-5">
        <div>
            <h2 class="font-extrabold text-ink-900">Catatan Pesanan Hari Ini</h2>
            <p class="text-xs text-ink-600">{{ $pesananHariIni->count() }} pesanan · pesanan baru otomatis masuk ke daftar ini dan ke total pendapatan</p>
        </div>
        <a href="{{ route('orders.index') }}" class="text-sm font-bold text-brand-600 hover:underline">Semua pesanan →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="app-table w-full min-w-[640px] text-sm">
            <thead class="text-left"><tr>
                <th class="p-3.5">Jam</th><th class="p-3.5">No. Pesanan</th><th class="p-3.5">Jenis</th><th class="p-3.5">Item</th><th class="p-3.5 text-right">Total</th><th class="p-3.5">Status</th>
            </tr></thead>
            <tbody>
            @forelse ($pesananHariIni as $po)
                <tr>
                    <td class="whitespace-nowrap p-3.5 text-ink-600">{{ $po->created_at->format('H:i') }}</td>
                    <td class="whitespace-nowrap p-3.5 font-mono font-bold"><a class="hover:underline" href="{{ route('orders.show', $po) }}">{{ $po->nomor_pesanan }}</a></td>
                    <td class="p-3.5"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $po->jenis === 'online' ? 'bg-blue-100 text-blue-800' : 'bg-cream-100 text-ink-900' }}">{{ $po->jenis === 'online' ? 'Online' : 'Dine in' }}</span></td>
                    <td class="p-3.5 text-ink-600">{{ $po->items->sum('jumlah') }} item</td>
                    <td class="whitespace-nowrap p-3.5 text-right font-bold tabular-nums">Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                    <td class="p-3.5"><span class="whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-bold {{ $po->isSelesai() ? 'bg-success-50 text-success-800' : 'bg-warning-50 text-ink-900' }}">{{ $po->status_label }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-sm text-ink-600">Belum ada pesanan hari ini.</td></tr>
            @endforelse
            </tbody>
            @if ($pesananHariIni->count())
            <tfoot>
                <tr class="border-t-2 border-cream-200 bg-cream-100/60 font-extrabold">
                    <td class="p-3.5" colspan="4">Total pendapatan hari ini</td>
                    <td class="whitespace-nowrap p-3.5 text-right tabular-nums text-brand-600">Rp {{ number_format($ringkasan->total, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if ($ringkasan->menu->count())
    <div class="border-t border-cream-100 px-4 py-4 sm:px-5">
        <h3 class="mb-2 text-xs font-bold uppercase tracking-wider text-ink-600">Rekap menu terjual hari ini</h3>
        <div class="flex flex-wrap gap-2">
            @foreach ($ringkasan->menu as $m)
                <span class="rounded-full bg-cream-100 px-3 py-1.5 text-xs font-semibold text-ink-900">{{ $m->nama }} × <strong>{{ $m->qty }}</strong></span>
            @endforeach
        </div>
    </div>
    @endif
</section>

<div id="mobile-cart-overlay" class="fixed inset-0 z-30 hidden bg-ink-900/40 md:hidden"></div>
<button id="mobile-cart-toggle" type="button" class="app-button app-button-primary fixed bottom-3 left-3 right-3 z-30 flex min-h-14 justify-between px-5 shadow-xl md:hidden" aria-expanded="false" aria-controls="cart-panel">
    <span id="mobile-cart-count">0 item</span>
    <span id="mobile-cart-total">Rp 0</span>
</button>

<script>
    const menuData = @json($menuData);
    const oldItems = @json(old('items', []));
    const moneyFormat = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    const formatRupiah = (amount) => `Rp ${moneyFormat.format(amount)}`;
    const cart = new Map();
    const menuGrid = document.getElementById('menu-grid');
    const cartItems = document.getElementById('cart-items');
    const hiddenFields = document.getElementById('cart-hidden-fields');
    const cartEmpty = document.getElementById('cart-empty');
    const searchInput = document.getElementById('menu-search');
    const categoryChips = Array.from(document.querySelectorAll('.category-chip'));
    let activeCategory = '*';

    oldItems.forEach((item) => {
        const menu = menuData.find((candidate) => String(candidate.id) === String(item.menu_id));
        if (!menu) return;
        const previousQuantity = cart.get(String(menu.id))?.jumlah || 0;
        const jumlah = Math.min(99, previousQuantity + Number(item.jumlah || 0));
        if (jumlah > 0) cart.set(String(menu.id), { menu, jumlah });
    });

    function menuEmoji(category) {
        const normalizedCategory = String(category || '').toLocaleLowerCase('id-ID');
        if (normalizedCategory === 'makanan') return '🍗';
        if (normalizedCategory === 'minuman') return '🥤';
        return '🍽️';
    }

    function renderMenuCards() {
        const query = searchInput.value.trim().toLocaleLowerCase('id-ID');
        let visibleCount = 0;
        menuGrid.replaceChildren();

        menuData.forEach((menu) => {
            const matchesCategory = activeCategory === '*' || menu.kategori === activeCategory;
            const matchesSearch = `${menu.nama} ${menu.kategori}`.toLocaleLowerCase('id-ID').includes(query);
            if (!matchesCategory || !matchesSearch) return;

            visibleCount += 1;
            const selected = cart.get(String(menu.id));
            const card = document.createElement('button');
            card.type = 'button';
            card.className = `group relative min-w-0 overflow-hidden rounded-2xl border bg-white text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-300 ${selected ? 'border-accent-500 ring-2 ring-accent-400/30' : 'border-cream-200'}`;
            card.setAttribute('aria-pressed', selected ? 'true' : 'false');
            card.setAttribute('aria-label', `Tambah ${menu.nama}, ${formatRupiah(menu.harga)}`);

            const imageFrame = document.createElement('span');
            imageFrame.className = 'relative block aspect-square overflow-hidden bg-gradient-to-br from-cream-100 to-accent-400/30';
            if (menu.foto) {
                const image = document.createElement('img');
                image.src = menu.foto;
                image.alt = '';
                image.loading = 'lazy';
                image.className = 'h-full w-full object-cover transition duration-300 group-hover:scale-105';
                imageFrame.appendChild(image);
            } else {
                const fallback = document.createElement('span');
                fallback.className = 'flex h-full w-full items-center justify-center text-5xl';
                fallback.textContent = menuEmoji(menu.kategori);
                imageFrame.appendChild(fallback);
            }
            if (selected) {
                const quantityBadge = document.createElement('span');
                quantityBadge.className = 'absolute right-2 top-2 flex h-8 min-w-8 items-center justify-center rounded-full bg-accent-500 px-2 text-sm font-extrabold text-ink-900 shadow';
                quantityBadge.textContent = String(selected.jumlah);
                imageFrame.appendChild(quantityBadge);
            }

            const details = document.createElement('span');
            details.className = 'block p-3';
            const category = document.createElement('span');
            category.className = 'block truncate text-[10px] font-bold uppercase tracking-wider text-ink-600';
            category.textContent = menu.kategori;
            const name = document.createElement('span');
            name.className = 'mt-1 block min-h-10 text-sm font-extrabold leading-5 text-ink-900';
            name.textContent = menu.nama;
            const price = document.createElement('span');
            price.className = 'mt-2 block text-sm font-extrabold text-ink-900';
            price.textContent = formatRupiah(menu.harga);
            details.append(category, name, price);
            card.append(imageFrame, details);
            card.addEventListener('click', () => changeQuantity(menu.id, 1));
            menuGrid.appendChild(card);
        });

        document.getElementById('menu-empty').classList.toggle('hidden', visibleCount > 0);
    }

    function addHiddenField(name, value) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        hiddenFields.appendChild(input);
    }

    function renderCart() {
        cartItems.replaceChildren();
        hiddenFields.replaceChildren();
        let total = 0;
        let itemCount = 0;
        let index = 0;

        cart.forEach(({ menu, jumlah }) => {
            const subtotal = Number(menu.harga) * jumlah;
            total += subtotal;
            itemCount += jumlah;

            const row = document.createElement('div');
            row.className = 'rounded-xl border border-cream-100 bg-cream-100/70 p-3';
            const heading = document.createElement('div');
            heading.className = 'flex items-start justify-between gap-2';
            const name = document.createElement('p');
            name.className = 'min-w-0 text-sm font-bold leading-5 text-ink-900';
            name.textContent = menu.nama;
            const subtotalText = document.createElement('p');
            subtotalText.className = 'shrink-0 text-sm font-extrabold text-ink-900';
            subtotalText.textContent = formatRupiah(subtotal);
            heading.append(name, subtotalText);

            const controls = document.createElement('div');
            controls.className = 'mt-3 flex items-center justify-between gap-2';
            const quantityControls = document.createElement('div');
            quantityControls.className = 'inline-flex items-center gap-1 rounded-xl border border-cream-200 bg-white p-1';
            const minus = document.createElement('button');
            minus.type = 'button';
            minus.className = 'flex h-11 w-11 items-center justify-center rounded-lg text-lg font-bold text-ink-600 hover:bg-cream-100 disabled:opacity-40';
            minus.textContent = '−';
            minus.setAttribute('aria-label', `Kurangi ${menu.nama}`);
            minus.disabled = jumlah <= 1;
            minus.addEventListener('click', () => changeQuantity(menu.id, -1));
            const quantity = document.createElement('span');
            quantity.className = 'min-w-8 text-center text-sm font-extrabold tabular-nums';
            quantity.textContent = String(jumlah);
            const plus = document.createElement('button');
            plus.type = 'button';
            plus.className = 'flex h-11 w-11 items-center justify-center rounded-lg text-lg font-bold text-ink-600 hover:bg-cream-100 disabled:opacity-40';
            plus.textContent = '+';
            plus.setAttribute('aria-label', `Tambah ${menu.nama}`);
            plus.disabled = jumlah >= 99;
            plus.addEventListener('click', () => changeQuantity(menu.id, 1));
            quantityControls.append(minus, quantity, plus);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'flex min-h-11 items-center gap-1 rounded-lg px-2 text-xs font-bold text-danger hover:bg-danger-50';
            remove.setAttribute('aria-label', `Hapus ${menu.nama} dari keranjang`);
            remove.textContent = 'Hapus';
            remove.addEventListener('click', () => {
                cart.delete(String(menu.id));
                renderCart();
            });
            controls.append(quantityControls, remove);
            row.append(heading, controls);
            cartItems.appendChild(row);

            addHiddenField(`items[${index}][menu_id]`, menu.id);
            addHiddenField(`items[${index}][jumlah]`, jumlah);
            index += 1;
        });

        cartEmpty.classList.toggle('hidden', cart.size > 0);
        document.getElementById('cart-count-label').textContent = `${itemCount} item`;
        document.getElementById('cart-total').textContent = formatRupiah(total);
        document.getElementById('mobile-cart-count').textContent = `${itemCount} item`;
        document.getElementById('mobile-cart-total').textContent = formatRupiah(total);
        document.getElementById('submit-order').disabled = cart.size === 0;
        document.getElementById('menu-count').textContent = `${menuData.length} menu`;
        renderMenuCards();
    }

    function changeQuantity(menuId, delta) {
        const key = String(menuId);
        const menu = menuData.find((candidate) => String(candidate.id) === key);
        if (!menu) return;
        const nextQuantity = Math.min(99, Math.max(0, (cart.get(key)?.jumlah || 0) + delta));
        if (nextQuantity === 0) cart.delete(key);
        else cart.set(key, { menu, jumlah: nextQuantity });
        renderCart();
    }

    categoryChips.forEach((chip) => {
        chip.addEventListener('click', () => {
            activeCategory = chip.dataset.category;
            categoryChips.forEach((candidate) => {
                const selected = candidate === chip;
                candidate.classList.toggle('bg-accent-400', selected);
                candidate.classList.toggle('text-ink-900', selected);
                candidate.classList.toggle('border-accent-500', selected);
                candidate.classList.toggle('app-button-secondary', !selected);
                candidate.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
            renderMenuCards();
        });
    });
    searchInput.addEventListener('input', renderMenuCards);

    const cartPanel = document.getElementById('cart-panel');
    const cartOverlay = document.getElementById('mobile-cart-overlay');
    const mobileCartToggle = document.getElementById('mobile-cart-toggle');
    function toggleMobileCart(open) {
        cartPanel.classList.toggle('translate-y-full', !open);
        cartOverlay.classList.toggle('hidden', !open);
        mobileCartToggle.classList.toggle('hidden', open);
        mobileCartToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    mobileCartToggle.addEventListener('click', () => toggleMobileCart(true));
    document.getElementById('close-cart').addEventListener('click', () => toggleMobileCart(false));
    cartOverlay.addEventListener('click', () => toggleMobileCart(false));

    renderCart();
</script>
@endsection
