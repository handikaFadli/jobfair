<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationStage extends Model
{
    /** @use HasFactory<\Database\Factories\ApplicationStageFactory> */
    use HasFactory;

    protected $fillable = ['nama', 'is_default'];

    public function applications()
    {
        return $this->hasMany(Application::class, 'stage_id');
    }

    // helper ambil ID stage default
    public static function defaultId(): ?int
    {
        return static::where('is_default', true)->value('id');
    }
}
