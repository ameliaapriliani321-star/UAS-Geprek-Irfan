<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    /** UC-02 Lihat Daftar Pesanan Dapur — urut waktu pencatatan */
    public function index(Request $request)
    {
        $orders = Order::with('items.menu')
            ->where('outlet_id', $request->user()->outlet_id)
            ->where('status', Order::STATUS_BELUM)
            ->orderBy('created_at')
            ->get();

        return view('kitchen.index', compact('orders'));
    }

    /** UC-03 Perbarui Status Pesanan */
    public function complete(Request $request, Order $order)
    {
        abort_unless($order->outlet_id === $request->user()->outlet_id, 403);

        if ($order->isSelesai()) {
            return back()->with('info', "Pesanan {$order->nomor_pesanan} sudah berstatus selesai disiapkan.");
        }

        $order->update([
            'status' => Order::STATUS_SELESAI,
            'status_diperbarui_at' => now(),
            'status_diperbarui_oleh' => $request->user()->id,
        ]);

        return back()->with('success', "Pesanan {$order->nomor_pesanan} ditandai selesai disiapkan.");
    }
}
