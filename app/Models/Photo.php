<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $table = 'photos';

    protected $fillable = [
        'user_id',
        'frame_template_id',
        'sticker_id',
        'title',
        'caption_text',
        'filter_used',
        'image_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function frameTemplate()
    {
        return $this->belongsTo(FrameTemplate::class, 'frame_template_id');
    }

    public function sticker()
    {
        return $this->belongsTo(Sticker::class, 'sticker_id');
    }
}