<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sticker extends Model
{
    protected $fillable = [
        'name',
        'emoji_or_path',
        'category',
    ];

    public function photoSessions()
    {
        return $this->hasMany(PhotoSession::class);
    }
}