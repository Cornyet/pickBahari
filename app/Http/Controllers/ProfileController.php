<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Menu;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $favs = collect(session('favs', []))
            ->map(fn ($id) => Menu::find($id))
            ->filter()
            ->values();

        return view('profile', [
            'pref'    => session('pref'),
            'favs'    => $favs,
            'history' => session('history', []),
        ]);
    }

    public function save(Request $request)
    {
        $profile = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:24',
            'email' => 'nullable|email|max:150',
        ]);
        session(['customer' => $profile]);

        return back()->with('status', 'Profil disimpan.');
    }

    public function history()
    {
        $history = session('history', []);
        $numbers = collect($history)->pluck('number')->filter()->all();
        $statusLabels = Order::whereIn('number', $numbers)->get()
            ->mapWithKeys(fn (Order $o) => [$o->number => $o->statusLabel()])
            ->all();

        return view('history', ['history' => $history, 'statusLabels' => $statusLabels]);
    }

    public function toggleFavorite(Request $request, string $id)
    {
        abort_unless(Menu::find($id), 404);

        $favs = session('favs', []);
        if (in_array($id, $favs, true)) {
            $favs = array_values(array_diff($favs, [$id]));
        } else {
            $favs[] = $id;
        }
        session(['favs' => $favs]);

        if ($request->expectsJson()) {
            return response()->json(['favorite' => in_array($id, $favs, true)]);
        }

        return back();
    }
}
