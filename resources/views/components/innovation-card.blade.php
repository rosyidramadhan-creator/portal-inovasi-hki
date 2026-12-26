@props(['innovation'])

@php
    $detailUrl = Route::has('inovasi.show')
        ? route('inovasi.show', $innovation->slug)
        : url('/#katalog');
@endphp

<article class="bg-light-surface border border-light-outline-variant hover:border-light-secondary transition-colors duration-state-change rounded-md overflow-hidden flex flex-col h-full">
    <div class="aspect-[16/9] w-full bg-light-surface-container border-b border-light-outline-variant overflow-hidden">
        <img src="{{ asset($innovation->thumbnail ?: 'images/riset-lab-kampus.jpg') }}"
             alt="{{ $innovation->title }}"
             class="w-full h-full object-cover"
             loading="lazy">
    </div>
    <div class="p-4 lg:p-5 flex flex-col flex-1 gap-2.5 lg:gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-sm bg-light-surface-container text-light-on-surface-variant text-label-sm font-label shrink-0">{{ $innovation->ip_type }}</span>
            <x-status-badge :status="$innovation->ip_status" />
        </div>
        <h3 class="font-title text-title-md text-light-on-surface">{{ $innovation->title }}</h3>
        <p class="text-body-sm text-light-on-surface-variant">{{ $innovation->inventor_name }} • {{ $innovation->study_program }}</p>
        <div class="mt-auto pt-2.5 lg:pt-3 border-t border-light-outline-variant flex items-center justify-between gap-3">
            <span class="font-mono text-mono-md text-light-on-surface-variant truncate">{{ $innovation->registration_number ?? 'Belum ada nomor' }}</span>
            <a href="{{ $detailUrl }}"
               class="inline-flex items-center gap-1 px-3 py-1.5 rounded bg-light-secondary text-light-on-secondary hover:bg-light-primary text-label-md font-label transition-colors duration-state-change shrink-0">
                <span>Detail</span>
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
