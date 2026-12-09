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
            'recs' => Menu::featured()->reject(fn ($i) => $i['cat'] === 'minuman')->take(3)->values(),
            'lines' => \App\Support\Plate::lines(),
            'total' => \App\Support\Plate::total(),
        ]);
    }
}
