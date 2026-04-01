<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Foto extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_foto',
        'deskripsi_foto',
        'tanggal_unggah',
        'lokasi_file',
        'album_id',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_unggah' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function komentarFotos(): HasMany
    {
        return $this->hasMany(KomentarFoto::class);
    }

    public function likeFotos(): HasMany
    {
        return $this->hasMany(LikeFoto::class);
    }
}
