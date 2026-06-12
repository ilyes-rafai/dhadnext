<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected $guarded = [];

    protected $casts = [
        'content_en' => 'array',
        'published_at' => 'datetime',
    ];

    // Accessor to get title based on locale
    public function getTitleAttribute()
    {
        return $this->{"title_" . app()->getLocale()};
    }

    // Accessor to get content based on locale
    public function getContentAttribute()
    {
        return $this->{"content_" . app()->getLocale()};
    }

    /**
     * Extracts a plain text excerpt from TipTap JSON content.
     */
    public function getExcerpt(int $length = 120): string
    {
        if (is_array($this->content)) {
            // We need to traverse the TipTap JSON tree to find 'text' nodes
            $text = $this->extractTextFromJson($this->content);
            return Str::limit($text, $length);
        }

        // Fallback for non-JSON or HTML strings
        return Str::limit(strip_tags($this->content ?? ''), $length);
    }

    /**
     * Recursive helper to pull text out of TipTap's nested structure.
     */
    private function extractTextFromJson(array $nodes): string
    {
        $text = '';

        foreach ($nodes as $key => $value) {
            if ($key === 'text' && is_string($value)) {
                $text .= $value . ' ';
            } elseif (is_array($value)) {
                $text .= $this->extractTextFromJson($value);
            }
        }

        return trim($text);
    }

    protected static function booted()
    {
        // Delete file when record is deleted
        static::deleting(function ($post) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
        });

        // Delete old file when thumbnail is updated
        static::updating(function ($post) {
            if ($post->isDirty('thumbnail')) {
                $oldThumbnail = $post->getOriginal('thumbnail');
                if ($oldThumbnail) {
                    Storage::disk('public')->delete($oldThumbnail);
                }
            }
        });
    }


    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
