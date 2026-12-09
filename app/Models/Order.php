<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** Urutan status pesanan. Admin hanya bisa maju satu langkah ke depan. */
    public const FLOW = ['tercatat', 'diproses', 'siap', 'selesai'];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'total' => 'integer',
        ];
    }

    public function isDelivery(): bool
    {
        return $this->fulfillment === 'delivery';
    }

    public function nextStatus(): ?string
    {
        $i = array_search($this->status, self::FLOW, true);

        return $i === false ? null : (self::FLOW[$i + 1] ?? null);
    }

    public function statusLabel(): string
    {
        return self::labelFor($this->status, $this->fulfillment);
    }

    /** Teks tombol untuk memajukan status. */
    public function actionLabel(): ?string
    {
        return match ($this->nextStatus()) {
            'diproses' => 'Proses pesanan',
            'siap'     => $this->isDelivery() ? 'Tandai siap diantar' : 'Tandai siap diambil',
            'selesai'  => 'Tandai selesai',
            default    => null,
        };
    }

    public static function labelFor(?string $status, ?string $fulfillment = 'pickup'): string
    {
        return match ($status) {
            'diproses' => 'Diproses',
            'siap'     => $fulfillment === 'delivery' ? 'Siap diantar' : 'Siap diambil',
            'selesai'  => 'Selesai',
            default    => 'Tercatat',
        };
    }
}
