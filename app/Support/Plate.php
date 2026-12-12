<?php

namespace App\Support;

use App\Models\Warteg;
use Illuminate\Support\Collection;

/** "Piring" (keranjang) yang disimpan di session. */
class Plate
{
    /** Batas porsi per menu dalam satu pesanan. */
    public const MAX_QTY = 30;

    public static function items(): array
    {
        return session('plate.items', []);
    }

    /** Tambah porsi. Mengembalikan false kalau jumlahnya terpotong oleh MAX_QTY. */
    public static function add(string $id, int $quantity = 1): bool
    {
        if (! Menu::find($id)) {
            return true;
        }
        $items = self::items();
        $wanted = ($items[$id] ?? 0) + $quantity;
        $items[$id] = min($wanted, self::MAX_QTY);
        session(['plate.items' => $items]);

        return $wanted <= self::MAX_QTY;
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

    public static function replace(array $items, ?string $note = null): void
    {
        session(['plate.items' => array_map(fn ($qty) => min((int) $qty, self::MAX_QTY), $items)]);
        if ($note !== null) {
            session(['plate.note' => $note]);
        }
    }

    public static function note(): string
    {
        return (string) session('plate.note', '');
    }

    /** Warteg tempat pesanan diambil atau dibuat. Null kalau belum dipilih atau sudah tutup/dihapus. */
    public static function warteg(): ?Warteg
    {
        $id = session('plate.warteg');

        return $id ? once(fn () => Warteg::open()->find($id)) : null;
    }

    public static function chooseWarteg(int $id): void
    {
        session(['plate.warteg' => $id]);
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
