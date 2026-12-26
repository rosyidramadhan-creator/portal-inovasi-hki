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
}
