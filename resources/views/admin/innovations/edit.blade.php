<x-layouts.admin title="Edit Inovasi" heading="Edit Data Inovasi" active="inovasi" :innovation-count="\App\Models\Innovation::count()">
    <div class="max-w-3xl w-full">
        <div class="mb-4">
            <a href="{{ route('admin.innovations.index') }}" class="inline-flex items-center gap-1.5 text-label-md font-label text-light-secondary hover:text-light-primary">
                <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Inovasi</span>
            </a>
        </div>

        <section class="bg-light-surface border border-light-outline-variant rounded-md p-5 lg:p-6 flex flex-col gap-5">
            <div class="flex flex-col gap-1 pb-4 border-b border-light-outline-variant">
                <h2 class="font-title text-title-lg text-light-on-surface">Edit Data Inovasi</h2>
                <p class="text-body-md text-light-on-surface-variant">Perbarui informasi inovasi dan status HKI. Perubahan akan tampil di portal publik.</p>
            </div>

            <form method="POST" action="{{ route('admin.innovations.update', $innovation) }}" class="flex flex-col gap-4">
                @csrf
                @method('PUT')
                @include('admin.innovations._form', ['innovation' => $innovation])
            </form>
        </section>
    </div>
</x-layouts.admin>
