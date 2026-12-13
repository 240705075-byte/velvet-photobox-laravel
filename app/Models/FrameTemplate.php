<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrameTemplate extends Model
{
    protected $fillable = [
        'name',
        'strip_count',
        'layout_type',
        'category',
        'bg_color',
        'border_color',
        'frame_overlay_path',
        'is_active',
    ];

    public function photoSessions()
    {
        return $this->hasMany(PhotoSession::class);
    }
}