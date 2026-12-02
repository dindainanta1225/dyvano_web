<?php

namespace App\Models;

use Database\Factories\GameImageFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GameImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'image_path',
        'caption',
    ];

    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => str_starts_with((string) $this->image_path, 'games/')
            ? Storage::disk('public')->url($this->image_path)
            : asset($this->image_path));
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}