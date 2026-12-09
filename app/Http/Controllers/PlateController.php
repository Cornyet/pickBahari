<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Menu;
use App\Support\Plate;
use Illuminate\Http\Request;

class PlateController extends Controller
{
    public function show()
    {
        return view('plate', [
            'lines'   => Plate::lines(),
            'portion' => Plate::portion(),
            'note'    => Plate::note(),
            'total'   => Plate::total(),
        ]);
    }

    public function add(Request $request, string $id)
    {
        $item = Menu::find($id);
        abort_unless($item, 404);
        $quantity = $request->validate(['quantity' => 'sometimes|required|integer|min:1|max:30'])['quantity'] ?? 1;
        Plate::add($id, (int) $quantity);

        if ($request->expectsJson()) {
            return response()->json(['count' => Plate::count()]);
        }

        return back()->with('status', $item['name'] . ' masuk ke piring.');
    }

    public function dec(string $id)
    {
        Plate::dec($id);

        return back();
    }

    public function remove(string $id)
    {
        Plate::remove($id);

        return back();
    }

    public function checkout()
    {
        if (Plate::lines()->isEmpty()) {
            return redirect()->route('plate.show');
        }

        return view('checkout', ['lines' => Plate::lines(), 'total' => Plate::total()]);
    }

    public function confirmation()
    {
        $order = session('history.0');

        return isset($order['number'])
            ? view('confirmation', ['order' => $order])
            : redirect()->route('profile.history');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'portion' => 'required|in:setengah,normal,jumbo',
            'note'    => 'nullable|string|max:120',
        ]);

        session(['plate.portion' => $data['portion'], 'plate.note' => $data['note'] ?? '']);

        return back();
    }

    public function order(Request $request)
    {
        if (Plate::lines()->isEmpty()) {
            return back()->with('error', 'Piringnya masih kosong, pilih lauk dulu ya.');
        }

        $customer = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:24|regex:/^[+0-9 ()-]{8,24}$/',
            'note' => 'nullable|string|max:120',
            'fulfillment' => 'sometimes|required|in:pickup,delivery',
            'address' => 'exclude_unless:fulfillment,delivery|required|string|max:255',
        ], [
            'address.required' => 'Isi alamat pengantaran untuk pesanan yang diantar.',
        ]);

        $number = 'WP-'.strtoupper(str()->random(6));

        // Simpan ke database supaya admin bisa melihat dan memproses pesanan ini.
        Order::create([
            'number'      => $number,
            'name'        => $customer['name'],
            'phone'       => $customer['phone'],
            'fulfillment' => $customer['fulfillment'] ?? 'pickup',
            'address'     => $customer['address'] ?? null,
            'note'        => $customer['note'] ?? '',
            'portion'     => Plate::portion(),
            'payment'     => 'tunai',
            'total'       => Plate::total(),
            'items'       => Plate::lines()->map(fn ($l) => [
                'id'    => $l['item']['id'],
                'name'  => $l['item']['name'],
                'qty'   => $l['qty'],
                'price' => $l['item']['price'],
            ])->values()->all(),
        ]);

        $history = session('history', []);
        array_unshift($history, [
            'at'      => now()->toIso8601String(),
            'items'   => Plate::items(),
            'portion' => Plate::portion(),
            'note'    => $customer['note'] ?? '',
            'total'   => Plate::total(),
            'payment' => 'tunai',
            'number'  => $number,
            'name'    => $customer['name'],
            'phone'   => $customer['phone'],
            'fulfillment' => $customer['fulfillment'] ?? 'pickup',
            'address' => $customer['address'] ?? null,
        ]);
        session(['history' => array_slice($history, 0, 10)]);
        Plate::clear();

        return redirect()->route('plate.confirmation');
    }

    public function reorder(int $index)
    {
        $h = session('history', [])[$index] ?? null;
        abort_unless($h, 404);

        Plate::replace($h['items'], $h['portion'], $h['note']);

        return redirect()->route('plate.show')->with('status', 'Pesanan yang lama sudah masuk piring lagi.');
    }
}
