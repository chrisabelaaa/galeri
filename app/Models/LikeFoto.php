<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LikeFoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto_id',
        'user_id',
        'tanggal_like',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_like' => 'date',
        ];
    }

    public function foto(): BelongsTo
    {
        return $this->belongsTo(Foto::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
