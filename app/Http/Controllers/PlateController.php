<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Warteg;
use App\Support\BranchCatalog;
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
            'warteg'  => Plate::warteg(),
        ]);
    }

    public function wartegPicker(Request $request)
    {
        $data = $this->pickerInput($request);
        $food = $data['food'] ?? null;
        $cart = array_keys(Plate::items());
        $recommendations = $request->boolean('quiz')
            ? Menu::quizChoices(session('pref', []), session('quiz.appetite'))->pluck('id')->all()
            : [];

        $branches = Warteg::orderByDesc('is_open')->orderBy('name')->get()->map(function (Warteg $branch) use ($food, $cart, $recommendations) {
            $missing = BranchCatalog::unavailable($branch->id, array_unique([...$cart, ...$recommendations, ...($food ? [$food] : [])]));

            return [
                'branch' => $branch,
                'blocked' => $food && $missing->contains($food),
                'cart_losses' => BranchCatalog::foodNames($missing->intersect($cart))->values(),
                'match_count' => count($recommendations) - $missing->intersect($recommendations)->count(),
            ];
        })->reject(fn ($entry) => $entry['blocked'] || ($recommendations && !$entry['match_count']));

        $hasOpenBranches = $branches->contains(fn ($entry) => $entry['branch']->is_open);

        return view($request->ajax() ? 'partials.warteg-picker' : 'warteg-picker', [
            'branches' => $branches,
            'hasOpenBranches' => $hasOpenBranches,
            'food' => $food ? Menu::find($food) : null,
            'quantity' => $data['quantity'] ?? 1,
            'checkOnly' => $request->boolean('check_only'),
            'returnTo' => $this->returnPath($request),
        ]);
    }

    public function chooseWarteg(Request $request)
    {
        $data = $this->pickerInput($request);
        $branch = Warteg::open()->find($request->integer('warteg_id'));
        if (!$branch) {
            return back()->with('error', 'Warteg itu sedang tidak menerima pesanan.');
        }

        $food = $data['food'] ?? null;
        $items = Plate::items();
        $missing = BranchCatalog::unavailable($branch->id, array_unique([...array_keys($items), ...($food ? [$food] : [])]));
        if ($food && $missing->contains($food)) {
            return back()->with('error', 'Lauk ini habis di cabang tersebut. Pilih cabang lain.');
        }
        if ($missing->isNotEmpty() && !$request->boolean('confirm_remove')) {
            return back()->with('error', 'Centang konfirmasi untuk mengeluarkan lauk yang habis sebelum ganti warteg.');
        }

        Plate::replace(array_diff_key($items, array_flip($missing->all())));
        Plate::chooseWarteg($branch->id);
        $message = "Cabang aktif: {$branch->name}.";
        if ($food && !$request->boolean('check_only')) {
            $withinLimit = Plate::add($food, (int) ($data['quantity'] ?? 1));
            $message = $withinLimit ? 'Lauk masuk ke keranjang di '.$branch->name.'.' : 'Jumlah lauk dibatasi 30 porsi.';
        }

        return redirect($this->returnPath($request))->with('status', $message);
    }

    private function pickerInput(Request $request): array
    {
        return $request->validate([
            'food' => 'nullable|string|exists:foods,slug',
            'quantity' => 'nullable|integer|min:1|max:'.Plate::MAX_QTY,
        ]);
    }

    private function returnPath(Request $request): string
    {
        $path = $request->input('return_to');
        if (is_string($path) && preg_match('~^/(?:menu(?:/[a-z0-9-]+)?|kuesioner/hasil|piring|pesanan|profil|acak)?(?:\?[^\x00-\x20\x7f]*)?$~D', $path)) {
            return $path;
        }

        return route('plate.show', absolute: false);
    }

    private function checkoutIssue(): ?string
    {
        $branch = Plate::warteg();

        if (!$branch) {
            return 'Pilih warteg yang buka sebelum checkout.';
        }

        $missing = BranchCatalog::unavailable($branch->id, array_keys(Plate::items()));
        if ($missing->isNotEmpty()) {
            return 'Stok berubah: '.BranchCatalog::foodNames($missing)->implode(', ').'. Hapus lauk itu atau pilih cabang lain.';
        }

        return null;
    }

    public function add(Request $request, string $id)
    {
        $item = Menu::find($id);
        abort_unless($item, 404);
        $quantity = $request->validate(['quantity' => 'sometimes|required|integer|min:1|max:'.Plate::MAX_QTY])['quantity'] ?? 1;
        $branch = Plate::warteg();
        if (!$branch || BranchCatalog::unavailable($branch->id, [$id])->isNotEmpty()) {
            $picker = route('plate.warteg.pick', [
                'food' => $id,
                'quantity' => $quantity,
                'return_to' => $this->returnPath($request),
            ]);

            return $request->expectsJson() ? response()->json(['picker' => $picker], 409) : redirect($picker);
        }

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
        if ($issue = $this->checkoutIssue()) {
            return redirect()->route('plate.show')->with('error', $issue);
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
        if ($issue = $this->checkoutIssue()) {
            return redirect()->route('plate.show')->with('error', $issue);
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
