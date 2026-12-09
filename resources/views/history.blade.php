@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Riwayat Pesanan')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Profil / Riwayat Pesanan</p>
    <h1>Riwayat Pesanan</h1>
    <p class="muted intro">Lihat status dan detail pesananmu.</p>
    <div class="panel padded table-responsive">
        @if ($history)
            <table class="history-table">
                <thead><tr><th>Nomor Pesanan</th><th>Isi Pesanan</th><th>Total</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                @foreach($history as $index => $order)
                    @php $names = collect($order['items'])->map(fn ($qty, $slug) => ($order['names'][$slug] ?? Menu::find($slug)['name'] ?? $slug).($qty > 1 ? ' × '.$qty : ''))->implode(', '); @endphp
                    <tr><td><strong>{{ $order['number'] ?? 'Pesanan lama' }}</strong></td><td>{{ $names }}</td><td><strong>{{ Menu::rp($order['total']) }}</strong></td><td><span class="order-status">{{ $statusLabels[$order['number'] ?? ''] ?? 'Tercatat' }}</span></td><td>
                        <details><summary>Lihat Detail</summary>
                            @if (($order['fulfillment'] ?? 'pickup') === 'delivery')
                                <p>Diantar ke {{ $order['address'] }}</p>
                            @else
                                <p>Ambil sendiri</p>
                            @endif
                            @if (! empty($order['warteg']))
                                <p>Warteg: {{ $order['warteg']['name'] }}</p>
                            @endif
                            <p>{{ $order['note'] ?: 'Tanpa catatan' }}</p>
                            <form method="POST" action="{{ route('plate.reorder', $index) }}">@csrf<button class="action action-outline">Pesan lagi</button></form>
                        </details>
                    </td></tr>
                @endforeach
                </tbody>
            </table>
        @else
            <p class="mb-0">Belum ada pesanan.</p>
        @endif
    </div>
</div>
@endsection
