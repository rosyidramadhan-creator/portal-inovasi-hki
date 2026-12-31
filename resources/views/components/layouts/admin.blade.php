<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin' }} — Portal Pusat Inovasi &amp; HKI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased min-h-screen">
@php
    $navItems = [
        ['key' => 'ringkasan', 'label' => 'Ringkasan', 'icon' => 'dashboard', 'href' => route('admin.innovations.index').'#ringkasan'],
        ['key' => 'inovasi', 'label' => 'Kelola Inovasi', 'icon' => 'lightbulb', 'href' => route('admin.innovations.index')],
        ['key' => 'berita', 'label' => 'Berita & Pengumuman', 'icon' => 'newspaper', 'href' => '#'],
        ['key' => 'fasilitas', 'label' => 'Fasilitas', 'icon' => 'domain', 'href' => '#'],
    ];
@endphp

<div class="min-h-screen flex bg-light-background" x-data="{ mobileMenu: false }">
    <aside class="w-64 shrink-0 bg-light-surface border-r border-light-outline-variant hidden lg:flex flex-col justify-between min-h-screen">
        <div class="flex flex-col">
            <div class="h-16 px-5 border-b border-light-outline-variant flex items-center gap-3">
                <span class="w-9 h-9 rounded bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">hub</span>
                </span>
                <div class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-surface">Pusat Inovasi &amp; HKI</span>
                    <span class="text-label-sm font-label text-light-on-surface-variant">Panel Admin</span>
                </div>
            </div>

            <nav aria-label="Navigasi Dashboard Admin" class="p-4 flex flex-col gap-1.5">
                @foreach ($navItems as $item)
                    @php $isActive = ($active ?? 'inovasi') === $item['key']; @endphp
                    <a href="{{ $item['href'] }}"
                       @if($isActive) aria-current="page" @endif
                       class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded transition-colors duration-state-change {{ $isActive ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface' }}">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span class="text-label-lg font-label">{{ $item['label'] }}</span>
                        </span>
                        @if ($item['key'] === 'inovasi' && isset($innovationCount))
                            <span class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-light-primary text-light-on-primary">
                                <span class="text-label-sm font-label tabular-nums">{{ $innovationCount }}</span>
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="p-4 border-t border-light-outline-variant flex flex-col gap-3">
            <div class="flex items-center gap-3 px-2">
                <span class="w-9 h-9 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">admin_panel_settings</span>
                </span>
                <div class="flex flex-col min-w-0">
                    <span class="text-label-md font-label text-light-on-surface">{{ auth()->user()->name ?? 'Admin LPHKI' }}</span>
                    <span class="text-body-sm text-light-on-surface-variant truncate">{{ auth()->user()->email ?? '' }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">logout</span>
                    <span class="text-label-md font-label">Keluar ke Portal</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-light-surface border-b border-light-outline-variant sticky top-0 z-20">
            <div class="px-4 h-16 flex lg:hidden items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">hub</span>
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-title text-title-md text-light-on-surface truncate">Panel Admin HKI</span>
                        <span class="text-label-sm font-label text-light-on-surface-variant">Pusat Inovasi</span>
                    </div>
                </div>
                <button type="button" aria-label="Buka menu navigasi admin" x-bind:aria-expanded="mobileMenu.toString()"
                        x-on:click="mobileMenu = !mobileMenu"
                        class="w-10 h-10 rounded border border-light-outline-variant bg-light-surface text-light-on-surface inline-flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 22px;" x-text="mobileMenu ? 'close' : 'menu'" aria-hidden="true">menu</span>
                </button>
            </div>

            <nav x-show="mobileMenu" x-cloak aria-label="Menu Admin Mobile"
                 class="lg:hidden flex flex-col gap-1.5 px-4 py-3 bg-light-surface border-t border-light-outline-variant">
                @foreach ($navItems as $item)
                    @php $isActive = ($active ?? 'inovasi') === $item['key']; @endphp
                    <a href="{{ $item['href'] }}" x-on:click="mobileMenu = false"
                       @if($isActive) aria-current="page" @endif
                       class="flex items-center justify-between px-3 py-2 rounded text-label-lg font-label {{ $isActive ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant' }}">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if ($item['key'] === 'inovasi' && isset($innovationCount))
                            <span class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-light-primary text-light-on-primary text-label-sm font-label tabular-nums">{{ $innovationCount }}</span>
                        @endif
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-primary text-label-lg font-label">
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">logout</span>
                        <span>Keluar ke Portal</span>
                    </button>
                </form>
            </nav>

            <div class="hidden lg:flex h-16 px-8 items-center justify-between gap-4">
                <h1 class="font-title text-title-lg text-light-on-surface">{{ $heading ?? 'Kelola Inovasi & Status HKI' }}</h1>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">open_in_new</span>
                    <span class="text-label-md font-label">Lihat Portal Publik</span>
                </a>
            </div>
        </header>

        <main class="p-4 lg:p-8 flex flex-col gap-5 lg:gap-6 max-w-7xl w-full">
            @if (session('status'))
                <div role="status" class="rounded-md border border-light-terdaftar/20 bg-light-terdaftar-container text-light-on-terdaftar-container px-4 py-3 text-body-md">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
