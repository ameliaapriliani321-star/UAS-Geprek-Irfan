<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** UC-04 Lihat Status Pesanan (daftar + pencarian nomor pesanan) */
    public function index(Request $request)
    {
        $query = Order::with('items')->where('outlet_id', $request->user()->outlet_id);

        if ($request->filled('nomor')) {
            $query->where('nomor_pesanan', 'like', '%' . $request->input('nomor') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->latest()->paginate(20)->withQueryString();
        $ringkasan = Order::ringkasanHarian($request->user()->outlet_id);

        return view('orders.index', compact('orders', 'ringkasan'));
    }

    /** UC-01 Catat Pesanan — form */
    public function create(Request $request)
    {
        $menus = Menu::where('aktif', true)->orderBy('kategori')->orderBy('nama')->get();

        // Catatan pesanan hari yang sama + total pendapatan otomatis
        $outletId = $request->user()->outlet_id;
        $ringkasan = Order::ringkasanHarian($outletId);
        $pesananHariIni = Order::with('items')
            ->where('outlet_id', $outletId)
            ->tanggal()
            ->latest()
            ->get();

        return view('orders.create', compact('menus', 'ringkasan', 'pesananHariIni'));
    }

    /** UC-01 Catat Pesanan — simpan */
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', Rule::in(array_keys(Order::JENIS))],
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', Rule::exists('menus', 'id')->where('aktif', true)],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'items.required' => 'Tambahkan minimal satu menu.',
            'items.*.menu_id.required' => 'Pilih menu pada setiap baris.',
            'items.*.jumlah.required' => 'Isi jumlah pada setiap baris.',
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($data, $user) {
            $urutan = Order::where('outlet_id', $user->outlet_id)->whereDate('created_at', today())->count() + 1;

            $order = Order::create([
                'outlet_id' => $user->outlet_id,
                'user_id' => $user->id,
                'nomor_pesanan' => sprintf('O%02d-%s-%03d', $user->outlet_id, now()->format('ymd'), $urutan),
                'jenis' => $data['jenis'],
                'nama_pelanggan' => $data['nama_pelanggan'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'status' => Order::STATUS_BELUM,
            ]);

            $menus = Menu::whereIn('id', collect($data['items'])->pluck('menu_id'))->get()->keyBy('id');
            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'menu_id' => $item['menu_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $menus[$item['menu_id']]->harga,
                ]);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', "Pesanan {$order->nomor_pesanan} tersimpan dan tampil di daftar dapur.");
    }

    /** UC-04 + UC-05 */
    public function show(Request $request, Order $order)
    {
        $this->authorizeOutlet($request, $order);
        $order->load(['items.menu', 'pencatat', 'pemeriksa']);

        return view('orders.show', compact('order'));
    }

    /** UC-05 Periksa Kesesuaian Pesanan */
    public function check(Request $request, Order $order)
    {
        $this->authorizeOutlet($request, $order);

        if (! $order->isSelesai()) {
            return back()->with('error', 'Pesanan belum selesai disiapkan, belum dapat diperiksa.');
        }

        $data = $request->validate([
            'kesesuaian' => ['required', Rule::in(['sesuai', 'tidak_sesuai'])],
            'catatan_pemeriksaan' => ['required_if:kesesuaian,tidak_sesuai', 'nullable', 'string', 'max:500'],
        ], [
            'catatan_pemeriksaan.required_if' => 'Isi catatan bila pesanan tidak sesuai.',
        ]);

        $order->update([
            'kesesuaian' => $data['kesesuaian'],
            'catatan_pemeriksaan' => $data['catatan_pemeriksaan'] ?? null,
            'diperiksa_oleh' => $request->user()->id,
            'diperiksa_at' => now(),
        ]);

        return back()->with('success', 'Hasil pemeriksaan tersimpan.');
    }

    private function authorizeOutlet(Request $request, Order $order): void
    {
        abort_unless($order->outlet_id === $request->user()->outlet_id, 403);
    }
}
