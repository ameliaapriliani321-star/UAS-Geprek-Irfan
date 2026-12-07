<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Outlet;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 15 outlet sesuai hasil User Research (alamat diisi sendiri nanti)
        for ($i = 1; $i <= 15; $i++) {
            Outlet::create(['nama' => sprintf('Geprek Irfan Sambalado - Outlet %02d', $i)]);
        }

        // Akun contoh (password: password)
        User::create([
            'name' => 'Pak Irfan (Pemilik)',
            'email' => 'pemilik@geprek.test',
            'password' => 'password',
            'role' => User::ROLE_PEMILIK,
        ]);

        foreach ([1, 2, 3] as $n) {
            User::create([
                'name' => "Kasir Outlet $n",
                'email' => "kasir$n@geprek.test",
                'password' => 'password',
                'role' => User::ROLE_KASIR,
                'outlet_id' => $n,
            ]);
            User::create([
                'name' => "Dapur Outlet $n",
                'email' => "dapur$n@geprek.test",
                'password' => 'password',
                'role' => User::ROLE_DAPUR,
                'outlet_id' => $n,
            ]);
        }

        // Menu & harga CONTOH — ubah lewat menu Kelola Menu (login pemilik)
        $menus = [
            ['Ayam Geprek Original', 'Makanan', 15000],
            ['Ayam Geprek Keju', 'Makanan', 19000],
            ['Ayam Geprek Sambal Matah', 'Makanan', 17000],
            ['Nasi Putih', 'Makanan', 4000],
            ['Es Teh Manis', 'Minuman', 5000],
            ['Es Jeruk', 'Minuman', 7000],
        ];
        foreach ($menus as [$nama, $kategori, $harga]) {
            Menu::create(compact('nama', 'kategori', 'harga'));
        }

        // Bahan/barang yang distokkan (beras dihitung per takaran sesuai FR-07)
        foreach ([['Beras', 'takaran'], ['Ayam potong', 'potong'], ['Minyak goreng', 'liter'], ['Cabai', 'kg']] as [$nama, $satuan]) {
            StockItem::create(compact('nama', 'satuan'));
        }
    }
}
