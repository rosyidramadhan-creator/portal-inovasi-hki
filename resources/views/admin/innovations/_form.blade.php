@php $isEdit = isset($innovation); @endphp

<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-1.5">
        <label for="title" class="text-label-md font-label text-light-on-surface">Judul Inovasi <span class="text-light-error">*</span></label>
        <input id="title" name="title" type="text" required value="{{ old('title', $innovation->title ?? '') }}"
               placeholder="Masukkan judul karya inovasi..."
               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
        @error('title') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="inventor_name" class="text-label-md font-label text-light-on-surface">Nama Inventor <span class="text-light-error">*</span></label>
            <input id="inventor_name" name="inventor_name" type="text" required value="{{ old('inventor_name', $innovation->inventor_name ?? '') }}"
                   placeholder="Nama lengkap & gelar"
                   class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            @error('inventor_name') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="study_program" class="text-label-md font-label text-light-on-surface">Program Studi <span class="text-light-error">*</span></label>
            <input id="study_program" name="study_program" type="text" required value="{{ old('study_program', $innovation->study_program ?? '') }}"
                   placeholder="Contoh: Teknik Informatika"
                   class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            @error('study_program') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="ip_type" class="text-label-md font-label text-light-on-surface">Jenis HKI <span class="text-light-error">*</span></label>
            <select id="ip_type" name="ip_type" required class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                <option value="" disabled @selected(old('ip_type', $innovation->ip_type ?? '') === '')>Pilih jenis HKI</option>
                @foreach ($ipTypes as $type)
                    <option value="{{ $type }}" @selected(old('ip_type', $innovation->ip_type ?? '') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('ip_type') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="ip_status" class="text-label-md font-label text-light-on-surface">Status HKI <span class="text-light-error">*</span></label>
            <select id="ip_status" name="ip_status" required class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
                <option value="" disabled @selected(old('ip_status', $innovation->ip_status ?? '') === '')>Pilih status HKI</option>
                @foreach ($ipStatuses as $status)
                    <option value="{{ $status }}" @selected(old('ip_status', $innovation->ip_status ?? '') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('ip_status') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="flex flex-col gap-1.5">
            <label for="registration_number" class="text-label-md font-label text-light-on-surface">No. Registrasi / Permohonan</label>
            <input id="registration_number" name="registration_number" type="text" value="{{ old('registration_number', $innovation->registration_number ?? '') }}"
                   placeholder="Contoh: PAT-2026-00412"
                   class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background font-mono text-mono-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            @error('registration_number') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
        <div class="flex flex-col gap-1.5">
            <label for="submission_date" class="text-label-md font-label text-light-on-surface">Tanggal Pengajuan</label>
            <input id="submission_date" name="submission_date" type="date" value="{{ old('submission_date', isset($innovation) && $innovation->submission_date ? $innovation->submission_date->format('Y-m-d') : '') }}"
                   class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
            @error('submission_date') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="thumbnail" class="text-label-md font-label text-light-on-surface">Path Thumbnail (opsional)</label>
        <input id="thumbnail" name="thumbnail" type="text" value="{{ old('thumbnail', $innovation->thumbnail ?? '') }}"
               placeholder="images/nama-file.jpg"
               class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">
        <p class="text-body-sm text-light-on-surface-variant">Gunakan path relatif di folder <span class="font-mono">public/</span>, contoh: <span class="font-mono">images/riset-lab-kampus.jpg</span>.</p>
        @error('thumbnail') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="description" class="text-label-md font-label text-light-on-surface">Deskripsi / Manfaat / Spesifikasi</label>
        <textarea id="description" name="description" rows="7"
                  placeholder="Tulis deskripsi. Gunakan paragraf 'Manfaat: ...' dan 'Spesifikasi teknis: ...' (pisahkan dengan baris kosong) agar tampil rapi di halaman detail."
                  class="w-full px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-background text-body-md text-light-on-surface focus:border-light-secondary focus:ring-1 focus:ring-light-secondary">{{ old('description', $innovation->description ?? '') }}</textarea>
        @error('description') <p class="text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex flex-col-reverse lg:flex-row items-stretch lg:items-center lg:justify-end gap-3 pt-4 mt-2 border-t border-light-outline-variant">
    <a href="{{ route('admin.innovations.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:bg-light-surface-container-low text-label-lg font-label">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-secondary text-light-on-secondary hover:bg-light-primary text-label-lg font-label transition-colors duration-state-change">
        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">save</span>
        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
    </button>
</div>
