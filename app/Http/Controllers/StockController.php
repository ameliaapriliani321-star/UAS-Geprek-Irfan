<?php

namespace App\Http\Controllers;

use App\Models\DailyStock;
use App\Models\StockItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $stocks = DailyStock::with(['item', 'user'])
            ->where('outlet_id', $request->user()->outlet_id)
            ->orderByDesc('tanggal')->orderByDesc('shift')->orderBy('stock_item_id')
            ->paginate(30);

        return view('stock.index', compact('stocks'));
    }

    /** UC-06 Catat Stok Harian — form */
    public function create()
    {
        return view('stock.create', ['items' => StockItem::orderBy('nama')->get()]);
    }

    /** UC-06 Catat Stok Harian — simpan */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'shift' => ['required', Rule::in(array_keys(DailyStock::SHIFTS))],
            'items' => ['required', 'array', 'min:1'],
            'items.*.stock_item_id' => ['required', 'exists:stock_items,id', 'distinct'],
            'items.*.stok_awal' => ['required', 'numeric', 'min:0'],
            'items.*.tambahan' => ['required', 'numeric', 'min:0'],
            'items.*.terjual' => ['required', 'numeric', 'min:0'],
            'items.*.sisa' => ['required', 'numeric', 'min:0'],
        ], [
            'items.*.*.required' => 'Semua kolom angka wajib diisi (isi 0 bila tidak ada).',
            'items.*.*.numeric' => 'Kolom stok harus berupa angka.',
            'items.*.*.min' => 'Angka stok tidak boleh negatif.',
        ]);

        $user = $request->user();

        // Catatan bersifat tetap (tidak diubah) agar riwayat bisa dipercaya untuk menelusuri selisih.
        $sudahAda = DailyStock::where('outlet_id', $user->outlet_id)
            ->whereDate('tanggal', $data['tanggal'])
            ->where('shift', $data['shift'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors([
                'shift' => 'Stok untuk tanggal dan shift ini sudah pernah dicatat.',
            ]);
        }

        DB::transaction(function () use ($data, $user) {
            foreach ($data['items'] as $row) {
                DailyStock::create([
                    'outlet_id' => $user->outlet_id,
                    'user_id' => $user->id,
                    'tanggal' => $data['tanggal'],
                    'shift' => $data['shift'],
                    'stock_item_id' => $row['stock_item_id'],
                    'stok_awal' => $row['stok_awal'],
                    'tambahan' => $row['tambahan'],
                    'terjual' => $row['terjual'],
                    'sisa' => $row['sisa'],
                ]);
            }
        });

        return redirect()->route('stock.index')->with('success', 'Stok harian tersimpan.');
    }
}
