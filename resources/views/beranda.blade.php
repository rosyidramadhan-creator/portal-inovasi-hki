<x-layouts.app title="Beranda — Portal Pusat Inovasi & HKI" active="beranda">
    <section id="beranda" class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 py-8 lg:py-16 flex flex-col lg:grid lg:grid-cols-12 lg:gap-10 lg:items-center gap-6">
            <div class="lg:col-span-6 flex flex-col gap-5 lg:gap-6">
                <div class="inline-flex items-center gap-1.5 lg:gap-2 self-start px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container">
                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">verified_user</span>
                    <span class="lg:hidden text-label-sm font-label">Riset &amp; Hilirisasi Kampus</span>
                    <span class="hidden lg:inline text-label-md font-label">Lembaga Penelitian &amp; Hilirisasi Kampus</span>
                </div>
                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    Mendorong Riset dan Perlindungan Inovasi Kampus
                </h1>
                <p class="text-light-on-surface-variant text-pretty lg:max-w-prose">
                    <span class="lg:hidden text-body-md">Layanan terpadu pendaftaran Paten, Hak Cipta, Desain Industri, dan Merek untuk sivitas akademika serta mitra industri.</span>
                    <span class="hidden lg:inline text-body-lg">Pusat Inovasi dan HKI memfasilitasi pendaftaran Paten, Hak Cipta, Desain Industri, dan Merek bagi dosen serta mahasiswa untuk mempercepat hilirisasi karya ke mitra industri.</span>
                </p>
                <div class="flex flex-col lg:flex-row lg:flex-wrap items-stretch lg:items-center gap-3 lg:gap-4 lg:pt-2">
                    <a href="{{ Route::has('katalog') ? route('katalog') : url('/#katalog') }}"
                       class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-4 lg:px-5 py-3 rounded bg-light-secondary text-light-on-secondary hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary transition-colors duration-state-change ease-state-change whitespace-nowrap text-label-lg font-label">
                        <span>Jelajahi Katalog Inovasi</span>
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="mailto:hki@inovasi.univ-nusantara.ac.id"
                       class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-4 lg:px-5 py-3 rounded bg-light-surface text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary transition-colors duration-state-change ease-state-change text-label-lg font-label">
                        <span>Ajukan Konsultasi HKI</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-6 min-w-0">
                <div class="rounded-md lg:rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container">
                    <img src="{{ asset('images/riset-lab-kampus.jpg') }}"
                         alt="Suasana riset dan inovasi teknologi modern di laboratorium kampus"
                         class="w-full aspect-[16/9] object-cover">
                </div>
            </div>
        </div>
    </section>

    <section aria-label="Statistik ringkas" class="max-w-7xl mx-auto px-4 lg:px-6 py-8 lg:py-12">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-6 items-stretch">
            <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3 h-full">
                <div class="hidden lg:flex items-center justify-between">
                    <span class="text-label-md font-label text-light-on-surface-variant">Total Inovasi</span>
                    <span class="w-9 h-9 rounded bg-light-primary-container text-light-on-primary-container inline-flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">lightbulb</span>
                    </span>
                </div>
                <span class="lg:hidden text-label-sm font-label text-light-on-surface-variant">Total Inovasi</span>
                <div>
                    <p class="font-headline text-headline-md lg:font-display lg:text-display-lg-mobile text-light-on-surface tabular-nums">{{ number_format($stats['total'], 0, ',', '.') }}</p>
                    <p class="hidden lg:block text-body-sm text-light-on-surface-variant mt-1">Karya riset lintas fakultas</p>
                </div>
            </article>

            <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3 h-full">
                <div class="hidden lg:flex items-center justify-between">
                    <span class="text-label-md font-label text-light-on-surface-variant">HKI Terdaftar</span>
                    <span class="w-9 h-9 rounded bg-light-terdaftar-container text-light-on-terdaftar-container inline-flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">verified</span>
                    </span>
                </div>
                <span class="lg:hidden text-label-sm font-label text-light-on-surface-variant">HKI Terdaftar</span>
                <div>
                    <p class="font-headline text-headline-md lg:font-display lg:text-display-lg-mobile text-light-terdaftar lg:text-light-on-surface tabular-nums">{{ number_format($stats['terdaftar'], 0, ',', '.') }}</p>
                    <p class="hidden lg:block text-body-sm text-light-on-surface-variant mt-1">Sertifikat resmi DJKI terbit</p>
                </div>
            </article>

            <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3 h-full">
                <div class="hidden lg:flex items-center justify-between">
                    <span class="text-label-md font-label text-light-on-surface-variant">Dalam Proses</span>
                    <span class="w-9 h-9 rounded bg-light-proses-container text-light-on-proses-container inline-flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">pending_actions</span>
                    </span>
                </div>
                <span class="lg:hidden text-label-sm font-label text-light-on-surface-variant">Dalam Proses</span>
                <div>
                    <p class="font-headline text-headline-md lg:font-display lg:text-display-lg-mobile text-light-proses lg:text-light-on-surface tabular-nums">{{ number_format($stats['proses'], 0, ',', '.') }}</p>
                    <p class="hidden lg:block text-body-sm text-light-on-surface-variant mt-1">Pemeriksaan substantif berjalan</p>
                </div>
            </article>

            <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-6 flex flex-col gap-1.5 lg:gap-3 h-full">
                <div class="hidden lg:flex items-center justify-between">
                    <span class="text-label-md font-label text-light-on-surface-variant">Mitra Industri</span>
                    <span class="w-9 h-9 rounded bg-light-diajukan-container text-light-on-diajukan-container inline-flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">handshake</span>
                    </span>
                </div>
                <span class="lg:hidden text-label-sm font-label text-light-on-surface-variant">Mitra Industri</span>
                <div>
                    <p class="font-headline text-headline-md lg:font-display lg:text-display-lg-mobile text-light-diajukan lg:text-light-on-surface tabular-nums">{{ number_format($stats['mitra'], 0, ',', '.') }}</p>
                    <p class="hidden lg:block text-body-sm text-light-on-surface-variant mt-1">Lisensi &amp; kolaborasi komersial</p>
                </div>
            </article>
        </div>
    </section>

    <section id="profil" class="bg-light-surface border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 lg:px-6 py-8 lg:py-14 flex flex-col lg:grid lg:grid-cols-12 lg:gap-10 lg:items-center gap-5 lg:gap-10">
            <h2 class="lg:hidden font-headline text-headline-md text-light-on-surface">Sambutan Kepala Pusat</h2>

            <div class="lg:col-span-4 flex flex-col gap-4">
                <div class="flex items-center gap-4 lg:flex-col lg:items-stretch">
                    <div class="w-16 h-16 lg:w-full lg:aspect-square rounded-md lg:rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container shrink-0">
                        <img src="{{ asset('images/kepala-pusat-inovasi.jpg') }}"
                             alt="Prof. Dr. Ir. Hendra Wijaya, M.Sc., Kepala Pusat Inovasi dan HKI"
                             class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-title text-title-md text-light-on-surface">
                            <span class="lg:hidden">Prof. Dr. Ir. Hendra Wijaya</span>
                            <span class="hidden lg:inline">Prof. Dr. Ir. Hendra Wijaya, M.Sc.</span>
                        </h3>
                        <p class="text-body-sm text-light-on-surface-variant">Kepala Pusat Inovasi &amp; HKI</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-5 lg:gap-6 min-w-0">
                <div class="hidden lg:flex flex-col gap-3">
                    <h2 class="font-headline text-headline-lg text-light-on-surface">Sambutan Kepala Pusat &amp; Visi-Misi</h2>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                        “Setiap hasil penelitian di lingkungan perguruan tinggi memiliki potensi nyata untuk menjawab tantangan masyarakat dan industri. Melalui layanan pendampingan HKI yang terstruktur, kami berkomitmen menjaga hak moral dan ekonomi para inventor kampus.”
                    </p>
                </div>
                <p class="lg:hidden text-body-md text-light-on-surface-variant text-pretty">
                    “Melalui layanan pendampingan HKI yang terstruktur, kami berkomitmen menjaga hak moral dan ekonomi para inventor kampus serta mempercepat adopsi teknologi ke industri.”
                </p>

                <div class="lg:hidden p-4 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1.5">
                    <span class="text-label-md font-label text-light-primary">Visi &amp; Misi</span>
                    <p class="text-body-sm text-light-on-surface-variant">Menjadi pusat unggulan pengelolaan kekayaan intelektual dan komersialisasi inovasi riset perguruan tinggi.</p>
                </div>

                <div class="hidden lg:grid grid-cols-2 gap-6 pt-2">
                    <div class="p-5 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2">
                        <h3 class="font-title text-title-md text-light-primary">Visi</h3>
                        <p class="text-body-md text-light-on-surface-variant">
                            Menjadi pusat unggulan pengelolaan kekayaan intelektual dan komersialisasi inovasi berbasis riset perguruan tinggi yang berdaya saing nasional.
                        </p>
                    </div>
                    <div class="p-5 rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2">
                        <h3 class="font-title text-title-md text-light-primary">Misi Utama</h3>
                        <ul class="flex flex-col gap-1.5 text-body-md text-light-on-surface-variant list-disc pl-4">
                            <li>Mempercepat pendaftaran Paten, Hak Cipta, dan Desain Industri.</li>
                            <li>Menghubungkan prototipe siap pakai dengan mitra industri strategis.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="katalog" class="max-w-7xl mx-auto px-4 lg:px-6 py-8 lg:py-14 flex flex-col gap-5 lg:gap-8">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div class="flex flex-col gap-1 lg:gap-2">
                <h2 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface">
                    <span class="lg:hidden">Inovasi Terbaru</span>
                    <span class="hidden lg:inline">Preview Katalog Inovasi Terbaru</span>
                </h2>
                <p class="lg:hidden text-body-sm text-light-on-surface-variant">Karya riset kampus beserta status perlindungan HKI.</p>
                <p class="hidden lg:block text-body-md text-light-on-surface-variant">Karya inovasi terpilih dari sivitas akademika beserta status perlindungan HKI terkini.</p>
            </div>
            <a href="{{ Route::has('katalog') ? route('katalog') : url('/#katalog') }}"
               class="hidden lg:inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-surface text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change shrink-0">
                <span class="text-label-lg font-label">Lihat Semua Inovasi</span>
                <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        @if ($featuredInnovations->isNotEmpty())
            <div class="flex flex-col lg:grid lg:grid-cols-3 gap-4 lg:gap-6 items-stretch">
                @foreach ($featuredInnovations as $innovation)
                    <x-innovation-card :innovation="$innovation" />
                @endforeach
            </div>
        @else
            <div class="bg-light-surface border border-light-outline-variant rounded-md p-6 text-body-md text-light-on-surface-variant">
                Belum ada inovasi yang ditampilkan. Data inovasi akan muncul setelah ditambahkan melalui dashboard admin.
            </div>
        @endif

        <a href="{{ Route::has('katalog') ? route('katalog') : url('/#katalog') }}"
           class="lg:hidden w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-surface text-light-primary border border-light-outline-variant text-label-lg font-label">
            <span>Lihat Semua Inovasi</span>
            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
        </a>
    </section>

    <section id="berita" class="bg-light-surface border-y border-light-outline-variant">
        <div class="hidden lg:grid max-w-7xl mx-auto px-6 py-14 grid-cols-12 gap-8">
            <div class="col-span-7 flex flex-col gap-5">
                <h2 class="font-headline text-headline-md text-light-on-surface">Berita Terbaru</h2>
                <div class="grid grid-cols-2 gap-5">
                    <a href="{{ url('/#berita') }}" class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-5 flex flex-col gap-2 hover:border-light-secondary transition-colors duration-state-change">
                        <span class="text-body-sm text-light-outline">18 Mei 2026</span>
                        <h3 class="font-title text-title-md text-light-on-surface">Penandatanganan Lisensi Paten Sensor Akuakultur dengan Mitra Nasional</h3>
                        <p class="text-body-md text-light-on-surface-variant">Inovasi Fakultas Teknik resmi diproduksi massal untuk petambak di wilayah pesisir utara.</p>
                    </a>
                    <a href="{{ url('/#berita') }}" class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-5 flex flex-col gap-2 hover:border-light-secondary transition-colors duration-state-change">
                        <span class="text-body-sm text-light-outline">09 Mei 2026</span>
                        <h3 class="font-title text-title-md text-light-on-surface">Lokakarya Penyusunan Dokumen Spesifikasi Paten untuk Peneliti Muda</h3>
                        <p class="text-body-md text-light-on-surface-variant">Sebanyak 85 dosen dan mahasiswa mengikuti bimbingan teknis penulisan klaim paten.</p>
                    </a>
                </div>
            </div>

            <div class="col-span-5 flex flex-col gap-5">
                <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman Penting</h2>
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                    <div class="p-4 flex flex-col gap-1">
                        <span class="text-label-sm font-label text-light-secondary">14 Mei 2026</span>
                        <p class="font-title text-title-md text-light-on-surface">Pembukaan Hibah Pengajuan Paten &amp; Hak Cipta Gelombang II</p>
                    </div>
                    <div class="p-4 flex flex-col gap-1">
                        <span class="text-label-sm font-label text-light-secondary">02 Mei 2026</span>
                        <p class="font-title text-title-md text-light-on-surface">Jadwal Klinik Konsultasi HKI Tatap Muka Periode Mei–Juni 2026</p>
                    </div>
                    <div class="p-4 flex flex-col gap-1">
                        <span class="text-label-sm font-label text-light-secondary">25 April 2026</span>
                        <p class="font-title text-title-md text-light-on-surface">Pemutakhiran Data Inventor untuk Pelaporan Kinerja Riset Semester Genap</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:hidden px-4 py-8 flex flex-col gap-5">
            <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman &amp; Fasilitas</h2>
            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                <div class="p-4 flex flex-col gap-1">
                    <span class="text-label-sm font-label text-light-secondary">14 Mei 2026</span>
                    <p class="font-title text-title-md text-light-on-surface">Pembukaan Hibah Pengajuan Paten &amp; Hak Cipta Gelombang II</p>
                </div>
                <div class="p-4 flex flex-col gap-1">
                    <span class="text-label-sm font-label text-light-secondary">02 Mei 2026</span>
                    <p class="font-title text-title-md text-light-on-surface">Jadwal Klinik Konsultasi HKI Periode Mei–Juni 2026</p>
                </div>
            </div>
        </div>
    </section>

    <section id="fasilitas" class="max-w-7xl mx-auto px-4 lg:px-6 py-8 lg:py-14 flex flex-col gap-6 lg:gap-10">
        <div class="hidden lg:flex flex-col gap-4">
            <h2 class="font-headline text-headline-md text-light-on-surface">Program Studi Kontributor</h2>
            <div class="flex flex-wrap items-center gap-3">
                @foreach (['Teknik Elektro', 'Teknik Informatika', 'Teknologi Pertanian', 'Teknik Mesin', 'Farmasi', 'Desain Produk'] as $program)
                    <span class="px-4 py-2 rounded bg-light-surface border border-light-outline-variant text-label-lg font-label text-light-on-surface">{{ $program }}</span>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col gap-3 lg:gap-5">
            <h2 class="hidden lg:block font-headline text-headline-md text-light-on-surface">Fasilitas Layanan Inovasi</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 lg:gap-6 items-stretch">
                <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-6 flex items-center lg:items-start gap-3 lg:gap-4 h-full order-2 lg:order-1">
                    <span class="w-10 h-10 lg:w-11 lg:h-11 rounded bg-light-primary-container text-light-on-primary-container inline-flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px] lg:text-[22px]" aria-hidden="true">rocket_launch</span>
                    </span>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-title text-title-md text-light-on-surface">
                            <span class="lg:hidden">Ruang Inkubasi</span>
                            <span class="hidden lg:inline">Ruang Inkubasi Bisnis</span>
                        </h3>
                        <p class="text-body-sm lg:text-body-md text-light-on-surface-variant">
                            <span class="lg:hidden">Pendampingan hilirisasi &amp; startup kampus</span>
                            <span class="hidden lg:inline">Ruang kerja bersama dan pendampingan bisnis bagi startup binaan berbasis riset kampus.</span>
                        </p>
                    </div>
                </article>

                <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-6 flex items-center lg:items-start gap-3 lg:gap-4 h-full order-1 lg:order-2">
                    <span class="w-10 h-10 lg:w-11 lg:h-11 rounded bg-light-primary-container text-light-on-primary-container inline-flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">gavel</span>
                    </span>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-title text-title-md text-light-on-surface">Klinik HKI</h3>
                        <p class="text-body-sm lg:text-body-md text-light-on-surface-variant">
                            <span class="lg:hidden">Penelusuran paten &amp; pengajuan DJKI</span>
                            <span class="hidden lg:inline">Layanan penelusuran paten, penyusunan deskripsi invensi, dan pengajuan sertifikat DJKI.</span>
                        </p>
                    </div>
                </article>

                <article class="hidden lg:flex bg-light-surface border border-light-outline-variant rounded-md p-6 items-start gap-4 h-full order-3">
                    <span class="w-11 h-11 rounded bg-light-primary-container text-light-on-primary-container inline-flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">precision_manufacturing</span>
                    </span>
                    <div class="flex flex-col gap-1">
                        <h3 class="font-title text-title-md text-light-on-surface">Lab Prototyping</h3>
                        <p class="text-body-md text-light-on-surface-variant">Fasilitas fabrikasi 3D printing, CNC, dan pengujian perangkat keras sebelum uji lapangan.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
</x-layouts.app>
