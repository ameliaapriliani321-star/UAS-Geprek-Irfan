<form method="GET" class="app-card mb-6 grid gap-3 p-4 sm:grid-cols-2 sm:items-end lg:grid-cols-[minmax(180px,1fr)_minmax(160px,1fr)_minmax(160px,1fr)_auto]">
    @isset($outlets)
        <div>
            <label for="outlet_id" class="mb-1.5 block text-xs font-bold text-ink-600">Outlet</label>
            <select id="outlet_id" name="outlet_id" class="app-input">
                @foreach ($outlets as $o)<option value="{{ $o->id }}" @selected($o->id == $outletId)>{{ $o->nama }}</option>@endforeach
            </select>
        </div>
    @endisset
    <div><label for="dari" class="mb-1.5 block text-xs font-bold text-ink-600">Dari</label><input id="dari" type="date" name="dari" value="{{ $from->toDateString() }}" class="app-input"></div>
    <div><label for="sampai" class="mb-1.5 block text-xs font-bold text-ink-600">Sampai</label><input id="sampai" type="date" name="sampai" value="{{ $to->toDateString() }}" class="app-input"></div>
    <button class="app-button app-button-primary" type="submit"><svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.446 4.404l3.575 3.575a1 1 0 01-1.414 1.414l-3.575-3.575A7 7 0 012 9z" clip-rule="evenodd"/></svg> Tampilkan</button>
</form>
