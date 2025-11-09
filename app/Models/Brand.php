<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    /** @use HasFactory<\Database\Factories\BrandFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'keywords' => AsArrayObject::class,
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function metrics()
    {
        return $this->hasMany(Metric::class);
    }
}
