<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Pusat Inovasi &amp; HKI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-background text-light-on-background font-body antialiased min-h-screen">
    <div class="min-h-screen flex flex-col">
        <header class="bg-light-surface border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-4 lg:px-6 h-16 flex items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">hub</span>
                    </span>
                    <span class="font-title text-title-md text-light-on-surface truncate">Pusat Inovasi &amp; HKI</span>
                </a>
                <a href="{{ route('home') }}" class="text-label-md font-label text-light-secondary hover:text-light-primary shrink-0">Kembali ke Beranda</a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center px-4 py-10">
            <div class="w-full max-w-md bg-light-surface border border-light-outline-variant rounded-md p-6 lg:p-8 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container inline-flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h1 class="font-headline text-headline-md text-light-on-surface">Login Admin</h1>
                        <p class="text-body-md text-light-on-surface-variant">Masuk untuk mengelola data inovasi dan status HKI portal.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded border border-light-error/20 bg-light-error-container text-light-on-error-container px-4 py-3 text-body-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-1.5">
                        <label for="email" class="text-label-md font-label text-light-on-surface">Email Admin</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" autofocus
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
                               placeholder="admin@univ-nusantara.ac.id">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="text-label-md font-label text-light-on-surface">Kata Sandi</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-secondary focus:ring-1 focus:ring-light-secondary"
                               placeholder="Masukkan kata sandi">
                    </div>

                    <label class="inline-flex items-center gap-2 text-body-sm text-light-on-surface-variant">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                               class="rounded border-light-outline-variant text-light-primary focus:ring-light-secondary">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="mt-2 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-secondary text-label-lg font-label transition-colors duration-state-change">
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">login</span>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <p class="text-body-sm text-light-on-surface-variant">Akses ini khusus admin Pusat Inovasi &amp; HKI.</p>
            </div>
        </main>
    </div>
</body>
</html>
