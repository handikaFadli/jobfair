<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidate extends Model
{
    /** @use HasFactory<\Database\Factories\CandidateFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',      // ← tambahkan ini
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'no_telepon',
        'status',
        'alamat',
        'cv',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // (opsional) URL CV siap pakai di Blade
    public function getCvUrlAttribute()
    {
        return $this->cv ? Storage::url($this->cv) : null;
    }
}
