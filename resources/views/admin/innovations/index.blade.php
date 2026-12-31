<x-layouts.admin title="Kelola Inovasi" :heading="'Kelola Inovasi & Status HKI'" active="inovasi" :innovation-count="$stats['total']">
    <section class="flex flex-col gap-3 lg:hidden">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg-mobile text-light-on-surface">Kelola Inovasi</h1>
            <p class="text-body-sm text-light-on-surface-variant">Manajemen data inovasi dan status perlindungan HKI.</p>
        </div>
        <a href="{{ route('admin.innovations.create') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary text-label-lg font-label">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">add</span>
            <span>Tambah Inovasi</span>
        </a>
    </section>

    <section id="ringkasan" aria-label="Ringkasan Data HKI" class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5">
        <article class="bg-light-surface border border-light-outline-variant rounded-md p-3.5 lg:p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-1 lg:gap-3">
            <div class="flex flex-col gap-1">
                <span class="text-label-sm lg:text-label-md font-label text-light-on-surface-variant">Total Inovasi</span>
                <span class="font-display lg:font-headline text-display-lg-mobile lg:text-headline-lg text-light-on-surface tabular-nums">{{ $stats['total'] }}</span>
            </div>
            <span class="hidden lg:inline-flex w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container items-center justify-center shrink-0">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">inventory_2</span>
            </span>
        </article>
        <article class="bg-light-surface border border-light-outline-variant rounded-md p-3.5 lg:p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-1 lg:gap-3">
            <div class="flex flex-col gap-1">
                <span class="text-label-sm lg:text-label-md font-label text-light-on-surface-variant">HKI Terdaftar</span>
                <span class="font-display lg:font-headline text-display-lg-mobile lg:text-headline-lg text-light-on-terdaftar-container tabular-nums">{{ $stats['terdaftar'] }}</span>
            </div>
            <span class="hidden lg:inline-flex w-10 h-10 rounded bg-light-terdaftar-container text-light-on-terdaftar-container items-center justify-center shrink-0">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">verified</span>
            </span>
        </article>
        <article class="bg-light-surface border border-light-outline-variant rounded-md p-3.5 lg:p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-1 lg:gap-3">
            <div class="flex flex-col gap-1">
                <span class="text-label-sm lg:text-label-md font-label text-light-on-surface-variant">Dalam Proses</span>
                <span class="font-display lg:font-headline text-display-lg-mobile lg:text-headline-lg text-light-on-proses-container tabular-nums">{{ $stats['proses'] }}</span>
            </div>
            <span class="hidden lg:inline-flex w-10 h-10 rounded bg-light-proses-container text-light-on-proses-container items-center justify-center shrink-0">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">pending_actions</span>
            </span>
        </article>
        <article class="bg-light-surface border border-light-outline-variant rounded-md p-3.5 lg:p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-1 lg:gap-3">
            <div class="flex flex-col gap-1">
                <span class="text-label-sm lg:text-label-md font-label text-light-on-surface-variant">Diajukan</span>
                <span class="font-display lg:font-headline text-display-lg-mobile lg:text-headline-lg text-light-on-diajukan-container tabular-nums">{{ $stats['diajukan'] }}</span>
            </div>
            <span class="hidden lg:inline-flex w-10 h-10 rounded bg-light-diajukan-container text-light-on-diajukan-container items-center justify-center shrink-0">
                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">upload_file</span>
            </span>
        </article>
    </section>

    <section id="kelola-inovasi" class="bg-light-surface border border-light-outline-variant rounded-md p-4 lg:p-5 flex flex-col lg:flex-row lg:flex-wrap lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('admin.innovations.index') }}" class="flex flex-col lg:flex-row lg:flex-wrap lg:items-center gap-3 flex-1 min-w-0">
            <div class="relative flex-1 min-w-0 lg:min-w-[240px] lg:max-w-md">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-light-outline" style="font-size: 20px;" aria-hidden="true">search</span>
                <input id="admin-search" name="q" type="search" value="{{ $filters['q'] }}" aria-label="Cari inovasi"
                       placeholder="Cari judul, inventor, atau no. registrasi..."
                       class="w-full pl-10 pr-4 py-2 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            </div>
            <select id="admin-filter-jenis" name="ip_type" aria-label="Filter Jenis HKI" class="w-full lg:w-auto px-3.5 py-2 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                <option value="">Semua Jenis HKI</option>
                @foreach ($ipTypes as $type)
                    <option value="{{ $type }}" @selected($filters['ip_type'] === $type)>{{ $type }}</option>
                @endforeach
            </select>
            <select id="admin-filter-status" name="ip_status" aria-label="Filter Status HKI" class="w-full lg:w-auto px-3.5 py-2 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                <option value="">Semua Status</option>
                @foreach ($ipStatuses as $status)
                    <option value="{{ $status }}" @selected($filters['ip_status'] === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low text-label-md font-label">Filter</button>
                @if ($filters['q'] !== '' || $filters['ip_type'] || $filters['ip_status'])
                    <a href="{{ route('admin.innovations.index') }}" class="text-label-md font-label text-light-secondary hover:text-light-primary">Reset</a>
                @endif
            </div>
        </form>

        <a href="{{ route('admin.innovations.create') }}" class="hidden lg:inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary hover:bg-light-primary transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">add</span>
            <span class="text-label-lg font-label">Tambah Inovasi</span>
        </a>
    </section>

    <section aria-label="Tabel Data Inovasi" class="hidden lg:block">
        <div class="w-full overflow-x-auto bg-light-surface border border-light-outline-variant rounded-md">
            <table class="w-full text-left border-collapse min-w-[860px]">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3.5"><span class="text-label-md font-label text-light-on-surface-variant">No. Registrasi</span></th>
                        <th scope="col" class="px-4 py-3.5"><span class="text-label-md font-label text-light-on-surface-variant">Judul Inovasi</span></th>
                        <th scope="col" class="px-4 py-3.5"><span class="text-label-md font-label text-light-on-surface-variant">Inventor</span></th>
                        <th scope="col" class="px-4 py-3.5"><span class="text-label-md font-label text-light-on-surface-variant">Jenis HKI</span></th>
                        <th scope="col" class="px-4 py-3.5"><span class="text-label-md font-label text-light-on-surface-variant">Status HKI</span></th>
                        <th scope="col" class="px-4 py-3.5 text-right"><span class="text-label-md font-label text-light-on-surface-variant">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($innovations as $innovation)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="font-mono text-mono-md text-light-primary">{{ $innovation->registration_number ?? '—' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col">
                                    <span class="font-title text-title-md text-light-on-surface">{{ $innovation->title }}</span>
                                    <span class="text-body-sm text-light-on-surface-variant">{{ $innovation->study_program }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="text-body-md text-light-on-surface-variant">{{ $innovation->inventor_name }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-sm bg-light-surface-container text-light-on-surface-variant text-label-sm font-label">{{ $innovation->ip_type }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <x-status-badge :status="$innovation->ip_status" />
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.innovations.edit', $innovation) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-primary-container/40 transition-colors duration-state-change">
                                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">edit</span>
                                        <span class="text-label-md font-label">Edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.innovations.destroy', $innovation) }}" onsubmit="return confirm('Hapus data inovasi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-light-outline-variant bg-light-error-container/50 text-light-on-error-container hover:bg-light-error-container transition-colors duration-state-change">
                                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">delete</span>
                                            <span class="text-label-md font-label">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-body-md text-light-on-surface-variant">Belum ada data inovasi yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="flex lg:hidden flex-col gap-3" aria-label="Daftar Data Inovasi">
        @forelse ($innovations as $innovation)
            <article class="bg-light-surface border border-light-outline-variant rounded-md p-4 flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-mono-md text-light-primary truncate">{{ $innovation->registration_number ?? '—' }}</span>
                    <x-status-badge :status="$innovation->ip_status" />
                </div>
                <div class="flex flex-col gap-1">
                    <h2 class="font-title text-title-md text-light-on-surface">{{ $innovation->title }}</h2>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $innovation->ip_type }} • {{ $innovation->inventor_name }}</p>
                    <p class="text-body-sm text-light-on-surface-variant">{{ $innovation->study_program }}</p>
                </div>
                <div class="pt-2.5 border-t border-light-outline-variant grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.innovations.edit', $innovation) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-light-outline-variant bg-light-surface text-light-primary text-label-md font-label">
                        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">edit</span>
                        <span>Edit</span>
                    </a>
                    <form method="POST" action="{{ route('admin.innovations.destroy', $innovation) }}" onsubmit="return confirm('Hapus data inovasi ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-light-outline-variant bg-light-error-container/50 text-light-on-error-container text-label-md font-label">
                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">delete</span>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="bg-light-surface border border-light-outline-variant rounded-md p-6 text-center text-body-md text-light-on-surface-variant">Belum ada data inovasi yang sesuai filter.</div>
        @endforelse
    </section>

    <div class="mt-1">
        <div class="flex items-center justify-between gap-4 mb-3">
            <span class="text-body-sm text-light-on-surface-variant tabular-nums">
                @if ($innovations->total() > 0)
                    Menampilkan {{ $innovations->firstItem() }}–{{ $innovations->lastItem() }} dari {{ $innovations->total() }} entri inovasi
                @else
                    Menampilkan 0 entri inovasi
                @endif
            </span>
        </div>
        <x-pagination :paginator="$innovations" />
    </div>
</x-layouts.admin>
