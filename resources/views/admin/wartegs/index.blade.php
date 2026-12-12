@extends('layouts.admin')
@section('title', 'Cabang saya')
@section('content')
<div class="adm-head adm-head-row">
    <div>
        <h1>Cabang saya</h1>
        <p class="adm-muted">Atur kapan cabangmu bisa menerima pesanan baru.</p>
    </div>
</div>

@if ($wartegs->isEmpty())
    <p class="adm-empty">Akun belum terhubung ke cabang.</p>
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
                    <td><x-branch-status :open="$warteg->is_open" /></td>
                    <td>
                        <div class="adm-row-actions">
                            <form method="POST" action="{{ route('admin.wartegs.status', $warteg) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="is_open" value="{{ $warteg->is_open ? 0 : 1 }}">
                                <button class="adm-btn adm-btn-small {{ $warteg->is_open ? 'adm-btn-outline' : '' }}">
                                    {{ $warteg->is_open ? 'Tutup cabang' : 'Buka cabang' }}
                                </button>
                            </form>
                            <a class="adm-btn adm-btn-small adm-btn-outline" href="{{ route('admin.wartegs.edit', $warteg) }}">Ubah</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
