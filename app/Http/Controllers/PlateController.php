<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Warteg;
use App\Support\Menu;
use App\Support\Plate;
use Illuminate\Http\Request;

class PlateController extends Controller
{
    public function show()
    {
        return view('plate', [
            'lines'   => Plate::lines(),
            'total'   => Plate::total(),
            'wartegs' => Warteg::open()->orderBy('name')->get(),
            'warteg'  => Plate::warteg(),
        ]);
    }

    public function chooseWarteg(Request $request)
    {
        $data = $request->validate([
            'warteg_id' => ['required', 'integer', \Illuminate\Validation\Rule::exists('wartegs', 'id')->where('is_open', true)],
        ], [
            'warteg_id.required' => 'Pilih salah satu warteg dulu.',
            'warteg_id.exists'   => 'Warteg itu sedang tidak menerima pesanan.',
        ]);
        Plate::chooseWarteg((int) $data['warteg_id']);

        return back()->with('status', 'Pesanan akan dibuat di '.Plate::warteg()->name.'.');
    }

    /** Kalau ada warteg yang buka, pembeli wajib memilih salah satu sebelum checkout. */
    private function missingWarteg(): bool
    {
        return ! Plate::warteg() && Warteg::open()->exists();
    }

    public function add(Request $request, string $id)
    {
        $item = Menu::find($id);
        abort_unless($item, 404);
        $quantity = $request->validate(['quantity' => 'sometimes|required|integer|min:1|max:'.Plate::MAX_QTY])['quantity'] ?? 1;
        $capped = ! Plate::add($id, (int) $quantity);

        if ($request->expectsJson()) {
            return response()->json(['count' => Plate::count(), 'capped' => $capped]);
        }

        return $capped
            ? back()->with('error', 'Maksimal '.Plate::MAX_QTY.' porsi '.$item['name'].' per pesanan.')
            : back()->with('status', $item['name'].' masuk ke piring.');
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
        if ($this->missingWarteg()) {
            return redirect()->route('plate.show')->with('error', 'Pilih warteg terdekat dulu sebelum checkout.');
        }

        return view('checkout', ['lines' => Plate::lines(), 'total' => Plate::total(), 'warteg' => Plate::warteg()]);
    }

    public function confirmation()
    {
        $order = session('history.0');

        return isset($order['number'])
            ? view('confirmation', ['order' => $order])
            : redirect()->route('profile.history');
    }

    public function order(Request $request)
    {
        if (Plate::lines()->isEmpty()) {
            return back()->with('error', 'Piringnya masih kosong, pilih lauk dulu ya.');
        }
        if ($this->missingWarteg()) {
            return redirect()->route('plate.show')->with('error', 'Warteg yang dipilih sudah tidak tersedia. Pilih warteg lain dulu.');
        }
        $warteg = Plate::warteg();

        $customer = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:24|regex:/^[+0-9 ()-]{8,24}$/',
            'note' => 'nullable|string|max:120',
            'fulfillment' => 'sometimes|required|in:pickup,delivery',
            'address' => 'exclude_unless:fulfillment,delivery|required|string|max:255',
        ], [
            'address.required' => 'Isi alamat pengantaran untuk pesanan yang diantar.',
        ]);

        do {
            $number = 'WP-'.strtoupper(str()->random(6));
        } while (Order::where('number', $number)->exists());

        // Simpan ke database supaya admin bisa melihat dan memproses pesanan ini.
        Order::create([
            'number'      => $number,
            'warteg_id'   => $warteg?->id,
            'warteg_name' => $warteg?->name,
            'name'        => $customer['name'],
            'phone'       => $customer['phone'],
            'fulfillment' => $customer['fulfillment'] ?? 'pickup',
            'address'     => $customer['address'] ?? null,
            'note'        => $customer['note'] ?? '',
            'portion'     => null,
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
            // Nama saat dipesan, supaya riwayat tidak ikut berubah kalau menu diganti atau dihapus.
            'names'   => Plate::lines()->map(fn ($l) => $l['item']['name'])->all(),
            'note'    => $customer['note'] ?? '',
            'total'   => Plate::total(),
            'payment' => 'tunai',
            'number'  => $number,
            'warteg'  => $warteg ? ['name' => $warteg->name, 'area' => $warteg->area, 'address' => $warteg->address] : null,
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

        Plate::replace($h['items'], $h['note'] ?? '');

        return redirect()->route('plate.show')->with('status', 'Pesanan yang lama sudah masuk piring lagi.');
    }
}
