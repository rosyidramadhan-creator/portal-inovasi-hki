<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Innovation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InnovationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'ip_type' => ['nullable', Rule::in(Innovation::IP_TYPES)],
            'ip_status' => ['nullable', Rule::in(Innovation::IP_STATUSES)],
        ]);

        $q = trim($validated['q'] ?? '');
        $ipType = $validated['ip_type'] ?? null;
        $ipStatus = $validated['ip_status'] ?? null;

        $innovations = Innovation::query()
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.addcslashes($q, '%_\\').'%';
                $query->where(function ($query) use ($term) {
                    $query->where('title', 'like', $term)
                        ->orWhere('inventor_name', 'like', $term)
                        ->orWhere('study_program', 'like', $term)
                        ->orWhere('registration_number', 'like', $term);
                });
            })
            ->when($ipType, fn ($query) => $query->where('ip_type', $ipType))
            ->when($ipStatus, fn ($query) => $query->where('ip_status', $ipStatus))
            ->orderByDesc('submission_date')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.innovations.index', [
            'innovations' => $innovations,
            'ipTypes' => Innovation::IP_TYPES,
            'ipStatuses' => Innovation::IP_STATUSES,
            'filters' => ['q' => $q, 'ip_type' => $ipType, 'ip_status' => $ipStatus],
            'stats' => [
                'total' => Innovation::count(),
                'terdaftar' => Innovation::where('ip_status', 'Terdaftar')->count(),
                'proses' => Innovation::where('ip_status', 'Proses')->count(),
                'diajukan' => Innovation::where('ip_status', 'Diajukan')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.innovations.create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['title']);

        Innovation::create($data);

        return redirect()->route('admin.innovations.index')->with('status', 'Inovasi berhasil ditambahkan.');
    }

    public function edit(Innovation $innovation): View
    {
        return view('admin.innovations.edit', [
            'innovation' => $innovation,
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, Innovation $innovation): RedirectResponse
    {
        $data = $this->validatedData($request, $innovation);
        $data['slug'] = $this->uniqueSlug($data['title'], $innovation->id);

        $innovation->update($data);

        return redirect()->route('admin.innovations.index')->with('status', 'Data inovasi berhasil diperbarui.');
    }

    public function destroy(Innovation $innovation): RedirectResponse
    {
        $innovation->delete();

        return redirect()->route('admin.innovations.index')->with('status', 'Data inovasi berhasil dihapus.');
    }

    private function formOptions(): array
    {
        return [
            'ipTypes' => Innovation::IP_TYPES,
            'ipStatuses' => Innovation::IP_STATUSES,
        ];
    }

    private function validatedData(Request $request, ?Innovation $innovation = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'inventor_name' => ['required', 'string', 'max:255'],
            'study_program' => ['required', 'string', 'max:255'],
            'ip_type' => ['required', Rule::in(Innovation::IP_TYPES)],
            'ip_status' => ['required', Rule::in(Innovation::IP_STATUSES)],
            'registration_number' => [
                'nullable', 'string', 'max:100',
                Rule::unique('innovations', 'registration_number')->ignore($innovation?->id),
            ],
            'submission_date' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ], [
            'title.required' => 'Judul inovasi wajib diisi.',
            'inventor_name.required' => 'Nama inventor wajib diisi.',
            'study_program.required' => 'Program studi wajib diisi.',
            'ip_type.required' => 'Jenis HKI wajib dipilih.',
            'ip_status.required' => 'Status HKI wajib dipilih.',
            'registration_number.unique' => 'Nomor registrasi sudah digunakan.',
            'submission_date.date' => 'Tanggal pengajuan tidak valid.',
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'inovasi';
        $slug = $base;
        $counter = 2;

        while (Innovation::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
