@php
    $footerLinks = [
        ['label' => 'Beranda', 'href' => url('/#beranda')],
        ['label' => 'Katalog Inovasi', 'href' => Route::has('katalog') ? route('katalog') : url('/#katalog')],
        ['label' => 'Berita & Pengumuman', 'href' => url('/#berita')],
        ['label' => 'Fasilitas Layanan', 'href' => url('/#fasilitas')],
    ];
@endphp

<footer class="bg-light-inverse-surface text-light-inverse-on-surface border-t border-light-outline-variant">
    <div class="hidden lg:grid max-w-7xl mx-auto px-6 py-12 grid-cols-12 gap-8">
        <div class="col-span-5 flex flex-col gap-3">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded bg-light-secondary text-light-on-secondary inline-flex items-center justify-center">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">hub</span>
                </span>
                <span class="font-title text-title-md">Pusat Inovasi &amp; HKI</span>
            </div>
            <p class="text-body-md text-light-surface-container-highest max-w-sm">
                Gedung Riset &amp; Inovasi Lantai 2, Jl. Pendidikan Raya No. 28, Kampus Terpadu Universitas Nusantara.
            </p>
        </div>
        <div class="col-span-3 flex flex-col gap-2">
            <h4 class="text-label-lg font-label">Tautan Cepat</h4>
            @foreach ($footerLinks as $link)
                <a href="{{ $link['href'] }}" class="text-body-md text-light-surface-container-highest hover:text-light-on-primary transition-colors duration-state-change">{{ $link['label'] }}</a>
            @endforeach
        </div>
        <div class="col-span-4 flex flex-col gap-2">
            <h4 class="text-label-lg font-label">Kontak Resmi</h4>
            <p class="text-body-md text-light-surface-container-highest">Email: hki@inovasi.univ-nusantara.ac.id</p>
            <p class="text-body-md text-light-surface-container-highest">Telepon: (021) 555-0192 ext. 240</p>
            <p class="text-body-sm text-light-surface-container-highest mt-2">© 2026 Pusat Inovasi &amp; HKI Universitas Nusantara.</p>
        </div>
    </div>

    <div class="lg:hidden px-4 py-8 flex flex-col gap-4">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded bg-light-secondary text-light-on-secondary inline-flex items-center justify-center">
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">hub</span>
            </span>
            <span class="font-title text-title-md">Pusat Inovasi &amp; HKI</span>
        </div>
        <p class="text-body-sm text-light-surface-container-highest">
            Gedung Riset &amp; Inovasi Lt. 2, Kampus Terpadu Universitas Nusantara. Email: hki@inovasi.univ-nusantara.ac.id
        </p>
        <p class="text-body-sm text-light-surface-container-highest">© 2026 Pusat Inovasi &amp; HKI Universitas Nusantara.</p>
    </div>
</footer>
