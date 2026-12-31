@php
    $navItems = [
        ['key' => 'beranda', 'label' => 'Beranda', 'href' => url('/#beranda')],
        ['key' => 'profil', 'label' => 'Profil', 'href' => url('/#profil')],
        ['key' => 'katalog', 'label' => 'Katalog Inovasi', 'href' => route('katalog')],
        ['key' => 'berita', 'label' => 'Berita', 'href' => url('/#berita')],
        ['key' => 'fasilitas', 'label' => 'Fasilitas', 'href' => url('/#fasilitas')],
    ];
    $adminUrl = auth()->check() ? route('admin.innovations.index') : (Route::has('login') ? route('login') : '#');
    $adminLabel = auth()->check() ? 'Dashboard Admin' : 'Login Admin';
@endphp

<header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-6 h-20 hidden lg:flex items-center justify-between gap-6">
        <a href="{{ url('/#beranda') }}" class="flex items-center gap-3 shrink-0">
            <span class="w-10 h-10 rounded bg-light-primary text-light-on-primary inline-flex items-center justify-center">
                <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">hub</span>
            </span>
            <span class="flex flex-col">
                <span class="font-title text-title-md text-light-on-surface">Pusat Inovasi &amp; HKI</span>
                <span class="text-body-sm text-light-on-surface-variant">Universitas Nusantara</span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="flex items-center gap-8">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   @if ($active === $item['key']) aria-current="page" @endif
                   class="text-label-lg font-label py-1 transition-colors duration-state-change ease-state-change {{ $active === $item['key'] ? 'text-light-primary border-b-2 border-light-secondary' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="{{ $adminUrl }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary transition-colors duration-state-change ease-state-change shrink-0">
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">admin_panel_settings</span>
            <span class="text-label-lg font-label">{{ $adminLabel }}</span>
        </a>
    </div>

    <div class="px-4 h-16 flex lg:hidden items-center justify-between gap-3">
        <a href="{{ url('/#beranda') }}" class="flex items-center gap-2.5 min-w-0">
            <span class="w-9 h-9 rounded bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">hub</span>
            </span>
            <span class="font-title text-title-md text-light-on-surface truncate">Pusat Inovasi &amp; HKI</span>
        </a>

        <button type="button"
                aria-label="Buka menu navigasi"
                x-bind:aria-expanded="open.toString()"
                x-on:click="open = !open"
                class="inline-flex items-center justify-center w-10 h-10 rounded text-light-on-surface bg-light-surface border border-light-outline-variant hover:bg-light-surface-container-low shrink-0">
            <span class="material-symbols-outlined" style="font-size: 20px;" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
        </button>
    </div>

    <nav aria-label="Navigasi mobile"
         x-show="open"
         x-cloak
         x-transition:enter="transition duration-surface-enter ease-surface-enter"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition duration-surface-exit ease-surface-exit"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="lg:hidden border-t border-light-outline-variant bg-light-surface px-4 py-4 flex-col gap-2">
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}"
               x-on:click="open = false"
               @if ($active === $item['key']) aria-current="page" @endif
               class="px-3 py-2.5 rounded text-label-lg font-label {{ $active === $item['key'] ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
        <div class="pt-2 border-t border-light-outline-variant mt-1">
            <a href="{{ $adminUrl }}"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg font-label">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">admin_panel_settings</span>
                <span>{{ $adminLabel }}</span>
            </a>
        </div>
    </nav>
</header>
