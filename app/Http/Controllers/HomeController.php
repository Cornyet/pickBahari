<?php

namespace App\Http\Controllers;

use App\Support\Menu;

class HomeController extends Controller
{
    public function index()
    {
        $pref = session('pref', ['taste' => 'gurih', 'pantang' => 'bebas', 'budget' => 25000]);

        return view('home', [
            'pref' => $pref,
            'recs' => collect(['nasi-ayam-goreng', 'telur-balado', 'tempe-orek'])->map(fn ($id) => Menu::find($id))->filter(),
            'lines' => \App\Support\Plate::lines(),
            'total' => \App\Support\Plate::total(),
        ]);
    }
}
