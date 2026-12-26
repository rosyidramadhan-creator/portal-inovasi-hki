<?php

namespace App\Http\Controllers;

use App\Models\Innovation;
use Illuminate\Contracts\View\View;

class BerandaController extends Controller
{
    private const FEATURED_SLUGS = [
        'sistem-monitoring-kualitas-air-tambak-berbasis-sensor-iot',
        'aplikasi-deteksi-dini-penyakit-daun-padi-berbasis-visi-komputer',
        'kemasan-pangan-biodegradable-berbasis-serat-bambu',
    ];

    public function __invoke(): View
    {
        $featuredInnovations = Innovation::whereIn('slug', self::FEATURED_SLUGS)
            ->get()
            ->sortBy(fn (Innovation $innovation) => (int) array_search($innovation->slug, self::FEATURED_SLUGS))
            ->values();

        if ($featuredInnovations->isEmpty()) {
            $featuredInnovations = Innovation::orderByDesc('submission_date')->limit(3)->get();
        }

        return view('beranda', [
            'featuredInnovations' => $featuredInnovations,
            'stats' => [
                'total' => Innovation::count(),
                'terdaftar' => Innovation::where('ip_status', 'Terdaftar')->count(),
                'proses' => Innovation::where('ip_status', 'Proses')->count(),
                'mitra' => 64,
            ],
        ]);
    }
}
