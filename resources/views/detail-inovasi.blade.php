<x-layouts.app title="{{ $innovation->title }}" active="katalog">
    @php
        $submissionDate = $innovation->submission_date?->translatedFormat('d F Y') ?? '—';
        $licenseUrl = 'mailto:hki@inovasi.univ-nusantara.ac.id?subject='.rawurlencode('Permohonan Lisensi / Kemitraan: '.$innovation->title);
        $contactUrl = 'mailto:hki@inovasi.univ-nusantara.ac.id?subject='.rawurlencode('Pertanyaan Terkait Inventor: '.$innovation->title);
    @endphp

    <div class="max-w-7xl w-full mx-auto px-4 lg:px-6 py-6 lg:py-10 flex flex-col gap-6 lg:gap-10">
        <nav aria-label="Breadcrumb" class="text-body-sm text-light-on-surface-variant">
            <a href="{{ route('katalog') }}" class="lg:hidden inline-flex items-center gap-1 text-light-secondary hover:text-light-primary font-semibold">
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Katalog</span>
            </a>
            <div class="hidden lg:flex items-center gap-2 min-w-0">
                <a href="{{ route('katalog') }}" class="inline-flex items-center gap-1 text-light-secondary hover:text-light-primary font-semibold shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_back</span>
                    <span>Katalog Inovasi</span>
                </a>
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-surface truncate">{{ $innovation->title }}</span>
            </div>
        </nav>

        <section class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden flex flex-col lg:grid lg:grid-cols-12 lg:gap-10 lg:items-start lg:p-8">
            <div class="lg:col-span-6 min-w-0">
                <div class="overflow-hidden border-b lg:border border-light-outline-variant bg-light-surface-container rounded-md">
                    <img src="{{ asset($innovation->thumbnail ?: 'images/riset-lab-kampus.jpg') }}"
                         alt="{{ $innovation->title }}"
                         class="w-full aspect-[16/9] object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 min-w-0 flex flex-col gap-4 lg:gap-5 p-4 lg:p-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 lg:px-3 lg:py-1 rounded-sm bg-light-surface-container text-light-on-surface-variant text-label-sm font-label">{{ $innovation->ip_type }}</span>
                    <x-status-badge :status="$innovation->ip_status" />
                </div>

                <h1 class="font-headline text-headline-md lg:text-headline-lg text-light-on-surface text-balance break-words">{{ $innovation->title }}</h1>

                <dl class="flex flex-col lg:grid lg:grid-cols-2 gap-3 lg:gap-4 py-3 lg:py-4 border-y border-light-outline-variant">
                    <div class="flex justify-between gap-2 lg:flex-col lg:gap-1 min-w-0">
                        <dt class="text-label-sm font-label text-light-on-surface-variant shrink-0">Nama Inventor</dt>
                        <dd class="text-body-sm lg:text-body-md text-light-on-surface text-right lg:text-left break-words">{{ $innovation->inventor_name }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 lg:flex-col lg:gap-1 min-w-0">
                        <dt class="text-label-sm font-label text-light-on-surface-variant shrink-0">Program Studi</dt>
                        <dd class="text-body-sm lg:text-body-md text-light-on-surface text-right lg:text-left break-words">{{ $innovation->study_program }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 lg:flex-col lg:gap-1 min-w-0">
                        <dt class="text-label-sm font-label text-light-on-surface-variant shrink-0">No. Sertifikat / Permohonan</dt>
                        <dd class="font-mono text-mono-md text-light-primary text-right lg:text-left break-all">{{ $innovation->registration_number ?? 'Belum ada nomor' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 lg:flex-col lg:gap-1 min-w-0">
                        <dt class="text-label-sm font-label text-light-on-surface-variant shrink-0">Tanggal Pengajuan</dt>
                        <dd class="text-body-sm lg:text-body-md text-light-on-surface text-right lg:text-left tabular-nums">{{ $submissionDate }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col lg:flex-row lg:flex-wrap items-center gap-2.5 lg:gap-3 lg:pt-1">
                    <a href="{{ $licenseUrl }}"
                       class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-4 lg:px-5 py-2.5 rounded bg-light-secondary text-light-on-secondary hover:bg-light-primary text-label-lg font-label transition-colors duration-state-change whitespace-nowrap">
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">handshake</span>
                        <span>Ajukan Lisensi / Kemitraan</span>
                    </a>
                    <a href="{{ $contactUrl }}"
                       class="w-full lg:w-auto inline-flex items-center justify-center gap-2 px-4 lg:px-5 py-2.5 rounded bg-light-surface text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low text-label-lg font-label transition-colors duration-state-change whitespace-nowrap">
                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">mail</span>
                        <span>Hubungi Inventor</span>
                    </a>
                </div>
            </div>
        </section>

        <section x-data="{ tab: 'deskripsi' }" class="bg-light-surface border border-light-outline-variant rounded-md overflow-hidden">
            <div role="tablist" aria-label="Informasi detail inovasi" class="flex items-center border-b border-light-outline-variant px-4 lg:px-6 bg-light-surface-container-low gap-5 lg:gap-6 overflow-x-auto">
                <button type="button" role="tab" x-on:click="tab = 'deskripsi'"
                        x-bind:aria-selected="tab === 'deskripsi' ? 'true' : 'false'"
                        x-bind:class="tab === 'deskripsi' ? 'border-light-secondary text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary'"
                        class="py-3 lg:py-4 border-b-2 text-label-md lg:text-label-lg font-label shrink-0 whitespace-nowrap">
                    <span class="hidden lg:inline">Deskripsi Lengkap</span><span class="lg:hidden">Deskripsi</span>
                </button>
                <button type="button" role="tab" x-on:click="tab = 'manfaat'"
                        x-bind:aria-selected="tab === 'manfaat' ? 'true' : 'false'"
                        x-bind:class="tab === 'manfaat' ? 'border-light-secondary text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary'"
                        class="py-3 lg:py-4 border-b-2 text-label-md lg:text-label-lg font-label shrink-0 whitespace-nowrap">
                    <span class="hidden lg:inline">Manfaat Inovasi</span><span class="lg:hidden">Manfaat</span>
                </button>
                <button type="button" role="tab" x-on:click="tab = 'spesifikasi'"
                        x-bind:aria-selected="tab === 'spesifikasi' ? 'true' : 'false'"
                        x-bind:class="tab === 'spesifikasi' ? 'border-light-secondary text-light-primary' : 'border-transparent text-light-on-surface-variant hover:text-light-primary'"
                        class="py-3 lg:py-4 border-b-2 text-label-md lg:text-label-lg font-label shrink-0 whitespace-nowrap">
                    <span class="hidden lg:inline">Spesifikasi Teknis</span><span class="lg:hidden">Spesifikasi</span>
                </button>
            </div>

            <div x-show="tab === 'deskripsi'" x-cloak role="tabpanel" class="p-4 lg:p-8 flex flex-col gap-3 lg:gap-4 max-w-prose">
                <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface">Ringkasan Invensi</h2>
                @forelse ($sections['deskripsi'] as $paragraph)
                    <p class="text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty">{{ $paragraph }}</p>
                @empty
                    <p class="text-body-md lg:text-body-lg text-light-on-surface-variant">Deskripsi inovasi belum tersedia.</p>
                @endforelse
            </div>

            <div x-show="tab === 'manfaat'" x-cloak role="tabpanel" class="p-4 lg:p-8 flex flex-col gap-3 lg:gap-4 max-w-prose">
                <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface">Manfaat &amp; Dampak Industri</h2>
                <ul class="flex flex-col gap-1.5 lg:gap-2 text-body-md lg:text-body-lg text-light-on-surface-variant list-disc pl-4 lg:pl-5">
                    @forelse ($sections['manfaat'] as $point)
                        <li>{{ $point }}</li>
                    @empty
                        <li>Informasi manfaat belum tersedia; silakan hubungi Pusat Inovasi &amp; HKI untuk keterangan lebih lanjut.</li>
                    @endforelse
                </ul>
            </div>

            <div x-show="tab === 'spesifikasi'" x-cloak role="tabpanel" class="p-4 lg:p-8 flex flex-col gap-3 lg:gap-4 max-w-prose">
                <h2 class="font-title text-title-md lg:text-title-lg text-light-on-surface">Spesifikasi Teknis Utama</h2>
                <ul class="flex flex-col gap-1.5 lg:gap-2 text-body-md lg:text-body-lg text-light-on-surface-variant list-disc pl-4 lg:pl-5">
                    @forelse ($sections['spesifikasi'] as $point)
                        <li>{{ $point }}</li>
                    @empty
                        <li>Informasi spesifikasi teknis belum tersedia; silakan hubungi Pusat Inovasi &amp; HKI untuk keterangan lebih lanjut.</li>
                    @endforelse
                </ul>
            </div>
        </section>

        @if ($relatedInnovations->isNotEmpty())
            <section class="flex flex-col gap-4 lg:gap-6 pt-2 lg:pt-4">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Inovasi Terkait</h2>
                    <a href="{{ route('katalog') }}" class="text-label-md font-label text-light-secondary hover:text-light-primary shrink-0">Lihat Semua</a>
                </div>
                <div class="flex flex-col lg:grid lg:grid-cols-3 gap-4 lg:gap-6 items-stretch">
                    @foreach ($relatedInnovations as $related)
                        <x-innovation-card :innovation="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
