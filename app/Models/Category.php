<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'color',
        'icon',
        'order',
    ];


    protected static function booted()
    {
        static::creating(function ($category) {
            $maxOrder = static::max('order') ?? 0;
            $category->order = $maxOrder + 1;
        });
    }
}
