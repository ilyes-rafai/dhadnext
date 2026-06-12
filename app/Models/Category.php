<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    protected $guarded = [];

    public function getNameAttribute()
    {
        return $this->{"name_" . app()->getLocale()};
    }

    public function getDescriptionAttribute()
    {
        return $this->{"description_" . app()->getLocale()};
    }
}
