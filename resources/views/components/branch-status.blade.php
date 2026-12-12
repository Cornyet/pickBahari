@props(['open'])

<span @class(['branch-status', 'branch-status-closed' => !$open])>{{ $open ? 'Buka' : 'Tutup' }}</span>
