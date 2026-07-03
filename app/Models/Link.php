<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Link extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'original_url',
        'name',
        'short_code',
        'clicks_count'
    ];

    protected static function booted()
    {
        // Автоматически генерируем уникальный короткий код при создании ссылки
        static::creating(function ($link) {
            if (empty($link->short_code)) {
                do {
                    $code = Str::random(6);
                } while (static::where('short_code', $code)->exists());

                $link->short_code = $code;
            }
        });
    }

    protected function shortUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => url($this->short_code),
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(LinkVisit::class);
    }
}
