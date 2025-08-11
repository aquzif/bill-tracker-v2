<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use SoftDeletes;
    protected $fillable =[
        'user_id',
        'name',
        'color',
        'currency',
        'amount',
        'order'
    ];

    protected static function booted() {
        static::creating(function ($account) {
            $maxOrder = static::max('order') ?? 0;
            $account->order = $maxOrder + 1;
        });
    }


}
