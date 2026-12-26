<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Innovation extends Model
{
    use HasFactory;

    public const IP_TYPES = ['Paten', 'Hak Cipta', 'Desain Industri', 'Merek'];

    public const IP_STATUSES = ['Terdaftar', 'Proses', 'Diajukan', 'Ditolak'];

    protected $fillable = [
        'title',
        'slug',
        'inventor_name',
        'study_program',
        'ip_type',
        'ip_status',
        'registration_number',
        'submission_date',
        'description',
        'thumbnail',
    ];

    protected function casts(): array
    {
        return [
            'submission_date' => 'date',
        ];
    }

    public function contentSections(): array
    {
        $sections = ['deskripsi' => [], 'manfaat' => [], 'spesifikasi' => []];

        foreach (preg_split('/\R{2,}/', trim($this->description ?? '')) ?: [] as $paragraph) {
            $paragraph = trim($paragraph);

            if ($paragraph === '') {
                continue;
            }

            if (preg_match('/^Manfaat\s*:/i', $paragraph)) {
                $sections['manfaat'] = array_merge(
                    $sections['manfaat'],
                    $this->splitPoints((string) preg_replace('/^Manfaat\s*:\s*/i', '', $paragraph))
                );
            } elseif (preg_match('/^Spesifikasi\s+teknis\s*:/i', $paragraph)) {
                $sections['spesifikasi'] = array_merge(
                    $sections['spesifikasi'],
                    $this->splitPoints((string) preg_replace('/^Spesifikasi\s+teknis\s*:\s*/i', '', $paragraph))
                );
            } else {
                $sections['deskripsi'][] = $paragraph;
            }
        }

        return $sections;
    }

    private function splitPoints(string $text): array
    {
        $points = [];

        foreach (preg_split('/;\s*|,\s*/', trim($text)) ?: [] as $part) {
            $part = trim($part);

            if ($part !== '') {
                $points[] = ucfirst(rtrim($part, '. ')).'.';
            }
        }

        return $points;
    }
}
