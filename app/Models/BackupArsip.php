<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupArsip extends Model
{
    use HasFactory;

    protected $table = 'backup_arsips';
    public $timestamps = false;

    protected $fillable = [
        'arsip_id',
        'nama_dokumen',
        'file_path_backup',
        'tahun_arsip',
        'backed_up_by',
        'backed_up_at',
    ];

    public function arsip(): BelongsTo
    {
        return $this->belongsTo(Arsip::class, 'arsip_id');
    }

    public function pembackup(): BelongsTo
    {
        return $this->belongsTo(User::class, 'backed_up_by');
    }
}

