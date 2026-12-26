<x-layouts.app title="Katalog Inovasi & Status HKI" active="katalog">
    <div class="max-w-7xl w-full mx-auto px-4 lg:px-6 py-6 lg:py-10 flex flex-col gap-6 lg:gap-8">
        <div class="flex flex-col gap-2 lg:gap-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 lg:gap-2 text-body-sm text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary">Beranda</a>
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-surface font-semibold">Katalog Inovasi &amp; Status HKI</span>
            </nav>
            <div class="flex flex-col gap-1 lg:flex-row lg:items-end lg:justify-between lg:gap-4">
                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface">Katalog Inovasi &amp; Status HKI</h1>
                    <p class="text-body-sm lg:text-body-md text-light-on-surface-variant">Telusuri karya inovasi kampus berdasarkan jenis kekayaan intelektual dan status pendaftaran DJKI.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-body-sm lg:text-label-md font-label text-light-on-surface-variant tabular-nums">Menampilkan {{ $innovations->total() }} inovasi</span>
                    @if ($filters['q'] !== '' || $filters['ip_type'] || $filters['ip_status'])
                        <a href="{{ route('katalog') }}" class="text-label-md font-label text-light-secondary hover:text-light-primary shrink-0">Reset Filter</a>
                    @endif
                </div>
            </div>
        </div>

        <section aria-label="Pencarian dan filter katalog" x-data class="w-full bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-5">
            <form method="GET" action="{{ route('katalog') }}" class="flex flex-col gap-3 lg:grid lg:grid-cols-12 lg:gap-4 lg:items-end">
                <div class="w-full flex flex-col gap-1 lg:col-span-6 lg:gap-1.5">
                    <label for="search-input" class="text-label-md font-label text-light-on-surface">Cari Inovasi</label>
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline" style="font-size: 18px;" aria-hidden="true">search</span>
                        <input id="search-input" name="q" type="search" value="{{ $filters['q'] }}"
                               placeholder="Cari judul inovasi, nama inventor, atau nomor registrasi..."
                               x-on:input.debounce.400ms="$el.form.requestSubmit()"
                               class="w-full pl-9 lg:pl-10 pr-3 lg:pr-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                    </div>
                </div>

                <div class="w-full flex flex-col gap-1 lg:col-span-3 lg:gap-1.5">
                    <label for="filter-jenis" class="text-label-md font-label text-light-on-surface">Jenis HKI</label>
                    <select id="filter-jenis" name="ip_type" x-on:change="$el.form.requestSubmit()"
                            class="w-full py-2.5 px-3 rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                        <option value="">Semua Jenis HKI</option>
                        @foreach ($ipTypes as $type)
                            <option value="{{ $type }}" @selected($filters['ip_type'] === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full flex flex-col gap-1 lg:col-span-3 lg:gap-1.5">
                    <label for="filter-status" class="text-label-md font-label text-light-on-surface">Status HKI</label>
                    <select id="filter-status" name="ip_status" x-on:change="$el.form.requestSubmit()"
                            class="w-full py-2.5 px-3 rounded border border-light-outline-variant bg-light-surface text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                        <option value="">Semua Status</option>
                        @foreach ($ipStatuses as $status)
                            <option value="{{ $status }}" @selected($filters['ip_status'] === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <noscript>
                    <div class="lg:col-span-12">
                        <button type="submit" class="px-4 py-2.5 rounded bg-light-primary text-light-on-primary text-label-md font-label">Terapkan Filter</button>
                    </div>
                </noscript>
            </form>
        </section>

        @if ($innovations->isNotEmpty())
            <section id="catalog-grid" class="flex flex-col lg:grid lg:grid-cols-3 gap-4 lg:gap-6 items-stretch">
                @foreach ($innovations as $innovation)
                    <x-innovation-card :innovation="$innovation" />
                @endforeach
            </section>
        @else
            <section class="bg-light-surface border border-light-outline-variant rounded-md px-4 py-12 lg:py-16 flex flex-col items-center text-center gap-3">
                <span class="w-12 h-12 rounded-full bg-light-surface-container text-light-on-surface-variant inline-flex items-center justify-center">
                    <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">search_off</span>
                </span>
                <h2 class="font-title text-title-md text-light-on-surface">Tidak ada inovasi yang ditemukan</h2>
                <p class="text-body-md text-light-on-surface-variant max-w-md">Coba kata kunci lain atau atur ulang filter jenis dan status HKI untuk melihat seluruh katalog.</p>
                <a href="{{ route('katalog') }}" class="mt-2 inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-secondary text-label-md font-label transition-colors duration-state-change">Reset Filter</a>
            </section>
        @endif

        <x-pagination :paginator="$innovations" />
    </div>
</x-layouts.app>
