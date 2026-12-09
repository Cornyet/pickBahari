<?php

namespace App\Http\Controllers;

use App\Support\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function show(string $slug)
    {
        $item = Menu::find($slug);
        abort_unless($item, 404);

        return view('food', ['item' => $item]);
    }

    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $harga = $request->query('harga');
        $pedas = $request->query('pedas');
        $cari = trim((string) $request->query('cari', ''));
        $rasa = $request->query('rasa');
        $pantang = $request->query('pantang');

        $items = Menu::eligible(['pantang' => $pantang])
            ->when(is_string($rasa) && isset(Menu::TASTES[$rasa]), fn ($c) => $c->where('taste', $rasa))
            ->when($cari !== '', fn ($c) => $c->filter(fn ($i) => str_contains(strtolower($i['name']), strtolower($cari))))
            ->when($kategori === 'lauk', fn ($c) => $c->whereIn('cat', ['hewani', 'nabati', 'sayur', 'gorengan', 'sambal']))
            ->when(is_string($kategori) && isset(Menu::CATEGORIES[$kategori]), fn ($c) => $c->where('cat', $kategori))
            ->when(is_numeric($harga), fn ($c) => $c->filter(fn ($i) => $i['price'] <= (int) $harga))
            ->when(is_numeric($pedas), fn ($c) => $c->filter(fn ($i) => $i['spicy'] === (int) $pedas))
            ->values();

        $featured = array_flip(['nasi-ayam-goreng', 'telur-balado', 'tempe-orek', 'es-teh-manis']);

        return view('menu', [
            'items'    => $items->sortBy(fn ($item) => $featured[$item['id']] ?? count($featured))->values(),
            'cari'     => $cari,
            'kategori' => $kategori,
            'harga'    => $harga,
            'pedas'    => $pedas,
            'rasa'     => $rasa,
            'pantang'  => $pantang,
        ]);
    }
}
