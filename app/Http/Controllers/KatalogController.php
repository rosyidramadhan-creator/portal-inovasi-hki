<?php

namespace App\Http\Controllers;

use App\Models\Innovation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KatalogController extends Controller
{
    public function __invoke(Request $request): View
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
                        ->orWhere('description', 'like', $term)
                        ->orWhere('inventor_name', 'like', $term)
                        ->orWhere('study_program', 'like', $term)
                        ->orWhere('registration_number', 'like', $term);
                });
            })
            ->when($ipType, fn ($query) => $query->where('ip_type', $ipType))
            ->when($ipStatus, fn ($query) => $query->where('ip_status', $ipStatus))
            ->orderByDesc('submission_date')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('katalog', [
            'innovations' => $innovations,
            'ipTypes' => Innovation::IP_TYPES,
            'ipStatuses' => Innovation::IP_STATUSES,
            'filters' => [
                'q' => $q,
                'ip_type' => $ipType,
                'ip_status' => $ipStatus,
            ],
        ]);
    }
}
