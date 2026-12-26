<?php

namespace App\Http\Controllers;

use App\Models\Innovation;
use Illuminate\Contracts\View\View;

class DetailInovasiController extends Controller
{
    public function show(Innovation $innovation): View
    {
        $relatedInnovations = Innovation::whereKeyNot($innovation->getKey())
            ->orderByDesc('submission_date')
            ->orderByDesc('id')
            ->get()
            ->sortByDesc(fn (Innovation $item) => ($item->ip_type === $innovation->ip_type ? 2 : 0)
                + ($item->study_program === $innovation->study_program ? 1 : 0)
                + ($item->ip_status === $innovation->ip_status ? 1 : 0))
            ->take(3)
            ->values();

        return view('detail-inovasi', [
            'innovation' => $innovation,
            'sections' => $innovation->contentSections(),
            'relatedInnovations' => $relatedInnovations,
        ]);
    }
}
