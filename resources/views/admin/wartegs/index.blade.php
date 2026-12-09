@extends('layouts.admin')
@section('title', 'Kelola warteg')
@section('content')
<div class="adm-head adm-head-row">
    <div>
        <h1>Kelola warteg</h1>
        <p class="adm-muted">Warteg yang buka muncul di direktori dan di pilihan "warteg terdekat" pada keranjang pembeli.</p>
    </div>
    <a class="adm-btn" href="{{ route('admin.wartegs.create') }}">+ Tambah warteg</a>
</div>

@if ($wartegs->isEmpty())
    <p class="adm-empty">Belum ada warteg. Tambahkan satu supaya pembeli bisa memilih tempat pesanan.</p>
@else
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr><th>Nama</th><th>Area</th><th>Koordinat</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr>
            </thead>
            <tbody>
            @foreach ($wartegs as $warteg)
                <tr>
                    <td>
                        <strong>{{ $warteg->name }}</strong>
                        @if ($warteg->phone)<small>{{ $warteg->phone }}</small>@endif
                    </td>
                    <td>
                        {{ $warteg->area }}
                        @if ($warteg->address)<small>{{ $warteg->address }}</small>@endif
                    </td>
                    <td class="num"><a href="{{ $warteg->mapUrl() }}" target="_blank" rel="noopener">{{ $warteg->latitude }}, {{ $warteg->longitude }}</a></td>
                    <td><span class="adm-tag @unless($warteg->is_open) adm-tag-off @endunless">{{ $warteg->is_open ? 'Buka' : 'Tutup' }}</span></td>
                    <td>
                        <div class="adm-row-actions">
                            <a class="adm-btn adm-btn-small adm-btn-outline" href="{{ route('admin.wartegs.edit', $warteg) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.wartegs.destroy', $warteg) }}"
                                onsubmit="return confirm('Hapus {{ addslashes($warteg->name) }}? Pesanan lama tetap menyimpan namanya.')">
                                @csrf @method('DELETE')
                                <button class="adm-btn adm-btn-small adm-btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
