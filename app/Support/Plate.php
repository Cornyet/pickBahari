<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** "Piring" (keranjang) yang disimpan di session. */
class Plate
{
    public const PAYMENTS = [
        'tunai' => 'Tunai',
        'gopay' => 'GoPay',
        'ovo' => 'OVO',
        'shopeepay' => 'ShopeePay',
    ];

    public static function items(): array
    {
        return session('plate.items', []);
    }

    public static function add(string $id, int $quantity = 1): void
    {
        if (! Menu::find($id)) {
            return;
        }
        $items = self::items();
        $items[$id] = ($items[$id] ?? 0) + $quantity;
        session(['plate.items' => $items]);
    }

    public static function dec(string $id): void
    {
        $items = self::items();
        if (isset($items[$id])) {
            $items[$id]--;
            if ($items[$id] <= 0) {
                unset($items[$id]);
            }
        }
        session(['plate.items' => $items]);
    }

    public static function remove(string $id): void
    {
        $items = self::items();
        unset($items[$id]);
        session(['plate.items' => $items]);
    }

    public static function replace(array $items, ?string $portion = null, ?string $note = null): void
    {
        session(['plate.items' => $items]);
        if ($portion !== null) {
            session(['plate.portion' => $portion]);
        }
        if ($note !== null) {
            session(['plate.note' => $note]);
        }
    }

    public static function portion(): string
    {
        $p = session('plate.portion', 'normal');

        return isset(Menu::PORTIONS[$p]) ? $p : 'normal';
    }

    public static function note(): string
    {
        return (string) session('plate.note', '');
    }

    public static function lines(): Collection
    {
        return collect(self::items())
            ->map(fn ($qty, $id) => ['item' => Menu::find($id), 'qty' => $qty])
            ->filter(fn ($l) => $l['item'] !== null);
    }

    public static function count(): int
    {
        return (int) self::lines()->sum('qty');
    }

    public static function total(): int
    {
        $lauk = self::lines()->sum(fn ($l) => $l['item']['price'] * $l['qty']);

        return (int) $lauk;
    }

    public static function clear(): void
    {
        session()->forget(['plate.items', 'plate.note']);
    }
}
