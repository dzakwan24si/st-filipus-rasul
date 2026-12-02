<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'cover_image',
        'category',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Announcement $announcement): void {
            if (empty($announcement->slug)) {
                $baseSlug = Str::slug($announcement->title);
                $slug = $baseSlug ?: 'warta-' . time();
                $count = 1;
                while (static::where('slug', $slug)->where('id', '!=', $announcement->id)->exists()) {
                    $slug = $baseSlug . '-' . $count++;
                }
                $announcement->slug = $slug;
            }
        });
    }
}
