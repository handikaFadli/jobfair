<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationFactory> */
    use HasFactory;
    protected $fillable = [
        'job_id',
        'candidate_user_id',
        'stage_id',
        'cv',
        'submitted_at',
    ];
    protected $casts = ['submitted_at' => 'datetime'];

    // Job yang dilamar
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    // User yang bertindak sebagai kandidat (FK: candidate_user_id)
    public function candidateUser()
    {
        return $this->belongsTo(User::class, 'candidate_user_id');
    }

    // Tahap proses (stage)
    public function stage()
    {
        return $this->belongsTo(ApplicationStage::class, 'stage_id');
    }
}
