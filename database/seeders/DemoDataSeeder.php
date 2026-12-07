<?php

namespace Database\Seeders;

use App\Models\CashEntry;
use App\Models\DailyStock;
use App\Models\Menu;
use App\Models\Order;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * OPSIONAL — data contoh agar laporan pemilik terisi.
 * Jalankan: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('email', 'kasir1@geprek.test')->firstOrFail();
        $dapur = User::where('email', 'dapur1@geprek.test')->firstOrFail();
        $menus = Menu::all();
        $items = StockItem::all();

        foreach ([2, 1, 0] as $daysAgo) {
            $tgl = now()->subDays($daysAgo);

            // pesanan + penjualan
            $total = 0;
            for ($n = 1; $n <= 5; $n++) {
                $order = Order::create([
                    'outlet_id' => 1,
                    'user_id' => $kasir->id,
                    'nomor_pesanan' => sprintf('O01-%s-%03d', $tgl->format('ymd'), $n),
                    'jenis' => $n % 2 ? 'dine_in' : 'online',
                    'status' => Order::STATUS_SELESAI,
                    'status_diperbarui_at' => $tgl,
                    'status_diperbarui_oleh' => $dapur->id,
                    'kesesuaian' => 'sesuai',
                    'diperiksa_oleh' => $kasir->id,
                    'diperiksa_at' => $tgl,
                ]);
                $order->forceFill(['created_at' => $tgl, 'updated_at' => $tgl])->save();

                $menu = $menus[($n - 1) % $menus->count()];
                $jumlah = $n % 3 + 1;
                $order->items()->create(['menu_id' => $menu->id, 'jumlah' => $jumlah, 'harga' => $menu->harga]);
                $total += $jumlah * $menu->harga;
            }

            // stok (sengaja ada selisih pada hari terakhir)
            foreach ($items as $i => $item) {
                $awal = 50;
                $tambah = 10;
                $terjual = 40 + $i;
                $sisa = $awal + $tambah - $terjual - ($daysAgo === 1 && $i === 1 ? 3 : 0);
                DailyStock::create([
                    'outlet_id' => 1, 'stock_item_id' => $item->id, 'user_id' => $kasir->id,
                    'tanggal' => $tgl->toDateString(), 'shift' => 'pagi',
                    'stok_awal' => $awal, 'tambahan' => $tambah, 'terjual' => $terjual, 'sisa' => $sisa,
                ]);
            }

            // kas (sengaja kurang pada hari ke-2)
            CashEntry::create([
                'outlet_id' => 1, 'user_id' => $kasir->id, 'tanggal' => $tgl->toDateString(), 'shift' => 'pagi',
                'jenis' => 'masuk', 'jumlah' => $daysAgo === 1 ? $total - 10000 : $total,
                'keterangan' => 'Penjualan hari ini',
            ]);
            CashEntry::create([
                'outlet_id' => 1, 'user_id' => $kasir->id, 'tanggal' => $tgl->toDateString(), 'shift' => 'pagi',
                'jenis' => 'keluar', 'jumlah' => 25000, 'keterangan' => 'Beli es batu',
            ]);
        }
    }
}
