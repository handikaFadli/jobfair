<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;

    protected $fillable = [
        'company_id',
        'title',
        'slug',
        'deskripsi',
        'min_gaji',
        'max_gaji',
        'job_category_id',
        'periode_gaji',
        'tampilkan_gaji',
        'tipe',
        'status',
        'expired_at',
    ];

    protected $casts = [
        'tampilkan_gaji' => 'boolean',
        'expired_at'     => 'datetime',
    ];

    // Relasi
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'published');
    }
    public function scopeActive($q)
    {
        return $q->whereNull('expired_at')->orWhere('expired_at', '>', now());
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
