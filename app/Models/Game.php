<?php

namespace App\Models;

use Database\Factories\GameFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'created_by',
        'title',
        'slug',
        'description',
        'cover_image',
        'itch_url',
        'status',
        'release_date',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn (): string => str_starts_with((string) $this->cover_image, 'games/')
            ? Storage::disk('public')->url($this->cover_image)
            : asset($this->cover_image ?: 'images/demo-placeholder.svg'));
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => $this->status === 'available' ? 'Tersedia' : 'Segera Hadir');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(GameImage::class);
    }
}