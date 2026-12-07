<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        return view('menus.index', ['menus' => Menu::orderBy('kategori')->orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('menus', 'public');

            if (! $path) {
                throw new \RuntimeException('Foto menu gagal disimpan.');
            }

            $data['gambar'] = $path;
        }

        Menu::create($data + ['aktif' => true]);

        return back()->with('success', 'Menu ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validated($request);
        unset($data['gambar']);

        $previousImage = $menu->gambar;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('menus', 'public');

            if (! $path) {
                throw new \RuntimeException('Foto menu gagal disimpan.');
            }

            $data['gambar'] = $path;
        }

        $menu->update($data + ['aktif' => $request->boolean('aktif')]);

        if (isset($data['gambar']) && $previousImage) {
            Storage::disk('public')->delete($previousImage);
        }

        return back()->with('success', "Menu {$menu->nama} diperbarui.");
    }

    public function destroy(Menu $menu)
    {
        if (OrderItem::where('menu_id', $menu->id)->exists()) {
            return back()->with('error', "Menu {$menu->nama} tidak dapat dihapus karena sudah digunakan pada pesanan.");
        }

        $nama = $menu->nama;
        $gambar = $menu->gambar;

        $menu->delete();

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return back()->with('success', "Menu {$nama} dihapus.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:0', 'max:10000000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
