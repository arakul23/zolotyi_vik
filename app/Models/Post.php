<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'is_published', 'published_at'];

    protected static function booted(): void
    {
        parent::booted();

        static::saving(function ($post) {
            $isPublished = (bool) $post->is_published;
            $hasPublishedAt = !is_null($post->published_at);

            if (!$isPublished) {
                $post->published_at = null;
            } elseif (!$hasPublishedAt) {
                $post->published_at = now();
            }

            $post->slug = Str::slug($post->title);
        });
    }
}
