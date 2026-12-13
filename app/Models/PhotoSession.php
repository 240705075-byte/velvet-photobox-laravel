<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoSession extends Model
{
    protected $fillable = [
        'user_id',
        'frame_template_id',
        'sticker_id',
        'title',
        'caption_text',
        'filter_used',
        'final_image_path',
        'is_favorite',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function frameTemplate()
    {
        return $this->belongsTo(FrameTemplate::class);
    }

    public function sticker()
    {
        return $this->belongsTo(Sticker::class);
    }
}