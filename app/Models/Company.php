<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_user_id',
        'nama',
        'slug',
        'deskripsi',
        'logo',
        'nomor_telepon',
        'website',
        'alamat',
        'is_verified',
        'verified_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function scopeVerified($q)
    {
        return $q->where('is_verified', true);
    }
    public function scopeUnverified($q)
    {
        return $q->where('is_verified', false);
    }

    // Helper verifikasi
    public function verify($adminId = null): void
    {
        $this->forceFill([
            'is_verified' => true,
            'verified_at' => now(),
        ])->save();
    }

    public function unverify(): void
    {
        $this->forceFill([
            'is_verified' => false,
            'verified_at' => null,
        ])->save();
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'company_id');
    }

    public function getLogoUrlAttribute()
    {
        if (!$this->logo) return null;

        // kalau sudah URL absolut, biarkan
        if (preg_match('#^https?://|^//#i', $this->logo)) {
            return $this->logo;
        }

        // file lokal dari disk "public"
        return asset('storage/' . $this->logo); // <- penting
    }
}
