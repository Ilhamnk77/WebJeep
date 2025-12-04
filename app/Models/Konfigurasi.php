<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konfigurasi extends Model
{
    protected $table = 'konfigurasis'; // sesuai migration

    protected $fillable = [
        'judul',
        'foto',
        'deskripsi',
        'slogan',
        'instagram',
        'tiktok',
        'whatsapp',
    ];
}
