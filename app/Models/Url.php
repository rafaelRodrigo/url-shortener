<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Url extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'original_url',
        'short_code',
        'clicks',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Url $url) {
            if (empty($url->short_code)) {
                $url->short_code = self::generateUniqueCode();
            }
        });
    }

    public static function generateUniqueCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);
        } while (self::withTrashed()->where('short_code', $code)->exists());

        return $code;
    }

    public function getShortUrlAttribute(): string
    {
        return url($this->short_code);
    }
}
