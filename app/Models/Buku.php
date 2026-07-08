<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Peminjaman;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'pengarang',
        'tahun_terbit',
        'sinopsis',
        'sampul_buku'
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}