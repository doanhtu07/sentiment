<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tags' => AsArrayObject::class,
            'posted_at' => 'datetime',
        ];
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function platformLink(): string
    {
        if ($this->platform === 'reddit') {
            return $this->platform_link;
        }

        if ($this->platform === 'hacker_news') {
            return "https://news.ycombinator.com/item?id={$this->platform_post_id}";
        }

        return $this->platform_link ?? '';
    }
}
