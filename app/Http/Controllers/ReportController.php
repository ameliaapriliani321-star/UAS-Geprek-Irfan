<?php

namespace App\Http\Controllers;

use App\Models\CashEntry;
use App\Models\DailyStock;
use App\Models\Outlet;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /** UC-09 Lihat Rekap Outlet */
    public function rekap(Request $request)
    {
        [$from, $to] = $this->period($request);

        $outlets = Outlet::orderBy('id')->get();

        $penjualan = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw("orders.outlet_id,
                COUNT(DISTINCT orders.id) as jml_pesanan,
                SUM(order_items.jumlah * order_items.harga) as total,
                SUM(CASE WHEN orders.jenis = 'online' THEN order_items.jumlah * order_items.harga ELSE 0 END) as total_online")
            ->groupBy('orders.outlet_id')
            ->get()->keyBy('outlet_id');

        $kas = DB::table('cash_entries')
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("outlet_id,
                SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as masuk,
                SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as keluar")
            ->groupBy('outlet_id')
            ->get()->keyBy('outlet_id');

        $stok = DB::table('daily_stocks')
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("outlet_id,
                COUNT(*) as jml_catatan,
                SUM(CASE WHEN (stok_awal + tambahan - terjual - sisa) <> 0 THEN 1 ELSE 0 END) as jml_selisih")
            ->groupBy('outlet_id')
            ->get()->keyBy('outlet_id');

        $rows = $outlets->map(function ($o) use ($penjualan, $kas, $stok) {
            $p = $penjualan->get($o->id);
            $k = $kas->get($o->id);
            $s = $stok->get($o->id);
            $total = (int) ($p->total ?? 0);
            $masuk = (int) ($k->masuk ?? 0);

            return (object) [
                'outlet' => $o,
                'jml_pesanan' => (int) ($p->jml_pesanan ?? 0),
                'penjualan' => $total,
                'penjualan_online' => (int) ($p->total_online ?? 0),
                'kas_masuk' => $masuk,
                'kas_keluar' => (int) ($k->keluar ?? 0),
                'selisih_kas' => $total - $masuk,
                'jml_catatan_stok' => (int) ($s->jml_catatan ?? 0),
                'jml_selisih_stok' => (int) ($s->jml_selisih ?? 0),
            ];
        });

        return view('reports.rekap', compact('rows', 'from', 'to'));
    }

    /** UC-08 Telusuri Selisih Stok dan Kas */
    public function selisih(Request $request)
    {
        [$from, $to] = $this->period($request);
        $outlets = Outlet::orderBy('id')->get();
        $outletId = (int) $request->input('outlet_id', $outlets->first()->id ?? 0);

        $stocks = DailyStock::with(['item', 'user'])
            ->where('outlet_id', $outletId)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->orderByDesc('tanggal')->orderByDesc('shift')->orderBy('stock_item_id')
            ->get();

        $entries = CashEntry::with('user')
            ->where('outlet_id', $outletId)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->get();

        $penjualan = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.outlet_id', $outletId)
            ->whereBetween('orders.created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('DATE(orders.created_at) as tgl, SUM(order_items.jumlah * order_items.harga) as total')
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->pluck('total', 'tgl');

        $kasHarian = DB::table('cash_entries')
            ->where('outlet_id', $outletId)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("tanggal,
                SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as masuk,
                SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as keluar")
            ->groupBy('tanggal')
            ->get()->keyBy(fn ($r) => substr((string) $r->tanggal, 0, 10));

        $tanggal = $penjualan->keys()->merge($kasHarian->keys())->unique()->sortDesc()->values();
        $hari = $tanggal->map(function ($t) use ($penjualan, $kasHarian) {
            $jual = (int) ($penjualan[$t] ?? 0);
            $masuk = (int) ($kasHarian[$t]->masuk ?? 0);

            return (object) [
                'tanggal' => $t,
                'penjualan' => $jual,
                'kas_masuk' => $masuk,
                'kas_keluar' => (int) ($kasHarian[$t]->keluar ?? 0),
                'selisih' => $jual - $masuk,
            ];
        });

        return view('reports.selisih', compact('outlets', 'outletId', 'from', 'to', 'stocks', 'entries', 'hari'));
    }

    private function period(Request $request): array
    {
        $from = Carbon::parse($request->input('dari', now()->startOfMonth()->toDateString()));
        $to = Carbon::parse($request->input('sampai', now()->toDateString()));

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to];
    }
}
