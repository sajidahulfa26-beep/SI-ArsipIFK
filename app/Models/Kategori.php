<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'kode_kategori',
        'deskripsi',
        'has_program',
        'has_instansi',
    ];

    public function arsips(): HasMany
    {
        return $this->hasMany(Arsip::class, 'kategori_id');
    }
}

