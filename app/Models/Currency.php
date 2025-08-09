<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{


    protected $fillable = [
        'Name',
        'Code',
        'CurrentRate',
        'RateLastDateCheck',
    ];

    protected function casts(): array
    {
        return [
            'RateLastDateCheck' => 'datetime',
        ];
    }



}
