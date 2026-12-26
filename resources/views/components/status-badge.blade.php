@props(['status'])

@php
    $styles = match ($status) {
        'Terdaftar' => [
            'container' => 'bg-light-terdaftar-container text-light-on-terdaftar-container',
            'dot' => 'bg-light-terdaftar',
        ],
        'Proses' => [
            'container' => 'bg-light-proses-container text-light-on-proses-container',
            'dot' => 'bg-light-proses',
        ],
        'Diajukan' => [
            'container' => 'bg-light-diajukan-container text-light-on-diajukan-container',
            'dot' => 'bg-light-diajukan',
        ],
        'Ditolak' => [
            'container' => 'bg-light-error-container text-light-on-error-container',
            'dot' => 'bg-light-error',
        ],
        default => [
            'container' => 'bg-light-surface-container text-light-on-surface-variant',
            'dot' => 'bg-light-outline',
        ],
    };
@endphp

<span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full {{ $styles['container'] }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $styles['dot'] }}" aria-hidden="true"></span>
    <span class="text-label-sm font-label">{{ $status }}</span>
</span>
