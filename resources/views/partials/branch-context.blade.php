@php
    $branch = \App\Support\Plate::warteg();
    $pickerUrl = route('plate.warteg.pick', [
        'return_to' => request()->getRequestUri(),
        'quiz' => request()->routeIs('quiz.result') ? 1 : null,
    ]);
@endphp
<div class="branch-context">
    <div>
        <small>{{ $branch ? 'Menu dari' : 'Cek stok per cabang' }}</small>
        <strong>{{ $branch ? $branch->name : 'Pilih warteg untuk cek stok' }}</strong>
        @if ($branch)<small>{{ $branch->area }}</small>@endif
    </div>
    <a class="action action-outline" href="{{ $pickerUrl }}" data-branch-picker>
        {{ $branch ? 'Ganti warteg' : 'Pilih warteg' }}
    </a>
</div>
