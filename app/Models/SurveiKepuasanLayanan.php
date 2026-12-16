<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveiKepuasanLayanan extends Model
{
    use HasFactory;

    protected $table = 'survei_kepuasan_layanans';

    protected $fillable = [
        'layanan',
        'referensi',
        'aksi',
        'rating',
        'kritik_saran',
        'ip_address',
        'user_agent',
    ];
}
